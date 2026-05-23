<?php

namespace App\Http\Controllers\Clients\Api\v1;





use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Crypt;


use Validations\OrderValidation as Validations;
use App\Models\ProductCommission;
use Illuminate\Pagination\Paginator;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Contact;
use App\Helpers\ResponseHelper;
use App\Helpers\CryoHelper;
use App\Jobs\OrderCancelEmail;
use App\Events\OrderFailed;
use App\Events\OrderReversed;
use App\Events\OrderSuccess;
use Transaction as TransactionHelper;
use Cashfree;
use CommonHelper;
use App\Helpers\HashHelper;
use App\Helpers\CashfreeAutoCollectHelper;

use App\Helpers\NumberFormat;
use App\Helpers\UserApiLogHelper;
use App\Helpers\AepsReconsilation;
use App\Helpers\BranchXHelper;
use App\Helpers\MApiLogHelper;
use App\Helpers\WebhookLogHelper;
use App\Helpers\MmoneyHelper;
use App\Helpers\Chypierpay;
use App\Models\GlobalConfig;
use App\Models\UserConfig;
use DB;
use Storage;
use Carbon\Carbon;
use DateTime;

class OrderController extends Controller
{


    public function initiateOrder()
    {
        \Log::info("Calling Function initiateOrder");
        
       /* $reqData = array(
          "mode"=>"IMPS", //strtoupper($post->mode),
          "remarks"=> "Vendor Payout",
          "amount"=> 10,
          "type"=> "vendor",
          "bene_name"=> 'Sanjay Yadav'??$user->name,
          "bene_mobile"=> '8726241799',//$user->mobile,
          "bene_email"=> 'sy1904711@gmail.com',//$user->email,
          "bene_acc"=> '001891800042263',//$post->account,
          "bene_ifsc"=> 'YESB0000018',//strtoupper($post->ifsc),
          "bene_acc_type"=> "Saving",
          "refid"=> '345345345',
          "bene_bank_name"=> 'Yes Bank'//$post->bank//$post->bank
            
        );
        $request = array(
            "method" => "POST",
            "url" => "pay/singlepayout",
            "parameter" => $reqData
        );
        $chypierpay = new Chypierpay();
        $res = $chypierpay->hit($request);
        $output = json_encode($res);
        $response = json_decode($output);*/
    }

    public function index(Request $request)
    {
        \Log::info("Calling Function index");
        $header = $request->header();
        $userSaltKey = CommonHelper::getUserSalt($request["auth_data"]['user_id']);

        //making hash
        $hash = HashHelper::init()->generate(HashHelper::FETCH_ALL_ORDERS, $header['php-auth-user'][0], $userSaltKey);

        //Storage::put('orderSignature'.time().'.txt', print_r($hash, true));
        //user signature
        $signature = isset($header['signature'][0]) ? $header['signature'][0] : '';
        $aaray = array('user_id' => $request["auth_data"]['user_id'], 'rafifintech' => $hash, 'client' => $signature);
        //Storage::put('orderSignature'.$request["auth_data"]['user_id'].'_'.time().'.txt', print_r($aaray, true));

        //match signature
        if (!hash_equals($hash, $signature)) {
            return ResponseHelper::failed('Your signature is invalid.');
        }


        $userId = $request["auth_data"]['user_id'];
        $serviceId = $request["auth_data"]['service_id'];

        $orders = DB::table('orders')->select('orders.order_ref_id as orderRefId', 'orders.client_ref_id as clientRefId', 'contacts.contact_id as contactId', 'orders.bank_reference as bankReference', 'contacts.first_name as firstName', 'contacts.last_name as lastName', 'contacts.email as email', 'contacts.phone as phone', 'contacts.account_type as accountType', 'contacts.account_number as accountNumber', 'contacts.account_ifsc as ifsc', 'vpa_address as vpaAddress', 'card_number as cardNumber', 'orders.amount as amount', 'orders.purpose as purpose', 'orders.currency as currency', 'orders.mode as mode', 'orders.narration as narration', 'orders.remark as remark', 'orders.udf1 as udf1', 'orders.udf2 as udf2', 'orders.status as status', 'orders.created_at as created_at')
            ->leftJoin('contacts', 'orders.contact_id', 'contacts.contact_id')
            ->where('orders.client_ref_id', '!=', null)
            ->where('orders.user_id', $userId)
            ->orderBy('orders.id', 'DESC');
        if (isset($request->offset) && isset($request->limit)) {
            $orders->offset($request->offset);
            $orders->limit($request->limit);
        }
        $orders = $orders->get();
        foreach ($orders as $key => &$value) {
            unset($value->bulk_payout_detail, $value->contact, $value->user);
            if ($value->accountType == 'card') {
                unset($value->accountNumber, $value->ifsc, $value->vpaAddress);
            }
            if ($value->accountType == 'vpa') {
                unset($value->accountNumber, $value->ifsc, $value->cardNumber);
            }
            if ($value->accountType == 'bank_account') {
                unset($value->vpaAddress, $value->cardNumber);
            }
        }
        if (!$orders->isEmpty()) {
            return ResponseHelper::success('Record fetched successfully.', $orders);
        } else {
            return ResponseHelper::failed('No orders found. Its never to late to start adding one.', []);
        }
    }

