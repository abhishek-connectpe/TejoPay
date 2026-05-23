<?php

namespace App\Jobs;

use App\Helpers\BankopenHelper;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Models\Order;
use App\Helpers\CashfreeHelper;
use App\Helpers\BranchXHelper;
use App\Helpers\CommonHelper;
use App\Helpers\CryoHelper;
use App\Helpers\EaseBuzzHelper;
use App\Helpers\InstantPayHelper;
use App\Helpers\EkoIndiaHelper;
use App\Helpers\MmoneyHelper;
use App\Helpers\QuickPeHelper;
use App\Helpers\RazorpayHelper;
use App\Helpers\SafeXPayHelper;
use App\Helpers\TransactionHelper;
use Illuminate\Queue\Middleware\WithoutOverlapping;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class OrderProcessApiCallJob implements ShouldQueue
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

    /**
     * Create a new job instance.
     *
     *
     * */

    private $orderRefId,$userId,$types,$integrationId;
    
    

    public function __construct($orderRefId, $userId, $types, $integrationId)
    {
        $this->orderRefId = $orderRefId;
        $this->userId = $userId;
        $this->types = $types;
        $this->integrationId = $integrationId;
       

    // \Log::info('contact id received', ['contact_id' => $contact_id]);
       
    }

    /**
     * Execute the job.
     *
     * @return void
     */
    public function handle()
    {
        Log::info('Enter in OrderProcessApiCallJob');
        $fileName = 'public/OrderProcessJobs' . $this->orderRefId . '.txt';
        
        try {

            $orderCount = 0;
            $types = $this->types;
            // dd($types);
            $integrationId = $this->integrationId;
            $Order = Order::select('*')
                ->join('contacts', 'contacts.contact_id', 'orders.contact_id')
                ->whereIn('orders.area', [ '11', '22'])
                ->where('orders.cron_status', '1')
                ->where('orders.is_api_call', '0')
                ->where('orders.user_id', $this->userId)
                ->where('orders.order_ref_id', $this->orderRefId)
                ->orderBy('orders.id', 'asc')
                ->first();
                
           
            $orderUpdate = DB::table('orders')
                ->where('user_id', $this->userId)
                ->where('order_ref_id', $this->orderRefId)
                ->where('orders.cron_status', '1')
                ->update(['is_api_call' => '1', 'cron_date'  => date('Y-m-d H:i:s') ]);

              
                if (isset($Order) && !empty($Order) && isset($orderUpdate) && !empty($orderUpdate)) {
                   
                    switch ($types) {
                        case 'branchX':
                            $orderCount += 1;
                            $ekoIndia = new BranchXHelper;
                            $requestTransfer = $ekoIndia->branchXMoneyTransfer($Order);
                            \Log::info("BranchX calling from orderProcessApiCall");
                            $orderStatus = 'pending';
                           
                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                DB::table('orders')
                                    ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                    ->update(['cron_date' => date('Y-m-d H:i:s')]);
                        
                                $status = $requestTransfer['data']->status;
                                
                                if ($status == 'SUCCESS') {
                                    $message = 'Transaction processed successfully.';
                                    $statusCode = 200;
                                    $bank_reference = isset($requestTransfer['data']->data->utr) ? $requestTransfer['data']->data->utr : "";
                        
                                    if ($bank_reference != '00' && $bank_reference != '') {
                                        DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                        $results = DB::select('select @json as json');
                                        $response = json_decode($results[0]->json, true);
                                        
                                        if ($response['status'] == '1') {
                                            TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                        }
                                    }
                                } else if ($status == 'PENDING') {
                                    $refId = isset($requestTransfer['data']->data->opRefId) ? $requestTransfer['data']->data->opRefId : null;
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                } else if ($status == 'FAILED') {
                                    $refId = isset($requestTransfer['data']->data->requestId) ? $requestTransfer['data']->data->requestId : null;
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    
                                    $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                    $utr = isset($requestTransfer['data']->data->utr) ? $requestTransfer['data']->data->utr : '';
                                    $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                    
                                    dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, '', $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                } else {
                                    $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                    $utr = isset($requestTransfer['data']->rrn) ? $requestTransfer['data']->rrn : '';
                                    $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                    
                                    dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, '', $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                }
                            }
                         break;
                         case 'cyroPayout':
                            $orderCount += 1;
                            $ekoIndia = new CryoHelper;
                            $requestTransfer = $ekoIndia->cyroTransfer($Order);
                            $orderStatus = 'pending';
                             
                            
                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['cron_date' => date('Y-m-d H:i:s')]);
        
                                    if ( isset($requestTransfer['data']->status, $requestTransfer['data']->response_code,$requestTransfer['data']->rrn) && $requestTransfer['data']->status == 'true' &&  $requestTransfer['data']->response_code == 1 &&  $requestTransfer['data']->rrn != '') {
   
                                       $message = 'Transaction processed successfully.';
                                        $statusCode = 200;
                                        $bank_reference = isset($requestTransfer['data']->rrn) ? $requestTransfer['data']->rrn : "";
                                        if ($bank_reference != '00' && $bank_reference != '') {
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        }
                                    }else if (isset($requestTransfer['data']->Status, $requestTransfer['data']->response_code) &&  strtolower($requestTransfer['data']->Status) === 'hold' && $requestTransfer['data']->response_code == 1) {
                                        $refId = @$requestTransfer['data']->payout_ref;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    } else if (isset($requestTransfer['data']->response_code) && $requestTransfer['data']->response_code == 2) {
                                        $refId = @$requestTransfer['data']->payout_ref;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                            $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                            $statusCode = '';
                                            $utr = @$requestTransfer['data']->rrn;
                                            $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    } else {
                                        $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                        $statusCode = '';
                                        $utr = @$requestTransfer['data']->rrn;
                                        $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                    }
                                }
                            
                            
                         break;
                         
                         case 'idfcpayout':
                            $orderCount += 1;
                            $idfcPayout = app(\App\Helpers\IdfcPayoutHelper::class);
                        
                           
                            $requestTransfer = $idfcPayout->fundTransfer($Order);
                            \Log::info("response of idfc", [$requestTransfer]);
                        
                            $orderStatus = 'pending';
                        
                            if (isset($requestTransfer['initiateAuthGenericFundTransferAPIResp'])) {
                        
                                $resp = $requestTransfer['initiateAuthGenericFundTransferAPIResp'];
                                $meta = $resp['metaData'] ?? [];
                                $resource = $resp['resourceData'] ?? [];
                        
                                $status = $meta['status'] ?? 'ERROR';
                                $message = $meta['message'] ?? '';
                                $bank_reference = $resource['transactionReferenceNo'] ?? '';
                                $transactionID = $resource['transactionID'] ?? '';
                                $beneficiaryName = $resource['beneficiaryName'] ?? '';
                                $resourceStatus = $resource['status'] ?? '';
                                $statusCode = $meta['code'] ?? '';
                                
                               if (
                                    str_contains($message, 'IMPS: CLEARED BAL/FUNDS/DP NOT AVAILABLE') ||
                                    str_contains($message, 'ACCT WILL BE OVERDRAWN')
                                ) {
                                    $message = "Currently service is down. Please contact the administrator.";
                                }
                                                        
                              
                                DB::table('orders')
                                    ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                    ->update(['cron_date' => now()]);
                        
                                if ($status === 'SUCCESS' && in_array($resourceStatus, ['ACPT', 'SUCCESS'])) {
                                   
                                    $statusCode = 200;
                                    $message = $message ?: 'Transaction processed successfully.';
                                    
                                    DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                    $results = DB::select('select @json as json');
                                    $response = json_decode($results[0]->json, true);
                        
                                    if (($response['status'] ?? '0') == '1') {
                                        TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                    }
                        
                                } elseif ($status === 'SUCCESS' && strtoupper($resourceStatus) === 'ACPT') {
                                   
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update([
                                            'payout_id' => $transactionID,
                                            'cron_date' => now()
                                        ]);
                        
                                }else if ($status == 'ERROR') {
                                    $refId = isset($requestTransfer['initiateAuthGenericFundTransferAPIResp']) ? $requestTransfer['initiateAuthGenericFundTransferAPIResp'] : null;
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    
                                    $errorDesc = isset($message) ? $message : "";
                                    $utr = isset($transactionID) ? $transactionID : '';
                                    $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                    
                                    dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, '', $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                }
                                
                                
                                
                                else {
                                    
                                    $errorDesc = $message;
                                    $statusCode = '';
                                    $utr = $bank_reference;
                        
                                    $getServicePkId = DB::table('user_services')
                                        ->select('id')
                                        ->where('user_id', $Order->user_id)
                                        ->where('service_id', PAYOUT_SERVICE_ID)
                                        ->first();
                        
                                    dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                        $Order->order_ref_id,
                                        $Order->user_id,
                                        'failed_order',
                                        $getServicePkId->id ?? 0,
                                        $errorDesc,
                                        $statusCode,
                                        $utr,
                                        'failed'
                                    ))->onQueue('payout_update_queue');
                                }
                            } else {
                              
                                \Log::error("Invalid IDFC response structure", [$requestTransfer]);
                            }
                        
                            break;


                        case 'laraware':
                            // dd('hello');
                            $orderCount += 1 ; 
                            $larawarePayout = app(\App\Helpers\LarawareHelper::class);

                            $requestTransfer = $larawarePayout->larawareTransfer($Order);

                      
                        \Log::info("response raw of laraware", [$requestTransfer['data']->data->utr_number]);

                        
                       
                       

                        $data = $requestTransfer['data']->data ?? null;

                        // \Log::info("Data comes", [$data]);


                        $orderStatus = 'pending';

                        // Check if payout data exists
                        if (isset($data)) {

                            // \Log::info("Enter in if condition:", [$data]);
                            // \Log::info("Enter in if condition utr no :", [$data->utr_number]);


                            DB::table('orders')
                                ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                ->update(['cron_date' => now()]);

                            // SUCCESS CASE
                            if (
                                isset($data->transaction_id, $data->reference_id, $data->utr_number, $data->status) || $data->status == 'success'
                            ) {

                                $message = 'Transaction processed successfully.';
                                $statusCode = 200;
                                $bank_reference = $data->utr_number??'';
                                \Log::info("bank reference comes : ", [$bank_reference]);

                                

                                    DB::select("CALL OrderStatusProcessedUpdate(
                                            '{$Order->order_ref_id}',
                                            '{$Order->user_id}',
                                            'processed',
                                            '{$message}',
                                            '{$statusCode}',
                                            '{$bank_reference}',
                                            @json
                                        )");

                                    $results = DB::select('select @json as json');
                                    $response = json_decode($results[0]->json, true);
                        
                                    if (($response['status'] ?? '0') == '1') {
                                        TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                    }
                                
                            }

                            // HOLD CASE
                            else if (isset($data->status)
                                && strtolower($data->status) === 'hold') {

                                DB::table('orders')
                                    ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                    ->update([
                                        'payout_id' => $data->reference_id ?? null,
                                        'cron_date' => now()
                                    ]);
                            }

                            // FAILED CASE
                            else if (isset($requestTransfer['data']->success) && $requestTransfer['data']->success == false) {

                                // $errorDesc = $data->message ?? "";
                                $errorDesc = $requestTransfer['data']->message ?? "";
                                $utr = $data->utr_number ?? "";

                                $getServicePkId = DB::table('user_services')
                                    ->select('id')
                                    ->where('user_id', $Order->user_id)
                                    ->where('service_id', PAYOUT_SERVICE_ID)
                                    ->first();

                                dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                    $Order->order_ref_id,
                                    $Order->user_id,
                                    'failed_order',
                                    $getServicePkId->id,
                                    $errorDesc,
                                    '',
                                    $utr,
                                    'failed'
                                ))->onQueue('payout_update_queue');
                            }
                        }

                        break;
                        
                        case 'spiralpay':
                    
                       try {
                        $orderCount += 1;
                        $spiralPayout = app(\App\Helpers\SpiralPayHelper::class);
                    
                        $requestTransfer = $spiralPayout->spiralpayTransfer($Order);
                        \Log::info("response raw of spiralpay :", [$requestTransfer]);
                    
                        $rawResponse = is_array($requestTransfer) ? ($requestTransfer[0] ?? $requestTransfer) : $requestTransfer;
                    
                        $data = $rawResponse['data']['stdClass'] ?? $rawResponse['data']['data'] ?? $rawResponse['data'] ?? null;
                    
                        if (!$data) {
                            \Log::error("SpiralPay response format invalid. Data not found.");
                            return;
                        }
                    
                        if (isset($data['transaction_id'])) {
                            $lookupId = $data['transaction_id'];
                        } else {
                            $onlyNumbers = preg_replace('/[^0-9]/', '', $Order->order_ref_id);
                            $validTrxId = substr($onlyNumbers, -14);
                            $lookupId = str_pad($validTrxId, 12, "0", STR_PAD_LEFT);
                        }
                    
                        // DB lookup
                        $order = DB::table('orders')->where('order_ref_id', $lookupId)->first();
                    
                        if (!$order) {
                            \Log::error("SpiralPay order not found in DB for ID: " . $lookupId);
                            return; 
                        }
                    
                        if ($order->status == 'processed') {
                            \Log::info("SpiralPay: Order already processed, sending callback.", ['order_id' => $lookupId]);
                            TransactionHelper::sendCallback($order->user_id, $order->order_ref_id, 'processed');
                            return; 
                        }
                    
                        if (isset($data['status']) && (strtolower($data['status']) == 'error' || $data['status'] == 'Failed')) {
                            $errorDesc = $data['message'] ?? 'Unknown API Error';
                            
                            \Log::warning("SpiralPay: API returned failure", ['order_id' => $lookupId, 'reason' => $errorDesc]);
                            
                            $getServicePkId = DB::table('user_services')
                                ->select('id')
                                ->where('user_id', $order->user_id)
                                ->where('service_id', PAYOUT_SERVICE_ID)
                                ->first();
                    
                            if ($getServicePkId) {
                                dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                    $order->order_ref_id, 
                                    $order->user_id,
                                    'failed_order',
                                    $getServicePkId->id,
                                    $errorDesc,
                                    '',
                                    '',
                                    'failed'
                                ))->onQueue('payout_update_queue');
                            }
                            return;
                        }
                        
                        // --- SUCCESS LOG 2: Agar transaction pending ya success hai ---
                        \Log::info("SpiralPay: Transaction initiated successfully", [
                            'order_id' => $lookupId,
                            'transaction_id' => $data['transaction_id'] ?? 'N/A',
                            'message' => $data['message'] ?? 'Success'
                        ]);
                    
                    } catch (\Exception $e) {
                        \Log::error("SpiralPay Processing Error: " . $e->getMessage(), [
                            'file' => $e->getFile(),
                            'line' => $e->getLine()
                        ]);
                    }
                        break;
                                                       
                        case 'm2money':
                        $orderCount += 1;
                        
                        \Log::info('m2money code start here and slug is m2money');
                    
                        try {
                            // $Order['contact_id'] = $this->contact_id;
                            // \Log::info('conatact id is = ',[$Order->contact_id]);
                    
                            DB::table('checkoutlogs')->insert([
                                'event_type' => 'info',
                                'message' => 'Starting Tejopay order processing',
                                'context' => json_encode(['order_ref_id' => $Order->order_ref_id, 'user_id' => $Order->user_id]),
                                'created_at' => now()
                            ]);
                    
                            $ekoIndia = new \App\Helpers\GroscopeHelper($Order);
                            $response = $ekoIndia->createOrder($Order);
                            $requestTransfer = $response;
                            \Log::info('m2money response',[$requestTransfer['data']]);
                            $orderStatus = 'pending';
                            
                            DB::table('checkoutlogs')->insert([
                                'event_type' => 'info',
                                'message' => 'Response',
                                'context' => json_encode($requestTransfer),
                                'created_at' => now()
                            ]);
                    
                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                // ADDED: Check for error response before processing
                                $statusCode = $requestTransfer['data']->status ?? null;
                                
                                if ($statusCode === 'ERR') {
                                    // Handle error case - contact creation or other errors
                                    DB::table('checkoutlogs')->insert([
                                        'event_type' => 'error',
                                        'message' => 'Order creation failed - Error in contact or order processing',
                                        'context' => json_encode([
                                            'error' => $requestTransfer['data']->message ?? 'Unknown error',
                                            'status' => $requestTransfer['data']->status ?? 'Unknown status',
                                            'order_ref_id' => $Order->order_ref_id,
                                            'user_id' => $Order->user_id
                                        ]),
                                        'created_at' => now()
                                    ]);
                                    
                                    // Mark order as failed and exit
                                    $getServicePkId = DB::table('user_services')
                                        ->select('id')
                                        ->where('user_id', $Order->user_id)
                                        ->where('service_id', PAYOUT_SERVICE_ID)
                                        ->first();
                    
                                    if ($getServicePkId) {
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                            $Order->order_ref_id,
                                            $Order->user_id,
                                            'failed_order',
                                            $getServicePkId->id,
                                            $requestTransfer['data']->message ?? 'Contact creation failed',
                                            '',
                                            '',
                                            'failed'
                                        ))->onQueue('payout_update_queue');
                                    }
                                    
                                    break; // Exit the case, don't process further
                                }
                                
                                // ADDED: Only proceed if statusCode is OK (not ERR)
                                if ($statusCode === 'SUCCESS') {
                                    try {
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['cron_date' => now()]);
                    
                                        $status = $requestTransfer['data']->status ?? null;
                                        DB::table('checkoutlogs')->insert([
                                            'event_type' => 'info',
                                            'message' => 'status',
                                            'context' => json_encode($status),
                                            'created_at' => now()
                                        ]);
                    
                                        if ($status === 'SUCCESS') {
                                            // Success Case
                                            $bank_reference = $requestTransfer['data']->rrn ?? '';
                                            $message = 'Transaction processed successfully.';
                                            $statusCode = 200;
                    
                                            DB::table('checkoutlogs')->insert([
                                                'event_type' => 'success',
                                                'message' => 'TXN - Transaction success',
                                                'context' => json_encode(['bank_ref' => $bank_reference]),
                                                'created_at' => now()
                                            ]);
                    
                                            if ($bank_reference !== '00' && $bank_reference !== '') {
                                                DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                                $results = DB::select('select @json as json');
                                                $response = json_decode($results[0]->json, true);
                    
                                                if ($response['status'] == '1') {
                                                    TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                                }
                                            }
                    
                                        } elseif ($status === 'TUP') {
                                            // Initiated
                                            $refId = $requestTransfer['data']->data->externalRef ?? '';
                                            DB::table('orders')
                                                ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                                ->update(['payout_id' => $refId, 'cron_date' => now()]);
                    
                                            DB::table('checkoutlogs')->insert([
                                                'event_type' => 'info',
                                                'message' => 'TUP - Transaction initiated',
                                                'context' => json_encode(['externalRef' => $refId]),
                                                'created_at' => now()
                                            ]);
                    
                                        } elseif ($status === 'TXF') {
                                            // Failed
                                            $refId = $requestTransfer['data']->data->client_ref_id ?? '';
                                            $errorDesc = $requestTransfer['data']->message ?? '';
                                            $utr = $requestTransfer['data']->rrn ?? '';
                    
                                            DB::table('orders')
                                                ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                                ->update(['payout_id' => $refId, 'cron_date' => now()]);
                    
                                            $getServicePkId = DB::table('user_services')
                                                ->select('id')
                                                ->where('user_id', $Order->user_id)
                                                ->where('service_id', PAYOUT_SERVICE_ID)
                                                ->first();
                    
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                                $Order->order_ref_id,
                                                $Order->user_id,
                                                'failed_order',
                                                $getServicePkId->id,
                                                $errorDesc,
                                                '',
                                                $utr,
                                                'failed'
                                            ))->onQueue('payout_update_queue');
                    
                                            DB::table('checkoutlogs')->insert([
                                                'event_type' => 'error',
                                                'message' => 'TXF - Transaction failed',
                                                'context' => json_encode([
                                                    'client_ref_id' => $refId,
                                                    'error_message' => $errorDesc,
                                                    'utr' => $utr
                                                ]),
                                                'created_at' => now()
                                            ]);
                    
                                        } else {
                                            // Unknown/Other Status
                                            $errorDesc = $requestTransfer['data']->message ?? '';
                                            $utr = $requestTransfer['data']->rrn ?? '';
                                            $getServicePkId = DB::table('user_services')
                                                ->select('id')
                                                ->where('user_id', $Order->user_id)
                                                ->where('service_id', PAYOUT_SERVICE_ID)
                                                ->first();
                    
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob(
                                                $Order->order_ref_id,
                                                $Order->user_id,
                                                'failed_order',
                                                $getServicePkId->id,
                                                $errorDesc,
                                                '',
                                                $utr,
                                                'failed'
                                            ))->onQueue('payout_update_queue');
                    
                                            DB::table('checkoutlogs')->insert([
                                                'event_type' => 'warning',
                                                'message' => 'Unhandled status received',
                                                'context' => json_encode([
                                                    'status' => $status,
                                                    'error_message' => $errorDesc,
                                                    'utr' => $utr
                                                ]),
                                                'created_at' => now()
                                            ]);
                                        }
                    
                                    } catch (\Throwable $e) {
                                        DB::table('checkoutlogs')->insert([
                                            'event_type' => 'exception',
                                            'message' => 'Inner Exception in Rafifintech',
                                            'context' => json_encode(['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]),
                                            'created_at' => now()
                                        ]);
                                    }
                                } else {
                                    // ADDED: Handle cases where statusCode is neither 'OK' nor 'ERR'
                                    DB::table('checkoutlogs')->insert([
                                        'event_type' => 'warning',
                                        'message' => 'Unexpected statuscode received',
                                        'context' => json_encode([
                                            'statuscode' => $statusCode,
                                            'order_ref_id' => $Order->order_ref_id,
                                            'user_id' => $Order->user_id
                                        ]),
                                        'created_at' => now()
                                    ]);
                                }
                            } else {
                                // ADDED: Handle case where no data is returned
                                DB::table('checkoutlogs')->insert([
                                    'event_type' => 'error',
                                    'message' => 'No data returned from createOrder',
                                    'context' => json_encode([
                                        'response' => $requestTransfer,
                                        'order_ref_id' => $Order->order_ref_id,
                                        'user_id' => $Order->user_id
                                    ]),
                                    'created_at' => now()
                                ]);
                            }
                    
                        } catch (\Throwable $e) {
                            DB::table('checkoutlogs')->insert([
                                'event_type' => 'exception',
                                'message' => 'Outer Exception in Rafifintech',
                                'context' => json_encode(['error' => $e->getMessage(), 'trace' => $e->getTraceAsString()]),
                                'created_at' => now()
                            ]);
                        }
                    
                        break;


                        case 'mmoney':
                            $orderCount += 1;
                            $ekoIndia = new MmoneyHelper;
                            $requestTransfer = $ekoIndia->mMoneyTransfer($Order);
                            $orderStatus = 'pending';
                             
                            
                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['cron_date' => date('Y-m-d H:i:s')]);
        
                                    if (isset($requestTransfer['data']->status) && $requestTransfer['data']->status == 'TXN') {
        
                                        $message = 'Transaction processed successfully.';
                                        $statusCode = 200;
                                        $bank_reference = isset($requestTransfer['data']->rrn) ? $requestTransfer['data']->rrn : "";
                                        if ($bank_reference != '00' && $bank_reference != '') {
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        }
                                    }else if (isset($requestTransfer['data']->status) && ($requestTransfer['data']->status == 'TUP')) {
                                        $refId = @$requestTransfer['data']->data->externalRef;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    } else if (isset($requestTransfer['data']->status) && ($requestTransfer['data']->status == 'TXF')) {
                                        $refId = @$requestTransfer['data']->data->client_ref_id;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                            $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                            $statusCode = '';
                                            $utr = @$requestTransfer['data']->rrn;
                                            $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    } else {
                                        $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                        $statusCode = '';
                                        $utr = @$requestTransfer['data']->rrn;
                                        $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                    }
                                }
                            
                            
                         break;
                        case 'quickpay':
                            $orderCount += 1;
                            
                            
                            $ekoIndia = new \App\Helpers\QuickPeHelper();
                            $requestTransfer = $ekoIndia->payout($Order);
                            $orderStatus = 'pending';
                            //  \Log::info('quickpay pipe = ',[$requestTransfer]);
                            
                            if($requestTransfer['status'] == 'TXF' && $requestTransfer['statuscode'] == 'TXF'){
                                 \Log::info('inside txf');
                                
                                        $errorDesc = isset($requestTransfer['message']) ? $requestTransfer['message'] : "";
                                        $statusCode = '';
                                        $utr = @$requestTransfer['utr'];
                                        $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                
                                
                            }
                           
                             

                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                \Log::info('inside the condition');
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['cron_date' => date('Y-m-d H:i:s')]);
        
                                    if (isset($requestTransfer['data']->status) && $requestTransfer['data']->status == 'TXN') {
                                        \Log::info('inside the TXN condition');
                                        $message = 'Transaction processed successfully.';
                                        $statusCode = 200;
                                        $bank_reference = isset($requestTransfer['data']->rrn) ? $requestTransfer['data']->rrn : "";
                                        if ($bank_reference != '00' && $bank_reference != '') {
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        }
                                    }else if (isset($requestTransfer['data']->status) && ($requestTransfer['data']->status == 'TUP')) {
                                         \Log::info('inside the TUP condition');
                                        $refId = @$requestTransfer['data']->data->externalRef;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    } else if (isset($requestTransfer['data']->status) && ($requestTransfer['data']->status == 'TXF')) {
                                        $refId = @$requestTransfer['data']->data->client_ref_id;
                                         \Log::info('inside the TXN condition');
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                            $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                            $statusCode = '';
                                            $utr = @$requestTransfer['data']->rrn;
                                            $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    } 
                                    // else {
                                    //     $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                    //     $statusCode = '';
                                    //     $utr = @$requestTransfer['data']->rrn;
                                    //     $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                    //     dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                    //     ->onQueue('payout_update_queue');
                                    // }
                                }
                            
                            
                         break;
                        case 'ekoindia':
                            $orderCount += 1;
                            $ekoIndia = new EkoIndiaHelper;
                            $requestTransfer = $ekoIndia->ekoIndiaTransfer($Order);
                            $orderStatus = 'pending';
                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['cron_date' => date('Y-m-d H:i:s')]);
        
                                    if (isset($requestTransfer['data']->data->tx_status) && $requestTransfer['data']->data->txstatus_desc == 'Success') {
        
                                        $message = 'Transaction processed successfully.';
                                        $statusCode = 200;
                                        $bank_reference = isset($requestTransfer['data']->data->bank_ref_num) ? $requestTransfer['data']->data->bank_ref_num : "";
                                        if ($bank_reference != '00' && $bank_reference != '') {
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        }
                                    } else if (isset($requestTransfer['data']->data->tx_status) && ($requestTransfer['data']->data->txstatus_desc == 'Initiated')) {
                                        $refId = @$requestTransfer['data']->data->client_ref_id;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    } else {
                                        $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                        $statusCode = '';
                                        $utr = @$requestTransfer['data']->data->client_ref_id;
                                        $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                    }
                                }
                            
                            
                         break;   
                        
                        case 'cashfree':
                            $successArray = array('200');
                            $failedArray = array('403', '412', '422', '409', '404', '520', '429', '400');
                            $orderCount += 1;
        
                            $orderData['order_ref_id'] = $Order->order_ref_id;
                            $orderData['name'] = $Order->first_name . ' ' . $Order->last_name;
                            $orderData['remark'] = $Order->remark;
                            $orderData['user_id'] = $Order->user_id;
                            $orderData['email'] = 'example@example.com'; //$Order->email;
                            $orderData['phone'] = '9999999999'; //$Order->phone;
                            $orderData['mode'] = $Order->mode;
                            $orderData['address'] = $Order->address1;
                            $orderData['remark'] = $Order->remark;
                            $orderData['contact_id'] = $Order->contact_id;
                            $orderData['amount'] = $Order->amount;
                            if ($Order->account_type == 'vpa') {
                                $paymentMode = 'UPI';
                                $orderData['vpa_address'] = $Order->vpa_address;
                            } else {
                                $paymentMode = 'BANK_ACCOUNT';
                                $orderData['account_number'] = $Order->account_number;
                                $orderData['account_ifsc'] = $Order->account_ifsc;
                            }
                             
                            $Cashfree = new CashfreeHelper;
                            $requestTransfer = $Cashfree->requestDirectTransfer($orderData, $paymentMode);
                            $orderStatus = 'pending';
            
                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                               
                                if (isset($requestTransfer['data']
                                    ->subCode)) {
                                      
                                    $errorDesc = $requestTransfer['data']->message;
                                    if (in_array($requestTransfer['data']->subCode, $successArray)) {
                                        $message = $requestTransfer['data']->message;
                                        $statusCode = $requestTransfer['data']->subCode;
                                        $bank_reference = isset($requestTransfer['data']->data->utr) ? $requestTransfer['data']->data->utr : "";
                                        DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                        $results = DB::select('select @json as json');
                                        $response = json_decode($results[0]->json, true);
                                        if ($response['status'] == '1') {
                                            TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                        }
                                    }
                                    if (in_array($requestTransfer['data']->subCode, $failedArray)) {
        
                                        $errorDesc = isset($requestTransfer['data']->data->transfer->reason) ? $requestTransfer['data']->data->transfer->reason : $errorDesc;
                                        $statusCode = $requestTransfer['data']->subCode;
                                        if (str_contains($errorDesc, 'Not enough available')) {
                                            $errorDesc = 'Something went wrong, please try after some time';
                                        }
                                        if (!str_contains($requestTransfer['data']->message, 'Internal server error')) {
        
                                            $utr = isset($requestTransfer['data']->data->transfer->referenceId) ? $requestTransfer['data']->data->transfer->referenceId : " ";
        
                                            $getServicePkId = DB::table('user_services')
                                                ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
         
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->delay(rand(1,3))->onQueue('payout_update_queue');
                                        }
                                    }
                                }
                              
                            }
                            break;
                        case 'safexpay':
                            $successArray = array('0000', 'S0026', 'S0033', 'S0035');
                            $pendingArray = array('0001', 'E0499', 'E0513');
                            $failedArray = array('0002', '00002', 'B', 'E0005', 'E0010', 'E0011', 'E0021', 'E0027', 'E0030', 'E0039', 'E0046', 'E0049', 'E0055', 'E0058', 'E0092', 'E0151', 'E0152', 'E0153', 'E0154', 'E0155', 'E0156', 'E0158', 'E0160', 'E0161', 'E0165', 'E0187', 'E0197', 'E0198', 'E0211', 'E0212', 'E0213', 'E0214', 'E0221', 'E0237', 'E0249', 'E0279', 'E0359', 'E0389', 'E0404', 'E0405', 'E0406', 'E0407', 'E0409', 'E0429', 'E0435', 'E0452', 'E0478', 'E0480', 'E0492', 'E0494', 'E0495', 'E0497', 'E0498', 'E0506', 'E0510', 'E0511', 'E0521', 'E0522', 'E0523', 'E0530', 'E0531', 'E0532', 'E0541', 'E0507', 'E0542', 'E0543', 'E0544', 'E0545', 'E0546', 'E0547', 'E0553', 'E0552', 'E0554', 'E0558', 'F', 'L0032', 'M', 'N', 'O', 'IP002');
                            $orderCount += 1;
                            //$lockeOrder['status'] = false;
        
                                $SafeXPay = new SafeXPayHelper;
                                $payoutWithoutOtp = $SafeXPay->payoutWithoutOtp($Order->phone, $Order->amount, $Order->account_number, $Order->account_ifsc, 'BANKNAME', $Order->first_name, $Order->mode, 'SAVING', $Order->order_ref_id, $Order->user_id);
                                $response = json_decode($payoutWithoutOtp);
                                if (isset($response->response)) {
                                    if (in_array($response->response->code, $successArray) && $response->payOutBean->statusCode) {
                                        $statusCode = isset($response->payOutBean->statusCode) ? $response->payOutBean->statusCode : $response->response->code;
                                        $errorDesc  = $response->payOutBean->statusDesc;
                                        if (in_array($statusCode, $successArray)) {
                                            $message = $response->payOutBean->statusDesc;
                                            $statusCode = $response->payOutBean->statusCode;
                                            $bank_reference = isset($response->payOutBean->bankRefNo) ? $response->payOutBean->bankRefNo : "";
                                            DB::table('orders')
                                                ->where('user_id', $this->userId)
                                                ->where('order_ref_id', $this->orderRefId)
                                                ->update([
                                                    'payout_id' => $response->payOutBean->payoutId
                                                ]);
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        } elseif (in_array($statusCode, $pendingArray)) {
                                            Order::where('order_id', $Order->order_id)->where('order_ref_id', $Order->order_ref_id)
                                                ->update([
                                                    'status' => 'processing',
                                                    'txt_1' => isset($response->payOutBean->spkRefNo) ? $response->payOutBean->spkRefNo : "",
                                                    'cron_status' => '1',
                                                    'status_code' => $statusCode,
                                                    'status_response' => $response->response->description,
                                                    'payout_id' => $response->payOutBean->payoutId
                                                ]);
                                        } elseif (in_array($statusCode, $failedArray)) {
        
                                            $errorDesc = isset($response->response->description) ? $response->response->description : $errorDesc;
                                            $utr = isset($response->payOutBean->bankRefNo) ? $response->payOutBean->bankRefNo : "";
                                            DB::table('orders')
                                                ->where('user_id', $this->userId)
                                                ->where('order_ref_id', $this->orderRefId)
                                                ->update([
                                                    'payout_id' => isset($response->payOutBean->payoutId) ? $response->payOutBean->payoutId : ''
                                                ]);
                                            $getServicePkId = DB::table('user_services')
                                                ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
        
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                        }
                                    } elseif (in_array($response->response->code, $pendingArray)) {
                                        Order::where('user_id', $this->userId)
                                            ->where('order_ref_id', $this->orderRefId)
                                            ->update([
                                                'status' => 'processing',
                                                'txt_1' => isset($response->payOutBean->spkRefNo) ? $response->payOutBean->spkRefNo : "",
                                                'cron_status' => '1',
                                                'bank_reference' => isset($response->payOutBean->bankRefNo) ? $response->payOutBean->bankRefNo : "",
                                                'status_code' => $response->response->code,
                                                'status_response' => $response->response->description,
                                                'payout_id' => $response->payOutBean->payoutId
                                            ]);
                                    } elseif (in_array($response->response->code, $failedArray)) {
                                        $errorDesc = isset($response->response->description) ? $response->response->description : "";
                                        $statusCode = isset($response->response->code) ? $response->response->code : "";
        
                                        $utr = isset($response->payOutBean->bankRefNo) ? $response->payOutBean->bankRefNo : "";
                                        DB::table('orders')
                                            ->where('user_id', $this->userId)
                                            ->where('order_ref_id', $this->orderRefId)
                                            ->update([
                                                'payout_id' => isset($response->payOutBean->payoutId) ? $response->payOutBean->payoutId : ''
                                            ]);
                                        $getServicePkId = DB::table('user_services')
                                            ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                            
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    }
                                }
                            break;
        
                        case 'easebuzz':
        
                            $orderCount += 1;
        
                                $orderData['order_ref_id'] = $Order->order_ref_id;
                                $orderData['name'] = $Order->first_name . ' ' . $Order->last_name;
                                $orderData['remark'] = $Order->remark;
                                $orderData['user_id'] = $Order->user_id;
                                $orderData['email'] = 'example@example.com'; //$Order->email;
                                $orderData['phone'] = '9999999999'; //$Order->phone;
                                $orderData['mode'] = $Order->mode;
                                $orderData['address'] = $Order->address1;
                                $orderData['remark'] = $Order->remark;
                                $orderData['contact_id'] = $Order->contact_id;
                                $orderData['amount'] = $Order->amount;
                                if ($Order->account_type == 'vpa') {
                                    $paymentMode = 'UPI';
                                    $orderData['vpa_address'] = $Order->vpa_address;
                                } else {
                                    $paymentMode = 'BANK_ACCOUNT';
                                    $orderData['account_number'] = $Order->account_number;
                                    $orderData['account_ifsc'] = $Order->account_ifsc;
                                }
                                $eazeBuzz = new EaseBuzzHelper;
                                $requestTransfer = $eazeBuzz->quickTransfer($orderData, $paymentMode);
                                $orderStatus = 'pending';
                                if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                    if (
                                        isset($requestTransfer['data']->success) &&
                                        ($requestTransfer['data']->success == true &&
                                            $requestTransfer['data']->data->transfer_request->status == 'success')
                                    ) {
        
                                        $message = @$requestTransfer['data']->message;
                                        $statusCode = 200;
                                        $bank_reference = isset($requestTransfer['data']->data->transfer_request->unique_transaction_reference) ? $requestTransfer['data']->data->transfer_request->unique_transaction_reference : "";
                                        DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                        $results = DB::select('select @json as json');
                                        $response = json_decode($results[0]->json, true);
                                        if ($response['status'] == '1') {
                                            TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                        }
                                    } else if (
                                        isset($requestTransfer['data']->success) &&
                                        ($requestTransfer['data']->success == true &&
                                            $requestTransfer['data']->data->transfer_request->status == 'accepted')
                                    ) {
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $requestTransfer['data']->data->transfer_request->id]);
                                    } else if (isset($requestTransfer['data']
                                        ->success) && $requestTransfer['data']
                                        ->success == false
                                    ) {
                                        $errorMsg = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "";
                                        $errorDesc = isset($requestTransfer['data']->data->transfer_request->failure_reason) ? $requestTransfer['data']->data->transfer_request->failure_reason : $errorMsg;
                                        $statusCode = '';
                                        if (str_contains($errorDesc, 'Insufficient account balance.')) {
                                            $errorDesc = 'Something went wrong, please try after some time';
                                        }
        
                                        $utr = isset($requestTransfer['data']->data->transfer_request->id) ? $requestTransfer['data']->data->transfer_request->id : " ";
                                        $getServicePkId = DB::table('user_services')
                                            ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    } else if (isset($requestTransfer['data']
                                        ->failure)) {
                                        $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : "NA";
                                        $statusCode = '';
                                        if (str_contains($errorDesc, 'Insufficient account balance.')) {
                                            $errorDesc = 'Something went wrong, please try after some time';
                                        }
                                        $utr = isset($requestTransfer['data']->data->transfer->referenceId) ? $requestTransfer['data']->data->transfer->referenceId : " ";
                                        $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)
                                        ->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order',  $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    }
                                }
                            break;
                        case 'instantpay':
        
                            $orderCount += 1;
        
                                $failedArray = [
                                    'RPI', 'UAD', 'IAC', 'IAT', 'AAB', 'IAB', 'ISP', 'DID', 'DTX', 'IAN', 'IRA', 'DTB', 'RBT', 'SPE', 'SPD', 'UED', 'IEC', 'IRT', 'ITI', 'TSU', 'IPE', 'ISE', 'TRP', 'OUI', 'ODI', 'TDE', 'DLS', 'RNF', 'RAR', 'IVC',
                                    'IUA', 'SNA', 'ERR', 'FAB', 'UFC', 'OLR', 'EOP', 'ONV', 'RAB'
                                ];
                                $instantPay = new InstantPayHelper;
                                $requestTransfer = $instantPay->instantpayTransfer($Order);
                                $orderStatus = 'pending';
                                if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                    DB::table('orders')
                                        ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                        ->update(['cron_date' => date('Y-m-d H:i:s')]);
        
                                    if (isset($requestTransfer['data']->statuscode) && $requestTransfer['data']->statuscode == 'TXN') {
        
                                        $message = $requestTransfer['data']->status;
                                        $statusCode = 200;
                                        $bank_reference = isset($requestTransfer['data']->data->txnReferenceId) ? $requestTransfer['data']->data->txnReferenceId : "";
                                        if ($bank_reference != '00' && $bank_reference != '') {
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        }
                                    } else if (isset($requestTransfer['data']->statuscode) && ($requestTransfer['data']->statuscode == 'TUP')) {
                                        $refId = @$requestTransfer['data']->data->externalRef;
                                        DB::table('orders')
                                            ->where(['user_id' => $Order->user_id, 'order_ref_id' => $Order->order_ref_id])
                                            ->update(['payout_id' => $refId, 'cron_date' => date('Y-m-d H:i:s')]);
                                    } else if (isset($requestTransfer['data']
                                        ->statuscode) && in_array($requestTransfer['data']
                                        ->statuscode, $failedArray)) {
                                        $errorMsg = $errorDesc = isset($requestTransfer['data']->status) ? $requestTransfer['data']->status : "";
                                        $statusCode = '';
                                        if (in_array($requestTransfer['data']
                                            ->statuscode, ['IAB'])) {
                                            $errorDesc = 'Something went wrong, please try after some time';
                                        }
        
                                  
                                        $utr = @$requestTransfer['data']->data->txnReferenceId;
                                        $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                        dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                        ->onQueue('payout_update_queue');
                                    }
                                }
                            break;
        
                        case 'razorpay':
                            $successArray = array('processed');
                            $pendingArray = array('pending', 'processing');
                            $failedArray = array('rejected', 'cancelled');
                            $reversedArray = array('reversed');
                            $orderCount += 1;
                            //   $lockeOrder['status'] = false;
                                $razorpay = new RazorpayHelper;
                                $requestTransfer = $razorpay->razorpayCompositePayout($Order);
                                $orderStatus = 'pending';

                                if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {

                                    $fundAccountId = isset($requestTransfer['data']->id) ? $requestTransfer['data']->id : "";
                                    self::orderPayoutId($Order->order_ref_id, $Order->user_id, $fundAccountId);
                                    if (isset($requestTransfer['data']
                                        ->status)) {
                                    
                                        $errorDesc = isset($requestTransfer['data']->error->reason) ? $requestTransfer['data']->error->reason : " No error message found";
                                        if (in_array($requestTransfer['data']
                                            ->status, $successArray)) {
                                            $message = 'Order processed successfully.';
                                            $statusCode = '000';
                                            $bank_reference = isset($requestTransfer['data']->utr) ? $requestTransfer['data']->utr : "";
                                            DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                            $results = DB::select('select @json as json');
                                            $response = json_decode($results[0]->json, true);
                                            if ($response['status'] == '1') {
                                                TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                            }
                                        }
                                        if (in_array($requestTransfer['data']
                                            ->status, $failedArray)) {
        
                                            $errorDesc =  isset($requestTransfer['data']->error->reason) ? $requestTransfer['data']->error->reason : $requestTransfer['data']->error->description;
                                            $statusCode = '003';
                                            if (str_contains($errorDesc, 'Not enough available')) {
                                                $errorDesc = 'Something went wrong, please try after some time';
                                            }
        
                                            $utr = isset($requestTransfer['data']->utr) ? $requestTransfer['data']->utr : "";
                                            $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
        
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                        }
                                    } else {
                                        if (isset($requestTransfer['data']->error->code) && in_array($requestTransfer['data']->error->code, array('BAD_REQUEST_ERROR'))) {
        
                                            $errorDesc =  isset($requestTransfer['data']->error->description) ? $requestTransfer['data']->error->description : '';
                                            $statusCode = '003';
                                            if (str_contains($errorDesc, 'Not enough available')) {
                                                $errorDesc = 'Something went wrong, please try after some time';
                                            }
        
                                            $utr = isset($requestTransfer['data']->utr) ? $requestTransfer['data']->utr : "";
                                            $getServicePkId = DB::table('user_services')
                                            ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
        
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                        }
                                    }
                                }
                            break;
                        case 'bankopen':
                            $successArray = array('15', '103', '4');
                            $pendingArray = array('350');
                            $failedArray = array('37', '353', '343');
                            $orderCount += 1;

                            $orderData['order_ref_id'] = $Order->order_ref_id;
                            $orderData['name'] = $Order->first_name . ' ' . $Order->last_name;
                            $orderData['remark'] = $Order->remark;
                            $orderData['user_id'] = $Order->user_id;
                            $orderData['email'] = 'example@example.com'; //$Order->email;
                            $orderData['phone'] = '9999999999'; //$Order->phone;
                            $orderData['mode'] = $Order->mode;
                            $orderData['address'] = $Order->address1;
                            $orderData['contact_id'] = $Order->contact_id;
                            $orderData['amount'] = $Order->amount;
                            $orderData['purpose'] = $Order->purpose;
                            if ($Order->account_type == 'vpa') {
                                $paymentMode = 'UPI';
                                $orderData['vpa_address'] = $Order->vpa_address;
                            } else {
                                $paymentMode = 'BANK_ACCOUNT';
                                $orderData['account_number'] = $Order->account_number;
                                $orderData['account_ifsc'] = $Order->account_ifsc;
                            }

                            $bankOpen = new BankopenHelper;
                            $requestTransfer = $bankOpen->initPayout($orderData, $paymentMode);

                            if (isset($requestTransfer['data']) && $requestTransfer['data'] != null) {
                                if (isset($requestTransfer['data']
                                    ->data->transaction_status_id) && $requestTransfer['data']
                                    ->status == 200) {

                                    $errorDesc = isset($requestTransfer['data']->data->bank_error_message) ? $requestTransfer['data']->data->bank_error_message : "";
                                    if (in_array($requestTransfer['data']->data->transaction_status_id, $successArray)) {
                                        $message = $requestTransfer['data']->data->bank_error_message;
                                        $statusCode = $requestTransfer['data']->data->transaction_status_id;
                                        $bank_reference = isset($requestTransfer['data']->data->open_transaction_ref_id) ? $requestTransfer['data']->data->open_transaction_ref_id : "";
                                        DB::select("CALL OrderStatusProcessedUpdate('" . $Order->order_ref_id . "', $Order->user_id, 'processed', '" . $message . "', '" . $statusCode . "', '" . $bank_reference . "', @json)");
                                        $results = DB::select('select @json as json');
                                        $response = json_decode($results[0]->json, true);
                                        if ($response['status'] == '1') {
                                            TransactionHelper::sendCallback($Order->user_id, $Order->order_ref_id, 'processed');
                                        }
                                    }
                                    if (in_array($requestTransfer['data']->data->transaction_status_id, $failedArray)) {

                                        $errorDesc = isset($requestTransfer['data']->data->bank_error_message) ? $requestTransfer['data']->data->bank_error_message : $errorDesc;
                                        $statusCode = $requestTransfer['data']->data->transaction_status_id;
                                        if (str_contains($errorDesc, 'Not enough available')) {
                                            $errorDesc = 'Something went wrong, please try after some time';
                                        }
                                        if (!str_contains($requestTransfer['data']->data->bank_error_message, 'Internal server error')) {

                                            $utr = isset($requestTransfer['data']->data->open_transaction_ref_id) ? $requestTransfer['data']->data->open_transaction_ref_id : " ";

                                            $getServicePkId = DB::table('user_services')
                                                ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                        }
                                    }
                                } else {

                                    if (isset($requestTransfer['data']
                                    ->status) && !empty($requestTransfer['data']
                                    ->status) && in_array($requestTransfer['data']
                                    ->status, [422, 401, 403])) {
                                        $errorDesc = isset($requestTransfer['data']->message) ? $requestTransfer['data']->message : 'Transaction failed';
                                        $statusCode = @$requestTransfer['data']->status;
                                        $utr = '';
                                        $getServicePkId = DB::table('user_services')
                                                ->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                                            dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($Order->order_ref_id, $Order->user_id, 'failed_order', $getServicePkId->id, $errorDesc, $statusCode, $utr, 'failed'))
                                            ->onQueue('payout_update_queue');
                                    }
                                }
                            }
                            break;
                    }
                }
        } catch (\Exception  $e) {
            //Storage::disk('local')->append($fileName, $e . date('H:i:s'));
            \Log::info('After dispatching OrderProcessApiCallJob', ['error' => $e->getMessage()]);
        }
    }

    public static function orderPayoutId($orderRefId, $userId, $payoutId)
    {
        if (isset($orderRefId) && isset($orderRefId) && isset($payoutId)) {
            DB::table('orders')
                ->where(['order_ref_id' => $orderRefId, 'user_id' => $userId])
                ->update(['payout_id' => $payoutId]);
            return true;
        } else {
            return true;
        }
    }

    public function retryUntil()
    {
        return now()->addHours(10);
    }
}
