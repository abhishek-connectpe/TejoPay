<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use App\Helpers\CommonHelper;
use App\Helpers\SpiralPayHelper;
use Illuminate\Support\Facades\Http;
use App\Helpers\FeeTaxDedectionHelper;
use Illuminate\Http\Client\ConnectionException;
use App\Helpers\PayinSignatureHelper;
use Exception;

class PayinForwordingController extends Controller
{

    private $cgpeyPayinUrl;
    private $secretkey;
    private $apikey;
    private $ip;
    private $cgpeyCheckStatusUrl;
    private $rabbitUrl;
    private $rabbitApiKey;
    private $rabbitApiSecret;
    private $gamingPayApiUrl;
    private $gamingApiKeys;
    private $gamingApiSecret;
    private $larawareApiKeys;
    private $larawareApiSecret;
    private $larawareUrl;
    private $spiralpayUrl;
    private $risexpay_mid;
    private $risexpay_apikey;
    private $risexpay_url;
    private $risexpay_callback_url;
    private $risexpay_payin_secretKey;
    private $risexpay_checkStatusUrl;


    public function __construct()
    {
        $this->cgpeyPayinUrl = env('CGPEY_PAYIN_URL') ?? "https://merchant.cgpey.com/api/v2/makepayment";
        $this->secretkey = "48s9nNuEbrdv1kfj6Z7RvxXwIVJBiXyqfqnfz6Gia59EH2FFGMShVfJnqUBV3m3JUPiULRnu";
        $this->apikey = "48UjQhxJtGUDb6Ez3pBHbmpd1RBrAxrcbtc0ygKqHs";
        $this->ip =  env('CGPEY_WHITELISTED_IP');
        $this->cgpeyCheckStatusUrl = "https://merchant.cgpey.com/api/v2/payment-check-status";
        $this->rabbitApiKey = 'pk_73c6582366b28c2dc9843123f0df3fb73b8b5d1c3d0e47f8';
        $this->rabbitApiSecret = 'sk_96d58091f8d0c40f7de23bacbb9fb43f64cd15213d731de7';
        $this->rabbitUrl = 'https://rabbitpay.in.net/';
        $this->gammingApiSaltKey = '6vJsh9xnCY6pUoYgKcccgBEhTiixUE';
        $this->gammingtApiSecret = 'CZ4lWVofK4qA94jwrU5Q';
        $this->gamingPayApiUrl = 'https://api.gammingpay.com/api/v2/upi/UpiPay';
        $this->larawareUrl = 'https://nxtbanking.ai/api/v1/collection/generate-dynamic-qr';
        $this->larawareApiKeys = 'client_ce1ea0378c5b4716d2c20958b49d898d244788f61a2e43e6';
        $this->larawareApiSecret = 'sk_b75a25fe5e3f335c41650ac464ffb0c2558dcb4aa0017a2469f99494a11ad4e1';
        $this->spiralpayUrl = env('SPIRALPAY_URL') ?? "https://api.rasokart.in/api/v1/payment/create";
        $this->risexpay_mid        = env('RiSEXPAY_MID') ?? "RPAYZ8147586917";
        $this->risexpay_apikey     = env('RISEXPAY_APIKEY') ?? "j8rw5i3ph27tb2g6";
        $this->risexpay_url        = 'https://risexpay.in/api/v1/imb/create_order.php';
        $this->risexpay_callback_url = 'https://risexpay.in/api/v1/imb/register_webhook.php';
        $this->risexpay_payin_secretKey = env('RISEXPAY_PAYIN_SECRETKEY') ?? "9560df6ac790f07b96c8be9c0b194d20fb24cf118394db8aa8b34fbe07d3cdd5";
        $this->risexpay_checkStatusUrl  = 'https://risexpay.in/api/v1/imb/check_status.php';
    }