    public function fetchById(Request $request, $orderId)
    {
        \Log::info("Calling Function fetchById");

        $header = $request->header();
        $userSaltKey = CommonHelper::getUserSalt($request["auth_data"]['user_id']);

        //making hash
        $hash = HashHelper::init()->generate(HashHelper::FETCH_ORDER_BY_ID, $header['php-auth-user'][0], $userSaltKey, $orderId);


        //user signature
        $signature = isset($header['signature'][0]) ? $header['signature'][0] : '';
        $aaray = array('user_id' => $request["auth_data"]['user_id'], 'rafifintech' => $hash, 'client' => $signature);
        //Storage::put('orderSignaturefetchBYId'.$request["auth_data"]['user_id'].'_'.time().'.txt', print_r($aaray, true));

        //match signature
        if (!hash_equals($hash, $signature)) {
            return ResponseHelper::failed('Your signature is invalid.');
        }



        $userId = $request["auth_data"]['user_id'];
        $serviceId = $request["auth_data"]['service_id'];

        $orders = DB::table('orders')->select('orders.status', 'contacts.account_type')
            ->leftJoin('contacts', 'orders.contact_id', 'contacts.contact_id')
            ->where('orders.order_ref_id', $orderId)
            ->orWhere('orders.client_ref_id', $orderId)
            ->where('orders.user_id', $userId)->first();
        if (isset($orders)) {
            $order = DB::table('orders')->select(self::columnSelectResponse($orders->status, $orders->account_type))
                ->leftJoin('contacts', 'orders.contact_id', 'contacts.contact_id')
                ->where('orders.order_ref_id', $orderId)
                ->orWhere('orders.client_ref_id', $orderId)
                ->where('orders.user_id', $userId)->first();
            if ($orders->status == 'processed') {
                return ResponseHelper::success('Record fetched successfully.', $order);
            } elseif ($orders->status == 'failed') {
                return ResponseHelper::failed('Record is failed.', $order);
            } elseif ($orders->status == 'processing') {
                return ResponseHelper::pending('Record is processing successfully.', $order);
            } else {
                return ResponseHelper::success('Record fetched successfully.', $order);
            }
        } else {
            return ResponseHelper::failed('No orders found.', []);
        }
    }

