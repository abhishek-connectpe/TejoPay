<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Order;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Jobs\ProcessingOrderUpdateJob;

class ProcessingOrderUpdate extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'processing_order:update {--offset=0} {--limit=50} {--time=30} {--hour_mode=1}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Process pending payout orders that are in processing status';

    /**
     * Execute the console command.
     *
     * @return int
     */
    public function handle()
    {
        try {
            // Get configuration from either command options or database
            $config = $this->getConfiguration();
            
            // Calculate the cutoff time
            $cutoffTime = $this->calculateCutoffTime($config['time'], $config['hourMode']);
            
            // Start tracking execution time
            $startTime = microtime(true);
            
            // Process orders in chunks to reduce memory usage
            $totalProcessed = $this->processOrdersInChunks($cutoffTime, $config);
            
            // Report execution metrics
            $executionTime = round(microtime(true) - $startTime, 2);
            $this->reportExecutionResults($totalProcessed, $executionTime);
            
            return Command::SUCCESS;
        } catch (\Exception $e) {
            Log::error('Failed to process orders: ' . $e->getMessage(), [
                'exception' => $e,
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            $this->error('An error occurred while processing orders: ' . $e->getMessage());
            return Command::FAILURE;
        }
    }

    /**
     * Get configuration either from command options or database
     * 
     * @return array
     */
    protected function getConfiguration(): array
    {
        // First check command line arguments
        $offset = (int)$this->option('offset');
        $limit = (int)$this->option('limit');
        $time = (int)$this->option('time');
        $hourMode = (int)$this->option('hour_mode');

        // If not overridden by command arguments, check database config
        if (!$this->option('offset') || !$this->option('limit') || 
            !$this->option('time') || !$this->option('hour_mode')) {
            
            try {
                $globalConfig = DB::table('global_config')
                    ->where('slug', 'processing_order_count')
                    ->first(['attribute_1', 'attribute_2', 'attribute_3', 'attribute_4']);
                
                if ($globalConfig) {
                    if (!$this->option('offset')) $offset = (int)$globalConfig->attribute_1 ?: 0;
                    if (!$this->option('limit')) $limit = (int)$globalConfig->attribute_2 ?: 50;
                    if (!$this->option('time')) $time = (int)$globalConfig->attribute_3 ?: 30;
                    if (!$this->option('hour_mode')) $hourMode = (int)$globalConfig->attribute_4 ?: 1;
                }
            } catch (\Exception $e) {
                Log::warning('Failed to get configuration from database, using defaults', [
                    'exception' => $e->getMessage()
                ]);
                // Keep default values if DB query fails
            }
        }

        return [
            'offset' => $offset,
            'limit' => $limit,
            'time' => $time,
            'hourMode' => $hourMode
        ];
    }

    /**
     * Calculate the cutoff time based on configuration
     * 
     * @param int $time
     * @param int $hourMode
     * @return Carbon
     */
    protected function calculateCutoffTime(int $time, int $hourMode): Carbon
    {
        return $hourMode == 1 
            ? Carbon::now()->subHours($time) 
            : Carbon::now()->subMinutes($time);
    }

    /**
     * Process orders in chunks to reduce memory usage
     * 
     * @param Carbon $cutoffTime
     * @param array $config
     * @return int Total number of orders processed
     */
    protected function processOrdersInChunks(Carbon $cutoffTime, array $config): int
    {
        $offset = $config['offset'];
        $limit = $config['limit'];
        $totalProcessed = 0;
        $chunkSize = 100; // Process in smaller chunks for better memory management
        
        $this->info("Processing orders with cutoff time: {$cutoffTime}");
        $this->output->progressStart($limit);
        
        // Use the query builder instead of the model for better performance
        $query = DB::table('orders')
            ->where('status', 'processing')
            ->where('cron_status', '1')
            ->where('created_at', '<', $cutoffTime)
            ->whereNull('order_id')
            ->orderBy('id', 'asc')
            ->offset($offset)
            ->limit($limit);
        
        // Process in chunks to reduce memory usage
        $query->chunkById($chunkSize, function ($orders) use (&$totalProcessed) {
            foreach ($orders as $order) {
                try {
                    // Update order in database
                    DB::table('orders')
                        ->where('order_ref_id', $order->order_ref_id)
                        ->where('user_id', $order->user_id)
                        ->update(['txt_2' => 1]);
                    
                    // Dispatch job to process the order
                    dispatch(new ProcessingOrderUpdateJob($order->order_ref_id, $order->user_id))
                        ->onQueue('payout_queue');
                    
                    $totalProcessed++;
                    $this->output->progressAdvance();
                } catch (\Exception $e) {
                    Log::error('Failed to process order: ' . $e->getMessage(), [
                        'order_ref_id' => $order->order_ref_id,
                        'user_id' => $order->user_id,
                        'exception' => $e->getMessage()
                    ]);
                }
            }
        }, 'id');
        
        $this->output->progressFinish();
        return $totalProcessed;
    }

    /**
     * Report execution results
     * 
     * @param int $totalProcessed
     * @param float $executionTime
     * @return void
     */
    protected function reportExecutionResults(int $totalProcessed, float $executionTime): void
    {
        if ($totalProcessed == 0) {
            $this->info("No records found for processing");
        } else {
            $this->info("{$totalProcessed} records processed successfully in {$executionTime} seconds");
            
            // Log for monitoring purposes
            Log::info('ProcessingOrderUpdate completed', [
                'records_processed' => $totalProcessed,
                'execution_time' => $executionTime
            ]);
        }
    }
}