    public function PayinApi(Request $request)
    {
        // dd($request->all());
        $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
        if (!$userId) {
            return response()->json([
                'message' => 'Invalid Credentials'
            ]);
        }
        $data = DB::table('users')->where('id', $userId)->first();
        $findtype = DB::table('global_config')->select('attribute_1')->where('slug', 'default_payin_route')->first();
        // $type = $data->payin_switch ?$data->payin_switch:'rabbitpe';
        $type = $findtype->attribute_1;
        // dd($type);

        $status = CommonHelper::isServiceEnabled($userId, 'srv_162607709190', 'isserviceEnabled');
        // dd($status);
        // if(!$status){
        //     return response()->json([
        //         'status'=> false,
        //         'message'=> 'Downtime started now'
        //     ]);
        // }

        // return response()->json([
        //     'status'=> false,
        //     'message'=> 'Downtime started now'
        // ]);
        // if($userId == '554'){
        //     $type = 'laraware';
        // } 

        // return response()->json([
        //     'status' => false,
        //     'message' => 'Service is under maintenance',
        // ]);

        $isActive = CommonHelper::isuserActiveServiceAccount($userId);
        // dd($isActive);
        if (!$isActive) {
            return response()->json([
                'status' => false,
                'message' => 'Your are inactive user, Please contact to the administrator',

            ]);
        }

        $isActiveServices = CommonHelper::isServiceEnabled($userId, 'srv_162607709190', 'isserviceEnabled');
        //  dd($isActiveServices);
        if (!$isActiveServices) {
            return response()->json([
                'status' => false,
                'message' => 'Service is down Please Contact to the admin',

            ]);
        }
        switch ($type) {
            case 'cgpey':
                try {
                    $rules = [
                        "name" => ["required", "max:100", "regex:/^[A-Za-zÀ-ÿ]{2,30}(\s+[A-Za-zÀ-ÿ]{2,30})+$/"],
                        'mobile_number' => 'required|digits:10',
                        'amount' => 'required|numeric|min:10',
                        'transaction_id' => 'required|string|max:100|unique:kavach_payins,client_txn_id',
                    ];
                    $messages = ['name.regex' => 'Please Enter a valid full name (Only Indian names, Indian characters, spaces, and dots allowed).'];
                    // if ($userId == '554') {
                    //     $rules['pan'] = 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i';
                    // }

                    $request->validate($rules, $messages);

                    $url = $this->cgpeyPayinUrl;


                    $payload = [
                        'name' => $request->name,
                        'mobile_number' => $request->mobile_number,
                        'transaction_id' => $request->transaction_id,
                        'amount' => $request->amount,
                    ];
                    // dd($payload);
                    $response = Http::withHeaders([
                        'x-api-key'    => $this->apikey,
                        'x-secret-key' => $this->secretkey,
                        'ip-address'   => $this->ip,
                        'Content-Type' => 'application/json',
                    ])
                        ->timeout(40)
                        ->connectTimeout(30)
                        ->retry(
                            3,
                            2000,
                            function ($exception, $request) {

                                return $exception instanceof ConnectionException;
                            }
                        )
                        ->post($url, $payload);



                    $result = $response->json();
                    // dd($result);
                    $alldata = FeeTaxDedectionHelper::FeeTaxDeduction($userId, $request->amount);

                    if ($response->successful()) {

                        $upiUrl = $result['data']['intentData'];

                        $orderID = $this->generateOrderId();

                        parse_str(parse_url($upiUrl, PHP_URL_QUERY), $params);

                        $pa = $params['pa'] ?? null;
                        \DB::table('kavach_payins')->insert([
                            'cust_name' => $request->name,
                            'cust_mobile' => $request->mobile_number,
                            'client_txn_id' =>  $request->transaction_id,
                            'amount' => $request->amount,
                            'fee' => $alldata['fee'],
                            'tax' => $alldata['tax'],
                            'net_amount' => $alldata['netAmount'],

                            'cust_email' => $data->email,
                            'user_id' => $data->id,
                            'txn_id' => $result['data']['txnId'],
                            'txn_order_id' => $orderID,
                            'status' => $result['data']['status'],
                            'type'  => $type,
                            'root' => $pa,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        return response()->json([
                            'status' => true,
                            'message' => 'Payment initiated successfully',
                            'data' => [
                                'amount' => $result['data']['amount'],
                                'message' => $result['data']['statusDesc'],
                                'orderid' => $result['data']['clientRefId'],
                                'payment_link' => $result['data']['intentData'],
                                'txnid' => $orderID
                            ]
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'API ERROR',
                            'status' => false,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('CGPEY Payin Error', ['error' => $e->getMessage()]);
                    return response()->json([
                        'status' => false,
                        'message' => $e->getMessage(),
                    ], 500);
                }

                break;

            case 'spiralpay':

                try {
                    $request->validate([
                        'name' => 'required|string|max:100',
                        'mobile_number' => 'required|digits:10',
                        'amount' => 'required|numeric|min:100',
                        'transaction_id' => 'required|string|max:100|unique:kavach_payins,client_txn_id',
                    ]);

                    $token = \App\Helpers\SpiralPayHelper::getToken();
                    // dd($token);
                    $headers = [
                        'Authorization' => 'Bearer ' . $token,
                        'Content-Type' => 'application/json',
                    ];

                    $payload = [
                        "txnId"   => $request->transaction_id,
                        "amount"  => $request->amount,
                        "name"    => $request->name,
                        "email"   => $data->email,
                        "mobileNumber" => $request->mobile_number,
                    ];

                    $response = Http::withHeaders($headers)->post($this->spiralpayUrl, $payload);

                    $result = $response->json();
                    \Log::info('SpiralPay API Response:', $response->json());

                    $alldata = FeeTaxDedectionHelper::FeeTaxDeduction($userId, $request->amount);
                    // dd($result);

                    if ($response->successful()) {

                        $upiUrl = $result['qr_intent'];

                        $orderID = $this->generateOrderId();

                        parse_str(parse_url($upiUrl, PHP_URL_QUERY), $params);
                        $pa = $params['pa'] ?? null;

                        \DB::table('kavach_payins')->insert([
                            'cust_name' => $request->name,
                            'cust_mobile' => $request->mobile_number,
                            'client_txn_id' =>  $request->transaction_id,
                            'amount' => $request->amount,
                            'fee' => $alldata['fee'],
                            'tax' => $alldata['tax'],
                            'net_amount' => $alldata['netAmount'],
                            'cust_email' => $data->email,
                            'user_id' => $data->id,
                            'txn_id' => $result['transaction_id'],
                            'txn_order_id' => $orderID,
                            'status' => 'INITIATED',
                            'type'  => $type,
                            'root' => $pa,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        return response()->json([
                            'status' => true,
                            'message' => 'Payment initiated successfully',
                            'data' => [
                                'status' => 'INITIATED',
                                'amount' => $request->amount,
                                'message' => $result['message'],
                                'orderid' => $orderID,
                                'payment_link' => $result['qr_intent'],
                                'txnid' => $result['transaction_id']
                            ]
                        ]);
                    } else {
                        return response()->json([
                            'status' => false,
                            'message' => $result,
                        ]);
                    }

                    return response()->json([
                        'success' => false,
                        'data'    => $response->json(),
                    ]);
                } catch (\Exception $e) {
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                    ], 500);
                }

                break;

            case 'risexpay':
                try {
                    $request->validate([
                        'name'           => 'required|string|max:100',
                        'mobile_number'  => 'required|digits:10',
                        'amount'         => 'required|numeric|min:10',
                        'transaction_id' => 'required|string|max:100|unique:kavach_payins,client_txn_id',
                    ]);

                    $payload = [
                        "mid"             => $this->risexpay_mid,
                        "apikey"          => $this->risexpay_apikey,
                        "amount"          => $request->amount,
                        "customer_mobile" => $request->mobile_number,
                        "redirect_url"    => 'https://app.tejopay.com/',
                        "remark1"         => $request->name,
                        "remark2"         => $request->transaction_id,
                    ];

                    $signData = PayinSignatureHelper::generateRisexPaySignature(
                        $payload,
                        $this->risexpay_payin_secretKey
                    );

                    // dd($signData);

                    $headers = [
                        'Content-Type' => 'application/json',
                        'X-Timestamp' => $signData['timestamp'],
                        'X-Signature' => $signData['signature'],
                    ];

                    $response = Http::withHeaders($headers)->post($this->risexpay_url, $payload);

                    $result = $response->json();
                    Log::info('RisexPay API Response:', $response->json());

                    $alldata = FeeTaxDedectionHelper::FeeTaxDeduction($userId, $request->amount);

                    if ($response->successful()) {

                        $upiUrl = $result['data']['payment_url'];

                        $orderID = $this->generateOrderId();

                        parse_str(parse_url($upiUrl, PHP_URL_QUERY), $params);
                        $pa = $params['pa'] ?? null;

                        DB::table('kavach_payins')->insert([
                            'cust_name'     => $request->name,
                            'cust_mobile'   => $request->mobile_number,
                            'client_txn_id' => $result['data']['order_id'],
                            'amount'        => $request->amount,
                            'fee'           => $alldata['fee'],
                            'tax'           => $alldata['tax'],
                            'net_amount'    => $alldata['netAmount'],
                            'cust_email'    => $data->email,
                            'user_id'       => $data->id,
                            'txn_id'        => $request->transaction_id,
                            'txn_order_id'  => $orderID,
                            'status'        => 'INITIATED',
                            'type'          => $type,
                            'root'          => $pa,
                            'created_at'    => now(),
                            'updated_at'    => now(),
                        ]);

                        return response()->json([
                            'status'  => true,
                            'message' => 'Payment initiated successfully',
                            'data'    => [
                                'status'       => 'INITIATED',
                                'amount'       => $request->amount,
                                'orderid'      => $orderID,
                                'payment_link' => $result['data']['payment_url'],
                                'txnid'        => $result['data']['order_id'],
                                'client_txn_id' => $request->transaction_id,
                            ],
                        ]);
                    } else {
                        return response()->json([
                            'status'  => false,
                            'message' => $result,
                        ]);
                    }
                } catch (Exception $e) {
                    return response()->json([
                        'status'  => false,
                        'message' => $e->getMessage(),
                    ], 400);
                }
                break;

            case 'rabbitpe':

                try {


                    $request->validate([
                        'name' => 'required|string|max:100',
                        'mobile_number' => 'required|digits:10',
                        'amount' => 'required|numeric|min:1',
                        'transaction_id' => 'required|string|max:100|unique:kavach_payins,client_txn_id',
                    ]);


                    $url = $this->rabbitUrl . 'api/payment.php';


                    $payload = [
                        'action' => 'create_order',
                        'customer_name' => $request->name,
                        'customer_phone' => $request->mobile_number,
                        'order_id' => $request->transaction_id,
                        'amount' => $request->amount,
                    ];

                    $string_to_sign = $this->rabbitApiKey . '|' . json_encode($payload) . '|' . time();
                    $signature = hash_hmac('sha256', $string_to_sign, $this->rabbitApiSecret);

                    $response = Http::withHeaders([
                        'X-API-Token'    => $this->rabbitApiKey,
                        'X-Signature' =>  $signature,
                        'Content-Type' => 'application/json',
                    ])->post($url, $payload);


                    $result = $response->json();

                    Log::info('Rabbit Payin Response', [
                        'request' => $payload,
                        'response' => $result,
                    ]);


                    if ($response->failed() || !isset($result['success']) || $result['success'] != true) {
                        return response()->json([
                            'status' => false,
                            'message' => $result['message'] ?? 'Rabbit API Error',
                            'data' => $result
                        ], 400);
                    }


                    \DB::beginTransaction();


                    DB::table('kavach_payins')->insert([
                        'cust_name' => $request->name,
                        'cust_mobile' => $request->mobile_number,
                        'client_txn_id' =>  $request->transaction_id,
                        'amount' => $request->amount,
                        'cust_email' => $data->email,
                        'user_id' => $data->id,
                        'txn_id' => $result['transaction_id'],
                        'status' => 'INITIATED',
                        'type'  => $type,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);

                    \DB::commit();


                    return response()->json([
                        'status' => true,
                        'message' => $result['message'] ?? 'Payment initiated successfully',
                        'data' => [
                            'amount' => $result['amount'],
                            'status' => 'INITIATED',
                            'orderid' => $result['transaction_id'],
                            'payment_link' => $result['checkout_url'],
                            'txnid' => $result['razorpay_order_id'],
                        ]
                    ]);
                } catch (\Exception $e) {
                    \DB::rollBack();
                    Log::error('Rabbit Payin Error', ['error' => $e->getMessage()]);
                    return response()->json([
                        'status' => false,
                        'message' => $e->getMessage(),
                    ], 500);
                }
                break;


            case 'gammingpe':

                try {


                    $request->validate([
                        'name' => 'required|string|max:100',
                        'mobile_number' => 'required|digits:10',
                        'amount' => 'required|numeric|min:1',
                        'transaction_id' => 'required|string|max:100|unique:kavach_payins,client_txn_id',
                    ]);
                    // dd($request->transaction_id);

                    $url = $this->gamingPayApiUrl;


                    $payload = [
                        'externalTransactionId' => $request->transaction_id,
                        'Amount' => $request->amount,
                        'returnUrl' => 'https://www.google.com/',

                    ];

                    // dd($payload);

                    $response = Http::withHeaders([

                        'Content-Type' => 'application/json',
                        'secretkey' => $this->gammingtApiSecret,
                        'saltkey' => $this->gammingApiSaltKey,
                    ])->post($url, $payload);


                    $result = $response->json();
                    // dd($result);
                    Log::info('Gamming Payin Response', [
                        'request' => $payload,
                        'response' => $result,
                    ]);


                    $success = (
                        isset($result['responseCode']) &&
                        $result['responseCode'] === 'SUCCESS' &&
                        isset($result['responseStatus']) &&
                        strtolower($result['responseStatus']) === 'success'
                    );

                    $failed = (
                        isset($result['statuscode']) &&
                        strtoupper($result['statuscode']) === 'FAILED'
                    );

                    if ($response->failed() || !$success || $failed) {
                        return response()->json([
                            'status' => false,
                            'message' => $result['message'] ?? 'Gamming Pay API Error',
                            'data' => $result
                        ], 400);
                    }

                    try {

                        DB::beginTransaction();


                        DB::table('kavach_payins')->insert([
                            'cust_name' => $request->name,
                            'cust_mobile' => $request->mobile_number,
                            'client_txn_id' => $request->transaction_id,
                            'amount' => $request->amount,
                            'cust_email' => $data->email,
                            'user_id' => $data->id,
                            'txn_id' => $result['data']['apiTxnId'],
                            'status' => 'INITIATED',
                            'type' => $type,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        DB::commit();

                        return response()->json([
                            'status' => true,
                            'message' => $result['message'] ?? 'Payment initiated successfully',
                            'data' => [
                                'amount' => $request->amount,
                                'status' => 'INITIATED',
                                'orderid' => $result['data']['extTransactionId'],
                                'payment_link' => $result['data']['qrString'],
                                'txnid' => $result['data']['apiTxnId'],
                                'api_url' => $result['data']['url']
                            ]
                        ]);
                    } catch (\Exception $e) {
                        DB::rollBack();
                        Log::error('gamming pe Payin Error', ['error' => $e->getMessage()]);

                        return response()->json([
                            'status' => false,
                            'message' => $e->getMessage(),
                        ], 500);
                    }
                } catch (\Exception $e) {

                    return response()->json([
                        'status' => false,
                        'message' => $e->getMessage(),
                    ], 500);
                }

                break;



            case 'laraware':
                try {
                    $rules = [
                        'name' => 'required|string|max:100',
                        'mobile_number' => 'required|digits:10',
                        'amount' => 'required|numeric|min:100',
                        'transaction_id' => 'required|string'
                    ];

                    // if ($userId == '554') {
                    //     $rules['pan'] = 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i';
                    // }

                    $request->validate($rules);



                    $order = DB::table('kavach_payins')
                        ->select('client_txn_id')
                        ->where('client_txn_id', $request->transaction_id)
                        ->lockForUpdate()
                        ->first();

                    if (!empty($order)) {


                        return response()->json([
                            'status' => false,
                            'message' => 'Payment already initiated using this transaction_id' . '  ' . $request->transaction_id,

                        ]);
                    }


                    $url = $this->larawareUrl;


                    $payload = [
                        'customer_name' => $request->name,
                        'customer_mobile' => $request->mobile_number,
                        'reference_id' => $request->transaction_id,
                        'amount' => $request->amount,
                        'purpose' => 'Product Purchase',
                        'expiry_minutes' => 30,

                    ];
                    $method = 'POST';

                    $timestamp = time();
                    $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES);



                    $stringToSign = $method . '|' . '/api/v1/collection/generate-dynamic-qr' . '|' . $timestamp . '|' . $rawBody;
                    $secretKey = $this->larawareApiSecret;

                    $signature = hash_hmac('sha256', $stringToSign, $secretKey);
                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Client-ID'    => $this->larawareApiKeys,
                        'X-Signature' =>  $signature,
                        'X-Timestamp'   => $timestamp,
                        'X-Request-ID'   => $request->transaction_id,


                    ])->timeout(30)
                        ->connectTimeout(10)
                        ->post($url, $payload);


                    $result = $response->json();

                    $alldata = FeeTaxDedectionHelper::FeeTaxDeduction($userId, $request->amount);
                    // dd($alldata);
                    if ($response->successful()) {
                        $api = $result['data'];


                        $upiUrl = $api['upi_intent'];

                        $orderID = $this->generateOrderId();



                        \DB::table('kavach_payins')->insert([
                            'cust_name' => $request->name,
                            'cust_mobile' => $request->mobile_number,
                            'client_txn_id' =>  $request->transaction_id,
                            'amount' => $request->amount,
                            'fee' => $alldata['fee'],
                            'tax' => $alldata['tax'],
                            'net_amount' => $alldata['netAmount'],
                            'cust_email' => $data->email,
                            'user_id' => $data->id,
                            'txn_id' => $api['order_id'],
                            'status' => $api['status'],
                            'type'  => $type,
                            'txn_order_id'  => $orderID,

                            'created_at' => now(),
                            'updated_at' => now(),
                        ]);

                        return response()->json([
                            'status' => true,
                            'message' => 'Payment initiated successfully',
                            'data' => [
                                'amount' => $api['gross_amount'],
                                'message' => 'qr genrated successfully',
                                'orderid' => $orderID,
                                'payment_link' => $upiUrl,
                                'txnid' => $api['reference_id']
                            ]
                        ]);
                    } else {
                        return response()->json([
                            'message' => 'API ERROR',
                            'status' => false,
                        ]);
                    }
                } catch (\Exception $e) {
                    Log::error('laraware Payin Error', ['error' => $e->getMessage()]);
                    return response()->json([
                        'status' => false,
                        'message' => $e->getMessage(),
                    ], 500);
                }

                break;


            default:
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid payin type.',
                ], 400);
        }
    }


    private function HttpRequest($header, $url, $payload)
    {
        try {
            $data = Http::withHeaders($header)->timeout(25)
                ->connectTimeout(10)
                ->post($url, $payload);


            return $data;
        } catch (Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ]);
        }
    }
    function generateOrderId()
    {
        $pool = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';

        do {
            $orderId = substr(str_shuffle(str_repeat($pool, 5)), 0, 15);
        } while (
            DB::table('kavach_payins')
            ->where('txn_order_id', $orderId)
            ->exists()
        );

        return $orderId;
    }

    public function sendCallbackUrlToRisexPay(Request $request)
    {

        try {

            $payload = [
                "apikey" => $request->apikey,
                "mid"    => $request->mid,
                "url"   => $request->url
            ];

            $signData = PayinSignatureHelper::generateRisexPaySignature(
                $payload,
                $this->risexpay_payin_secretKey
            );

            $headers = [
                'Content-Type' => 'application/json',
                'X-Timestamp' => $signData['timestamp'],
                'X-Signature' => $signData['signature'],
            ];

            $response = Http::withHeaders($headers)->post($this->risexpay_callback_url, $payload);

            $result = $response->json();

            if ($response->successful()) {
                return $response->json();
            } else {
                return $response->body();
            }
        } catch (Exception $e) {
            return response()->json([
                'status'  => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }



    public function CheckStatusApi(Request $request, $clientTxnId)
    {
        try {
            // $userId = CommonHelper::getUserIdUsingKeyAndSecret($request->header());
            // $user = DB::table('users')->where('id', $userId)->first();

            $data = DB::table('kavach_payins')->where('client_txn_id', $clientTxnId)->first();

            if (!$data) {
                return response()->json([
                    'success' => false,
                    'message' => 'User not found'
                ], 404);
            }

            $type = $data->payin_switch;


            switch ($type) {
                case 'cgpey':

                    if (!$data) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Transaction not found'
                        ], 404);
                    }


                    $payload = [
                        'status'           => $data->status ?? 'pending',
                        'order_id'         => $data->order_id ?? '',
                        'message'          => $data->status === 'SUCCESS' ? 'Transaction Successful' : 'Transaction Failed',
                        'utr'              => $data->utr ?? '',
                        'customer_mobile'  => $data->cust_mobile ?? '',
                        'amount'           => $data->amount ?? '',
                        'date'             => $data->updated_at ?? now(),
                    ];


                    if (empty($user->payin_webhook_url)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Webhook URL not set for this user'
                        ], 400);
                    }

                    $response = Http::post($user->payin_webhook_url, $payload);

                    Log::info('Callback sent successfully', [
                        'to'       => $user->payin_webhook_url,
                        'payload'  => $payload,
                        'response' => $response->body(),
                    ]);

                    return response()->json([
                        'status'           => $data->status ?? 'pending',
                        'order_id'         => $data->order_id ?? '',
                        'message'          => $data->status === 'SUCCESS' ? 'Transaction Successful' : 'Transaction Failed',
                        'utr'              => $data->utr ?? '',
                        'customer_mobile'  => $data->cust_mobile ?? '',
                        'amount'           => $data->amount ?? 0,
                        'date'             => $data->updated_at ?? now(),
                    ]);
                    break;

                case 'risexpay':
                    try {

                        $url = $this->risexpay_checkStatusUrl;

                        $user = DB::table('kavach_payins')->where('client_txn_id', $clientTxnId)->first();

                        $payload = [
                            'mid'      => $this->risexpay_mid ?? null,
                            'apikey'   => $this->risexpay_apikey,
                            'order_id' => $clientTxnId ?? null,
                        ];

                        $response = Http::withHeaders([
                            'Content-Type' => 'application/json',
                        ])->post($url, $payload);

                        $result = $response->json();

                        Log::info('Risex Pay Check Status Response:', ['response' => $result]);

                        // dd($result);

                        if ($response->failed()) {
                            return response()->json([
                                'status'   => 'error',
                                'message'  => 'Failed to connect to Risexpay API',
                                'response' => $result,
                            ], 500);
                        }

                        if (isset($result['status'])) {

                            DB::table('kavach_payins')
                                ->where('client_txn_id', $payload['order_id'])
                                ->update([
                                    'status'     => 'SUCCESS' ?? $result['status'],
                                    'utr'        => $result['data']['utr'] ?? null,
                                    'updated_at' => now(),
                                ]);
                        }

                        // return response()->json($result, $response->status());

                        return response()->json([
                            'status'  => true,
                            'message' => 'Status fetched successfully',
                            'data'    => [
                                'status'    => 'success' ?? '',
                                'utr'       => $result['data']['utr'] ?? '',
                                'order_id'  => $result['data']['order_id'] ?? '',
                                'amount'    => $user->amount,
                                'mobile'    => $user->cust_mobile ?? '',
                                'updated_at' => now(),
                            ],
                        ]);
                    } catch (Exception $e) {
                        return response()->json([
                            'status'  => 'error',
                            'message' => 'Internal Server Error: ' . $e->getMessage(),
                        ], 500);
                    }
                    break;

                default:
                    return response()->json([
                        'success' => false,
                        'message' => 'Invalid callback type',
                    ], 400);
            }
        } catch (\Illuminate\Validation\ValidationException $ex) {
            return response()->json([
                'success' => false,
                'message' => 'Validation failed',
                'errors'  => $ex->errors(),
            ], 422);
        } catch (\Exception $e) {
            Log::error('Callback error', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Internal server error',
                'error'   => $e->getMessage(),
            ], 500);
        }
    }
}