    public function store(Request $request)
    {
        
       \Log::info("Calling Function store");
        $header = $request->header();
        $userSaltKey = CommonHelper::getUserSalt($request["auth_data"]['user_id']);

        //making hash
        $hash = HashHelper::init()->generate(HashHelper::CREATE_ORDER, $header['php-auth-user'][0], $userSaltKey, $request->all());

        //user signature
        $signature = isset($header['signature'][0]) ? $header['signature'][0] : '';
        $aaray = array('user_id' => $request["auth_data"]['user_id'], 'rafifintech' => $hash, 'client' => $signature);
        //Storage::put('orderSignatureStore'.$request["auth_data"]['user_id'].'_'.time().'.txt', print_r($aaray, true));


        $userId = $request["auth_data"]['user_id'];
        $serviceId = $request["auth_data"]['service_id'];
        // dd($userId);
        $status = CommonHelper::isServiceEnabled($userId,$serviceId,'isserviceEnabled');
        // dd($status);

        if(!$status){
            return response()->json([
                'status'=> false,
                'message'=> 'Downtime started now'
            ]);
        }
        $validation = new Validations($request);
        $validator = $validation->addOrder();
       
        $validator->after(function ($validator) use ($request, $userId, $hash, $signature) {
        
            //match signature
            if (strpos($request->amount, ".") !== false) {
                if (strlen(strrchr($request->amount, '.')) - 1 > 2) {
                    $validator->errors()->add('amount', 'Only 2 decimal except in amount');
                }
            }
            
           
           
                $User = User::where('id', $userId)->where('is_active', '1')->first();
                if (empty($User)) {
                    $validator->errors()->add('userId', 'User Account disabled');
                } else {
                    $isAvailable = DB::table('user_services')
                        ->where(['user_id' => $userId, 'service_id' => PAYOUT_SERVICE_ID])
                        ->select('is_active', 'transaction_amount')->first();
                    if (isset($isAvailable) && $isAvailable->is_active == '1') {

                        $totalAmount =  $request->amount;
                        if ($totalAmount >= $isAvailable->transaction_amount) {
                            $validator->errors()->add('amount', 'Insufficient funds.');
                        }
                        
                        // if ($totalAmount < 100) {
                        //   $validator->errors()->add('amount', 'Total amount should be at least 100.');
                        // }
                        
                    } else {
                        $validator->errors()->add('userId', 'Your payout service is disabled.');
                    }
                }
                
                $Contact = DB::table('contacts')->select('user_id','account_number','account_type')->where('contact_id', $request->contactId)->where('user_id', $userId)->first();
                if (empty($Contact)) {
                    $validator->errors()->add('contactId', 'contactId is not valid');
                } else {
                    
                    $contactIds = DB::table('contacts')
                    ->where('account_number', $Contact->account_number)
                    ->where('user_id',$Contact->user_id)
                    ->pluck('contact_id');
                    
                    // dd($contactIds);
                    
                    $txnCount = DB::table('orders')
                    ->whereIn('contact_id', $contactIds)
                    ->where('user_id',$Contact->user_id)
                    ->where('created_at', '>=', now()->subDay())
                    ->count();
                    
                    if($Contact->user_id != '554'){
                        if($txnCount >= 2){
                                $validator->errors()->add('contactId', 'Only 2 payouts allowed in 24 hours for this bank account');
                        }
                        
                        
                    }
                    
                    


                   
                    $mode = CommonHelper::case($request->mode, 'l');
                    if ($Contact->account_type == 'bank_account') {
                        if (!in_array($mode, ['neft', 'imps', 'rtgs'])) {
                            $validator->errors()->add('mode', 'Please send valid mode example. imps, neft, rtgs');
                        }
                    } elseif ($Contact->account_type == 'vpa') {
                        if ($mode != 'upi') {
                            $validator->errors()->add('mode', 'Please send valid mode example. upi');
                        }
                    } elseif ($Contact->account_type == 'card') {
                        if ($mode != 'card') {
                            $validator->errors()->add('mode', 'Please send valid mode example. card');
                        }
                    }
                }
                $Order = Order::where('client_ref_id', $request->clientRefId)->count();
                if ($Order) {
                    $validator->errors()->add('clientRefId', 'Client Ref Id all ready exists.');
                }
            
        });
        if ($validator->fails()) {
             $errors = $validator->errors()->first();
             return ResponseHelper::missing($errors);
        } else {

            $UConfig = UserConfig::where(['user_id' => $userId, 'api_integration_id' => 'int_1654155017'])
                ->count();
            if ($UConfig == 1) {
                $GlobalConfig = GlobalConfig::select('attribute_1', 'attribute_2', 'attribute_3', 'attribute_4')
                    ->where(['slug' => 'partner_account_balance', 'attribute_4' => '1'])
                    ->first();
                if (isset($GlobalConfig) && !empty($GlobalConfig)) {
                    if ($GlobalConfig->attribute_3 < $request->amount) {
                        return ResponseHelper::failed('E40321:Something went wrong, please try after some time.');
                    }
                }
            }

            $data = $request->all();
            $getProductId = CommonHelper::getProductId($data['mode'], 'payout');
            $productId = '';
            $serviceId = '';
            if ($getProductId) {
                $productId = $getProductId->product_id;
                $serviceId = $getProductId->service_id;
            }
            /*dd(event(new OrderFailed(49, 'REF68690772111647DBE3', '', 'soredd', '')),event(new OrderSuccess(49, 'REF686904884838489AE5', '444', '', '','666','')),event(new OrderReversed(49, 'REF68690163025882E6CE', '', 'failed', '')));*/
            $getProductConfig = TransactionHelper::getProductConfig($data['mode'], $serviceId);
            if ($getProductConfig['status']) {
                if ($getProductConfig['data']['min_order_value'] <= $data['amount'] && $getProductConfig['data']['max_order_value'] >= $data['amount']) {
                    // Get Total Amount Fee and Tax Amount
                    $orderLastWitoutProcess = DB::table('orders')->select('created_at')
                        ->where('user_id', $userId)
                        ->orderBy('id', 'desc')->first();
                    $orderRefId = CommonHelper::getRandomString2('REF', false);
                    $getFeesAndTaxes = TransactionHelper::getFeesAndTaxes($productId, $data['amount'], $userId);
                    $header = $request->header();
                    $data['agent']['ip'] = isset($header["cf-connecting-ip"][0]) ? $header["cf-connecting-ip"][0] : $request->ip();
                    $data['agent']['userAgent'] = isset($header["user-agent"][0]) ? $header["user-agent"][0] : "";
                    $data['charges'] = $getFeesAndTaxes;

                    $orderCreate = TransactionHelper::createTransactionAndOrder($orderRefId, $userId, $serviceId, $productId, $data);
                    // dd($orderCreate);
                    if ($orderCreate['status']) {
                    //   dd($userId); 
                      dispatch(new \App\Jobs\PayoutBalanceDebitAndStatusUpdateJob($orderRefId, $userId, 'balance_debit', '', '', '', '', ''))->onQueue('payout_debit_queue');
                     
                       
                        $orderInfo = ['clientRefId' => $data['clientRefId'], 'orderRefId' => $orderRefId, 'status' => 'queued'];
                        return ResponseHelper::success('Order accepted successfully', $orderInfo, '200');
                    } else {
                        return ResponseHelper::failed($orderCreate['message'], []);
                    }
                } else {
                    $checkAndLock['message'] = $data['amount'] . ' Provided amount is not in range for ' . $data['mode'] . ' Transaction';
                    return ResponseHelper::failed($checkAndLock['message'], []);
                }
            } else {
                $checkAndLock['message'] = $getProductConfig['message'];
                return ResponseHelper::failed($checkAndLock['message'], []);
            }
        }
    }


