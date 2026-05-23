<?php

namespace App\Jobs;

use App\Helpers\AEPSHelper;
use App\Helpers\AutoSettlementHelper;
use App\Helpers\CashfreeAutoCollectHelper;
use App\Helpers\EasebuzzInstaCollectHelper;
use App\Helpers\LeanMarkHelper;
use App\Helpers\RazorPaySmartCollectHelper;
use App\Helpers\TransactionHelper;
use App\Helpers\UpiCollectHelper;
use App\Helpers\ValidationSuiteHelper;
use App\Services\OpenBank\OBApiService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldBeUnique;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;

class PrimaryFundCredit implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    /**
     * The number of times the job may be attempted.
     *
     * @var int
     */
    public $tries = 400;

    /**
     * The number of seconds the job can run before timing out.
     *
     * @var int
     */
    public $timeout = 14400;

    /**
     * Indicate if the job should be marked as failed on timeout.
     *
     * @var bool
     */
    public $failOnTimeout = true;

    public $jobData;
    public $route;
    public $userId;

    // Cache TTL for the lock (in seconds)
    protected $lockTTL = 300; // 5 minutes
    
    //job name: primary_fund_queue

    /**
     * Create a new job instance.
     *
     * @return void
     */
    public function __construct($data, $route = '')
    {
        $this->jobData = $data;
        $this->userId = $data->user_id;
        $this->route = $route;
    }

    /**
     * Get the middleware the job should pass through.
     *
     * @return array
     */
    public function middleware()
    {
        // Configure WithoutOverlapping with a specific key and improved release strategy
        return [
            (new WithoutOverlapping($this->userId . '_' . $this->route))
                ->releaseAfter(rand(5, 30))  // Random backoff between 5-30 seconds
                ->expireAfter(600)           // Lock expires after 10 minutes to prevent deadlock
                ->dontRelease()              // Prevent automatic release on exception
        ];
    }

    /**
     * Define how long the job should be allowed to retry.
     *
     * @return \DateTime
     */
    public function retryUntil()
    {
        return now()->addHours(10);
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        $lockKey = 'job_lock_' . $this->userId . '_' . $this->route . '_txn';
        
        // Check for active transactions, wait for them to complete rather than rolling back
        if (DB::transactionLevel() > 0) {
            Log::warning("Active transaction detected for user {$this->userId} and route {$this->route}. Releasing job to wait for transaction to complete.");
            
            // Release the job to be retried later when transaction is complete
            $this->release(rand(30, 60)); // Wait 30-60 seconds for transaction to complete
            return;
        }
        
        // Try to acquire the lock with a 5-minute TTL
        if (!Cache::add($lockKey, true, $this->lockTTL)) {
            Log::warning("Job already running for user {$this->userId} and route {$this->route}. Releasing for retry later.");
            
            // If we can't get the lock, release the job for retry after some time
            $this->release(rand(15, 60)); // Random delay between 15-60 seconds
            return;
        }
        
        try {
            // Start a fresh transaction for this job
            DB::beginTransaction();
            
            // Process the job based on route
            switch ($this->route) {
                case 'lean_mark_balance_by_admin':
                    (new LeanMarkHelper())->handleLeanBalance($this->jobData);
                    break;

                case 'upi_stack_settle_to_primary':
                    UpiCollectHelper::upiStackSettle2Primary($this->jobData);
                    break;
                case 'upi_stack_credit':
                    UpiCollectHelper::upiFundCredit($this->jobData);
                    break;
                case 'upi_stack_creation_fee':
                    UpiCollectHelper::upiStackDebitTxn($this->jobData);
                    break;
                case 'upi_stack_verify_fee':
                    UpiCollectHelper::upiStackVpaVerifyDebitTxn($this->jobData);
                    break;
                case 'upi_stack_dispute':
                    UpiCollectHelper::upiStackDisputedTxn($this->jobData);
                    break;

                case 'validate_suite_fee':
                    ValidationSuiteHelper::chargeValidationFee($this->jobData);
                    break;

                case 'partner_van':
                    CashfreeAutoCollectHelper::vanCreditTxn($this->jobData);
                    break;
                case 'smart_collect_credit':
                    CashfreeAutoCollectHelper::autoCollectApiCreditTxn($this->jobData);
                    break;
                case 'smart_collect_upi_settle_to_primary':
                    CashfreeAutoCollectHelper::smartCollectSettle2Primary($this->jobData);
                    break;
                case 'smart_collect_fee':
                    CashfreeAutoCollectHelper::autoCollectApiDebitTxn($this->jobData);
                    break;
                case 'load_money_fee':
                    TransactionHelper::txnForLoadMoneyRequest($this->jobData);
                    break;
                case 'partner_van_eb_credit':
                    EasebuzzInstaCollectHelper::ebInstaCollectCreditTxnJob($this->jobData);
                    break; // Added missing break statement
                case 'partner_van_ob_credit':
                    OBApiService::creditFundJobHandler($this->jobData);
                    break;
                case 'partner_van_raz_credit':
                    RazorPaySmartCollectHelper::razInstaCollectCreditTxnJob($this->jobData);
                    break;
                case 'smart_collect_dispute':
                    CashfreeAutoCollectHelper::smartCollectDisputedTxn($this->jobData);
                    break;
                case 'aeps_txn_dispute':
                    AEPSHelper::aepsDisputedTxn($this->jobData);
                    break;
                case 'auto_settlement_order':
                    $AutoSettlementHelper = new AutoSettlementHelper($this->userId);
                    $AutoSettlementHelper->autoSettlement();
                    break;
                default:
                    Log::warning("Unknown route: {$this->route} for user {$this->userId}");
                    break;
            }
            
            // If transaction is still active, commit it
            if (DB::transactionLevel() > 0) {
                DB::commit();
            }
            
            Log::info("Job completed successfully for user {$this->userId} and route {$this->route}");
        } catch (\Exception $e) {
            // Rollback transaction if active
            if (DB::transactionLevel() > 0) {
                DB::rollBack();
            }
            
            Log::error("Job failed for user {$this->userId} and route {$this->route}: " . $e->getMessage());
            
            // Release lock before failing or retrying
            Cache::forget($lockKey);
            
            // Re-throw the exception to trigger Laravel's retry mechanism
            throw $e;
        }
        
        // Release the lock after successful completion
        Cache::forget($lockKey);
    }

    /**
     * Handle a job failure.
     *
     * @param  \Throwable  $exception
     * @return void
     */
    public function failed(\Throwable $exception)
    {
        // Only rollback transaction if it was started by this job instance
        if (DB::transactionLevel() > 0) {
            try {
                DB::rollBack();
                Log::info("Rolled back transaction for failed job for user {$this->userId} and route {$this->route}");
            } catch (\Exception $e) {
                Log::error("Failed to rollback transaction: " . $e->getMessage());
            }
        }
        
        // Make sure to clean up the lock in case of failure
        $lockKey = 'job_lock_' . $this->userId . '_' . $this->route . '_txn';
        Cache::forget($lockKey);
        
        Log::error("PrimaryFundCredit job failed for user {$this->userId} and route {$this->route}. Error: " . $exception->getMessage());
    }
}