    /**
     * Create Order
     *
     * @param array $orderArray
     * @param [type] $userId
     * @param [type] $contactId
     * @param [type] $productId
     * @param [type] $integrationId
     * @param [type] $payout_reference_id
     * @return void
     */
    public static function createOrder($orderArray = [], $userId = '', $contactId = '', $productId = '', $integrationId = '', $payout_reference_id = '', $serviceId = '')
    {
        \Log::info("Calling Function createOrder");
        
        $getCharges = TransactionHelper::getFeesAndTaxes($productId, $orderArray['amount'], $userId);

        $order = new Order;
        $order->order_id = CommonHelper::getRandomString('ord');
        $order->contact_id = $contactId;
        $order->product_id = $productId;
        $order->service_id = $serviceId;
        $order->client_ref_id = $orderArray['clientRefId'];
        $order->integration_id = null;
        $order->user_id = $userId;
        $order->batch_id = 'NA';
        $order->order_ref_id = $payout_reference_id;
        $order->currency = 'INR';
        $order->amount = $orderArray['amount'];
        $order->fee = $getCharges['fee'];
        $order->tax = $getCharges['tax'];
        $order->mode = CommonHelper::case($orderArray['mode'], 'u');
        $order->purpose = CommonHelper::case($orderArray['purpose'], 'u');
        $order->narration = null;
        $order->remark =  isset($orderArray['remark']) ? $orderArray['remark'] : 'NA';
        $order->txt_3 = $getCharges['margin'];
        $order->ip = $orderArray['ip'];
        $order->area =  $orderArray['area'];
        $order->user_agent =  $orderArray['userAgent'];
        $order->status = 'queued';
        $data = $order->save();
        if ($data) {
            $response['status'] = true;
            $response['message'] = 'Order created';
            $response['data'] = $order;
        } else {
            $response['status'] = false;
            $response['message'] = 'DB action failed';
        }
        return $response;
    }

    public static function columnSelectResponse($ordersStatus, $accountType)
    {
        $selectingColumn = array('orders.order_ref_id as orderRefId', 'orders.client_ref_id as clientRefId', 'contacts.contact_id as contactId', 'contacts.first_name as firstName', 'contacts.last_name as lastName', 'contacts.email as email', 'contacts.phone as phone', 'contacts.account_type as accountType', 'orders.amount as amount', 'orders.purpose as purpose', 'orders.currency as currency', 'orders.mode as mode', 'orders.narration as narration', 'orders.remark as remark', 'orders.udf1', 'orders.udf2', 'orders.status as status', 'orders.created_at as createdAt');
        if ($ordersStatus == 'processed') {
            array_push($selectingColumn, 'orders.bank_reference as bankReference');
        } elseif ($ordersStatus == 'failed') {
            array_push($selectingColumn, 'orders.failed_message as failedMessage');
        } elseif ($ordersStatus == 'cancelled') {
            array_push($selectingColumn, 'orders.cancellation_reason as cancellationReason', 'orders.cancelled_at as cancelledAt');
        } elseif ($ordersStatus == 'reversed') {
            array_push($selectingColumn, 'orders.bank_reference as bankReference');
        }

        if ($accountType == 'vpa') {
            array_push($selectingColumn, 'vpa_address as vpa');
            return $selectingColumn;
        } elseif ($accountType == 'card') {
            array_push($selectingColumn, 'card_number as cardNumber');
            return $selectingColumn;
        } else {
            array_push($selectingColumn, 'account_number as accountNumber', 'account_ifsc as ifsc');
            return $selectingColumn;
        }
    }
    
    public function status(Request $request)
    {
      
        $header = $request->header();
        $userSaltKey = CommonHelper::getUserSalt($request["auth_data"]['user_id']);

        //making hash
        $hash = HashHelper::init()->generate(HashHelper::CREATE_ORDER, $header['php-auth-user'][0], $userSaltKey, $request->all());

        //user signature
        $signature = isset($header['signature'][0]) ? $header['signature'][0] : '';
        $aaray = array('user_id' => $request["auth_data"]['user_id'], 'rafifintech' => $hash, 'client' => $signature);

        $userId = $request["auth_data"]['user_id'];
        $serviceId = $request["auth_data"]['service_id'];
       
        

        $validation = new Validations($request);
        $validator = $validation->ordeStatus();
        $validator->after(function ($validator) use ($request, $userId, $hash, $signature) {
         $OrderData = Order::where('client_ref_id', $request->clientRefId)->first(['client_ref_id']);
        if (empty($OrderData)) {
            $validator->errors()->add('clientRefId', 'Invalid clientRefId.');
        }
        
        });
        if ($validator->fails()) {
              $errors = $validator->errors()->messages();
                $firstErrorMessages = '';
                foreach ($errors as $key => $messages) {
                    $firstErrorMessages = $messages[0];
                }
            return ResponseHelper::missing($firstErrorMessages);
        } else {
             $OrderData = Order::where('client_ref_id', $request->clientRefId)->first(['client_ref_id','order_ref_id','bank_reference','status']);
             $resp['clientRefId'] = $OrderData['client_ref_id'];   
             $resp['orderRefId'] =  $OrderData['order_ref_id'];    
             $resp['status'] = $OrderData['status'];  
             $resp['bank_reference'] = $OrderData['bank_reference'];
            return ResponseHelper::success('status fetch successfully', $resp, '200');

           
        }
    }
    
 
    
     public function statusCheck(Request $request)
    {
        
        $header = $request->header();
        $userSaltKey = CommonHelper::getUserSalt($request["auth_data"]['user_id']);

        //making hash
        $hash = HashHelper::init()->generate(HashHelper::CREATE_ORDER, $header['php-auth-user'][0], $userSaltKey, $request->all());

        //user signature
        $signature = isset($header['signature'][0]) ? $header['signature'][0] : '';
        $aaray = array('user_id' => $request["auth_data"]['user_id'], 'rafifintech' => $hash, 'client' => $signature);
        //Storage::put('orderSignatureStore'.$request["auth_data"]['user_id'].'_'.time().'.txt', print_r($aaray, true));


        $userId = $request["auth_data"]['user_id'];
        $serviceId = $request["auth_data"]['service_id'];
        
        $validation = new Validations($request);
        $validator = $validation->ordeCheckStatus();
        $validator->after(function ($validator) use ($request, $userId, $hash, $signature) {
         $OrderData = Order::where('client_ref_id', $request->order_ref_id)->first(['order_ref_id']);
        if (empty($OrderData)) {
            $validator->errors()->add('order_ref_id', 'Invalid order_ref_id.');
        }
        
        });
        if ($validator->fails()) {
              $errors = $validator->errors()->messages();
                $firstErrorMessages = '';
                foreach ($errors as $key => $messages) {
                    $firstErrorMessages = $messages[0];
                }
            return ResponseHelper::missing($firstErrorMessages);
        }
        
        $order = Order::where('client_ref_id', $request->order_ref_id)
                     ->whereIn('status', ['processing', 'processed'])
                     ->first();
                     
        
        
        $route = CommonHelper::defaultPayoutRoute('api_payout_route');
        $case = $route['slug'];
        $integrationId = $route['integration_id'];
        
       
        

        
        if ($case == 'mmoney') {
            // dd("here in mmoney");
            $helper = new MmoneyHelper;
            $response = $this->processOrderStatus($order, $helper);
            return $response;
        }
        
        if ($case == 'branchX') {
            // dd("here in rafi");
            $helper = new BranchXHelper;
            $response = $this->processOrderStatus($order, $helper);
            return $response;
        }
        if ($case == 'cyroPayout') {
            // dd("here in rafi");
            $helper = new CryoHelper;
            $response = $this->processOrderStatus($order, $helper);
            // dd($response);
            return $response;
        }
        if ($case == 'idfcpayout') {
           
        }
    }
    
    /**
     * Process the order status with the given helper
     * 
     * @param Order $order The order object
     * @param object $helper The helper object (MmoneyHelper or BranchXHelper)
     * @return void
     */
    public function processOrderStatus($order, $helper)
    {
        if (empty($order->cron_date)) {
            return;
        }
        // dd($order);
      
    
        $requestTransfer = $helper->cyroTransferStatus($order->order_ref_id, $order->cron_date, $order->user_id);
        
       
    
        if (empty($requestTransfer['data'])) {
            return;
        }
    
        $data = $requestTransfer['data'];
        $errorDesc = isset($data->status) ? $data->status : '';
        $bank_reference = '';
        $status = 'pending';
        $failedArray = ['Failed', 'Refunded', 'Fail', 'TXF', 'TNF'];
    
        // Normalize statuscode key (some APIs use statuscode or statusCode)
        $statuscode = $data->statuscode ?? $data->statusCode ?? null;
    
        if ($statuscode) {
            \Log::info($statuscode, ['status' => $data->status]);
            if ($statuscode === 'TXN' || ($statuscode == 107 && $data->status == 'SUCCESS') ) {
                 \Log::info('into success');
                $this->handleTxnStatus($order, $data, $errorDesc);
            } elseif (
                in_array($statuscode, $failedArray) ||
                ($statuscode == '107' && $data->status == 'FAILED') ||
                $statuscode == '61'
            ) {
                 \Log::info('into failed');
                $this->handleFailedStatus($order, $data, $errorDesc);
            } elseif ($statuscode === 'ERR' && (empty($data->refno) || $data->refno === '00')) {
                $this->handleErrorStatus($order, $data, $errorDesc);
            }
    
            $this->updateBulkPayout($order, $status, $errorDesc, $bank_reference);
            
            return $requestTransfer;
        }
    }
    
    
    /**
     * Handle transaction status
     * 
     * @param Order $order The order object
     * @param object $data The response data
     * @param string $errorDesc The error description
     * @return void
     */
    public function handleTxnStatus($order, $data, $errorDesc)
    { 
        // Get txnstatus from either trans_status or status
        $txnstatus = $data->trans_status ?? $data->status ?? null;
    
        if ($txnstatus == 'reversed') {
            $status = "reversed";
            $errorDesc = isset($data->refno) ? $data->refno : $errorDesc;
            $statusCode = isset($data->statuscode) ? $data->statuscode : 400;
            $txn = CommonHelper::getRandomString('txn', false);
            $utr = $bank_reference = isset($data->refno) ? $data->refno : "";
    
            $this->updateOrderStatus($order, 'failed', $txn, $errorDesc, $statusCode, $utr);
    
        } elseif ($txnstatus == 'success' || $txnstatus == 'SUCCESS') {
            // Remove dd() since it's used for debugging
            // Set default values in case neither field exists
            $message = $bank_reference = "";
    
            if (!empty($data->opRefId)) {
                $message = $bank_reference = $data->opRefId;
            } elseif (!empty($data->refno)) {
                $message = $bank_reference = $data->refno;
            }
    
            $statusCode = 200;
            $status = "processed";
    
            $this->updateOrderProcessedStatus($order, $message, $statusCode, $bank_reference);
        }
    }
    

    
    /**
     * Handle failed status
     * 
     * @param Order $order The order object
     * @param object $data The response data
     * @param string $errorDesc The error description
     * @return void
     */
    public function handleFailedStatus($order, $data, $errorDesc)
    {
        $status = "failed";
        $errorDesc = isset($data->refno) ? $data->refno : $errorDesc;
        $statusCode = $data->statusCode;
        $txn = CommonHelper::getRandomString('txn', false);
        $utr = $bank_reference = isset($data->rrn) ? $data->rrn : " ";
        
        $this->updateOrderStatus($order, 'failed', $txn, $errorDesc, $statusCode, $utr);
    }
    
    /**
     * Handle error status
     * 
     * @param Order $order The order object
     * @param object $data The response data
     * @param string $errorDesc The error description
     * @return void
     */
    public function handleErrorStatus($order, $data, $errorDesc)
    {
        $status = "failed";
        $errorDesc = isset($data->message) ? $data->message : $errorDesc;
        $statusCode = $data->status;
        $txn = CommonHelper::getRandomString('txn', false);
        $utr = $bank_reference = isset($data->rrn) ? $data->rrn : " ";
        
        $this->updateOrderStatus($order, 'failed', $txn, $errorDesc, $statusCode, $utr);
    }
    
    /**
     * Update order status
     * 
     * @param Order $order The order object
     * @param string $status The new status
     * @param string $txn The transaction ID
     * @param string $errorDesc The error description
     * @param string $statusCode The status code
     * @param string $utr The UTR
     * @return void
     */
    public function updateOrderStatus($order, $status, $txn, $errorDesc, $statusCode, $utr)
    {
        $getServicePkId = DB::table('user_services')
                            ->select('id')
                            ->where('user_id', $order->user_id)
                            ->where('service_id', PAYOUT_SERVICE_ID)
                            ->first();
        
        DB::select("CALL OrderStatusUpdate('".$order->order_ref_id."', $order->user_id, $getServicePkId->id, '$status', '".$txn."', '".$errorDesc."', '".$statusCode."','".$utr."', @json)");
        $results = DB::select('select @json as json');
        $response = json_decode($results[0]->json, true);
        
        if ($response['status'] == '1' && $order->area == '11') {
            TransactionHelper::sendCallback($order->user_id, $order->order_ref_id, $status);
        }
    }
    
    /**
     * Update order processed status
     * 
     * @param Order $order The order object
     * @param string $message The message
     * @param string $statusCode The status code
     * @param string $bank_reference The bank reference
     * @return void
     */
    public function updateOrderProcessedStatus($order, $message, $statusCode, $bank_reference)
    {
        // dd('Hi');
        DB::select("CALL OrderStatusProcessedUpdate('".$order->order_ref_id."', $order->user_id, 'processed', '".$message."', '".$statusCode."', '".$bank_reference."', @json)");
        $results = DB::select('select @json as json');
        $response = json_decode($results[0]->json, true);
        
        if ($response['status'] == '1' && $order->area == '11') {
            TransactionHelper::sendCallback($order->user_id, $order->order_ref_id, 'processed');
        }
    }
    
    /**
     * Update bulk payout status
     * 
     * @param Order $order The order object
     * @param string $status The status
     * @param string $errorDesc The error description
     * @param string $bank_reference The bank reference
     * @return void
     */
    public function updateBulkPayout($order, $status, $errorDesc, $bank_reference)
    {
        if ($order->area == '00') {
            BulkPayoutDetail::payStatusUpdate($order->batch_id, $status, $order->order_ref_id, $errorDesc, $bank_reference);
            BulkPayout::updateStatusByBatch($order->batch_id, array('status' => 'processed'));
        }
    }
    
    /**
     * Set success response
     * 
     * @return mixed
     */
    public function setSuccessResponse($case)
    {
        $this->message = "Request raised Successfully to ". $case;
        $this->status = true;
        $this->modal = true;
        $this->alert = true;
        $this->redirect = true;
        return $this->populateresponse();
    }
    /**
     * Undocumented function
     *
     * @param [type] $orderRefId
     * @param [type] $orderId
     * @return void
     */
    public function updateUTR(Request $request)
    {
        if (Auth::user()->hasRole('super-admin')) {
            $validation = new Validations($request);
            $validator = $validation->orderUTR();
            $validator->after(function ($validator) use ($request) {
                $Order = Order::where(['user_id' => $request->userId, 'order_ref_id' => $request->orderRefId])->first();
                if (empty($Order)) {
                    $validator->errors()->add('message', 'Order is not valid');
                }
            });

            if ($validator->fails()) {
                $this->message = $validator->errors();
            } else {
                $Order = DB::table('orders')
                    ->where('order_ref_id', $request->orderRefId)->first();
                 DB::table('orders')
                    ->where('order_ref_id', $request->orderRefId)
                    ->update(['bank_reference'=>$request->utr]);
                $narration ='UTR changed '.$Order->bank_reference.' to '.$request->utr;
                CommonHelper::adminLog($request->orderRefId,'',\Auth::user()->id,$narration,$request->remarks);
                $this->message = "Order UTR updated Successfully";
                $this->status = true;
                $this->modal = true;
                $this->alert = true;
                $this->redirect = true;
                return $this->populateresponse();
            }
            return response()->json(
                $this->populate([
                    'message' => $this->message,
                    'status' => $this::FAILED_STATUS,
                    'data' => $this->message
                ])
            );
        } else {
            $this->message = array("message" => "You don't have access to perform this action.");
            $this->message_object = true;
            $this->status = $this::FAILED_STATUS;
            return $this->populateresponse();
        }
    }
    /**
     * Undocumented function
     *
     * @param [type] $orderRefId
     * @param [type] $orderId
     * @return void
     */
    public function orderReversed(Request $request)
    {
        if (Auth::user()->hasRole('super-admin')) {
            $validation = new Validations($request);
            $validator = $validation->orderReversed();
            $validator->after(function ($validator) use ($request) {
                $Order = Order::where(['user_id' => $request->userId, 'order_ref_id' => $request->orderRefId])->first();
                if (empty($Order)) {
                    $validator->errors()->add('message', 'Order is not valid');
                } else {
                    if ($Order->status != 'processed') {
                        $validator->errors()->add('message', 'Order is not valid for reversed');
                    }
                }
            });

            if ($validator->fails()) {
                $this->message = $validator->errors();
            } else {

                $Order = DB::table('orders')
                    ->where('order_ref_id', $request->orderRefId)
                    ->select('user_id', 'batch_id')
                    ->first();
                $errorDesc = $request->remarks;
                $statusCode = '';
                $utr = '';
                $txn = CommonHelper::getRandomString('txn', false);
                $getServicePkId = DB::table('user_services')->select('id')->where('user_id', $Order->user_id)->where('service_id', PAYOUT_SERVICE_ID)->first();
                DB::select("CALL OrderStatusUpdate('" . $request->orderRefId . "', $Order->user_id, $getServicePkId->id, 'reversed', '" . $txn . "', '" . $errorDesc . "', '" . $statusCode . "','" . $utr . "', @json)");
                $results = DB::select('select @json as json');
                $response = json_decode($results[0]->json, true);
                if ($response['status'] == '1') {
                    BulkPayoutDetail::payStatusUpdate($Order->batch_id, 'reversed', $request->orderRefId, 'Order Reversed', '');
                    BulkPayout::updateStatusByBatch($Order->batch_id, array());
                    TransactionHelper::sendCallback($Order->user_id, $request->orderRefId, 'reversed');
                    $this->message = "Order Reversed Successfully";
                } else {
                    $this->message = $response['message'];
                    $this->message_object = true;
                }

                $this->status = true;
                $this->modal = true;
                $this->alert = true;
                $this->redirect = true;
                return $this->populateresponse();
            }
            return response()->json(
                $this->populate([
                    'message' => $this->message,
                    'status' => $this::FAILED_STATUS,
                    'data' => $this->message
                ])
            );
        } else {
            $this->message = array("message" => "You don't have access to perform this action.");
            $this->message_object = true;
            $this->status = $this::FAILED_STATUS;
            return $this->populateresponse();
        }
    }
    
    
    
    
    public function payout(Request $request)
    {
    //     $userid = \Auth::id();
        
    //     $secretSaltKeys = DB::table('oauth_clients')->where('user_id',$userid)->where('service_id','srv_1626077095')->where('is_active','1')->first();
        
    //     if(!$secretSaltKeys){
    //         return response()->json(['status'=>false,'message'=>'keys not found']);
            
    //     }

        

    // $password = Crypt::decryptString($secretSaltKeys->client_secret);

    
    // dd($password);
        
        $username = "PAYS_f855f654cbcc0b727874069731713533";
        $password = "f0c396009d775d81bf5bbaecd6e8ced17874069731718313";
    
        $response = Http::withBasicAuth($username, $password)
    ->withHeaders([
        'Content-Type' => 'application/json',
    ])
     ->post(url('/v1/service/payout/orders'), [   
            "amount"      => $request->amount,
            "purpose"     => $request->purpose,
            "contactId"   => $request->contactid,
            "clientRefId" => $request->clientrefid,
            "mode"        => $request->mode,
        ]);
    
    
        return response()->json($response->json(), $response->status());
    }


    
    
    
}
