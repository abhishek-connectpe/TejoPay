<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Helpers\PayinSignatureHelper;
use Exception;

class SwitchPayinController extends Controller
{
    private $cgpeyurl;
    private $secretkey;
    private $apikey;
    private $ip;
    private $cgpeyCheckStatusUrl;
    private $larawareApiKeys;
    private $larawareApiSecret;
    private $larawareUrl;
    private $spiralPay_checkStatusUrl;
    private $risexpay_mid;
    private $risexpay_apikey;
    private $risexpay_checkStatusUrl;
    private $risexpay_payin_secretKey;

    public function __construct()
    {
        $this->cgpeyurl = "https://merchant.cgpey.com/api/v2/makepayment";
        $this->secretkey = "18ZjP2lNzPJJNsXnyck8Lb5kBTit07wmM2lrBVdsVnQXPA9S3oUkqxuxdccEdoK7C6ZPhoqH";
        $this->apikey = "189sWCodEfxLHpxxFKcwIcmwGbMBejPqkEjaF5O0df";
        $this->ip = "172.236.187.220";
        $this->cgpeyCheckStatusUrl = "https://merchant.cgpey.com/api/v2/payment-check-status";
        $this->larawareUrl = 'https://nxtbanking.ai/api/v1/collection/generate-dynamic-qr';
        $this->larawareApiKeys = 'client_ce1ea0378c5b4716d2c20958b49d898d244788f61a2e43e6';
        $this->larawareApiSecret = 'sk_b75a25fe5e3f335c41650ac464ffb0c2558dcb4aa0017a2469f99494a11ad4e1';
        $this->spiralPay_checkStatusUrl = 'https://api.rasokart.in/api/v1/payment/status';
        $this->risexpay_mid        = env('RiSEXPAY_MID') ?? "RPAYZ8147586917";
        $this->risexpay_apikey     = env('RISEXPAY_APIKEY') ?? "j8rw5i3ph27tb2g6";
        $this->risexpay_checkStatusUrl  = 'https://risexpay.in/api/v1/imb/check_status.php';
        $this->risexpay_payin_secretKey = env('RISEXPAY_PAYIN_SECRETKEY') ?? "9560df6ac790f07b96c8be9c0b194d20fb24cf118394db8aa8b34fbe07d3cdd5";
    }

    public function handlePayin(Request $request)
    {
        $request->validate([
            'amount' => 'required|numeric|min:1',
            'type'   => 'required|string',
        ]);

        $type = 'laraware';

        switch ($type) {
            case 'cgpey':
                try {
                    // API URL
                    $url = $this->cgpeyurl;

                    // Headers
                    $headers = [
                        'x-api-key'    => $this->apikey,
                        'x-secret-key' => $this->secretkey,
                        'ip-address'   => $this->ip,
                    ];

                    $client_id = "TXN" . time() . rand(1000, 9999);
                    $user = Auth::user();

                    // Request Body
                    $payload = [
                        "name"           => $user->name,
                        "mobile_number"  => $user->mobile,
                        "transaction_id" => $client_id,
                        "amount"         => $request->amount,
                    ];

                    // Send API Request
                    $response = Http::withHeaders($headers)->post($url, $payload);
                    $result = $response->json();

                    // Log API response
                    Log::info('CGPEY API Response:', $result);

                    // Prepare data for insertion
                    $insertData = [
                        'client_txn_id' => $client_id,
                        'amount'        => $request->amount,
                        'cust_name'     => $user->name,
                        'cust_mobile'   => $user->mobile,
                        'cust_email'    => $user->email,
                        'txn_id'        => $result['data']['txnId'] ?? null,
                        'status'        => $result['data']['status'],
                        'type'          => $type,
                        'user_id'       => $user->id,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];

                    try {
                        DB::table('kavach_payins')->insert($insertData);
                        Log::info('Inserted Payin Record:', $insertData);
                    } catch (\Exception $dbError) {
                        Log::error('DB Insert Error:', ['error' => $dbError->getMessage(), 'data' => $insertData]);
                    }

                    // Response check
                    if ($response->successful() && isset($result['status']) && $result['status'] === true) {
                        return response()->json([
                            'success' => true,
                            'message' => $result['message'] ?? 'Payment intent created successfully.',
                            'data'    => $result['data'] ?? [],
                        ]);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => $result['message'] ?? 'Payment request failed.',
                        'data'    => $result,
                    ], 400);
                } catch (\Exception $e) {
                    Log::error('CGPEY Payment Error:', ['error' => $e->getMessage()]);
                    return response()->json([
                        'success' => false,
                        'message' => $e->getMessage(),
                    ], 500);
                }
                break;

            case 'laraware':

                try {
                    // dd($type);
                    $rules = [
                        'amount' => 'required|numeric|min:1',
                    ];


                    // if ($userId == '554') {
                    //     $rules['pan'] = 'required|regex:/^[A-Z]{5}[0-9]{4}[A-Z]{1}$/i';
                    // }

                    $request->validate($rules);

                    $url = $this->larawareUrl;

                    $client_id = "TXN" . time() . rand(1000, 9999);
                    $user = Auth::user();
                    $payload = [
                        'customer_name' => $user->name,
                        'customer_mobile' => $user->mobile_number,
                        'reference_id' => $client_id,
                        'amount' => $request->amount,
                        'purpose' => 'Product Purchase',
                        'expiry_minutes' => 30,

                    ];

                    // dd($payload);
                    $method = 'POST';

                    $timestamp = time();
                    $rawBody = json_encode($payload, JSON_UNESCAPED_SLASHES);



                    $stringToSign = $method . '|' . '/api/v1/collection/generate-dynamic-qr' . '|' . $timestamp . '|' . $rawBody;

                    // dd($stringToSign);
                    $secretKey = $this->larawareApiSecret;

                    $signature = hash_hmac('sha256', $stringToSign, $secretKey);
                    // dd($signature);

                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                        'X-Client-ID'    => $this->larawareApiKeys,
                        'X-Signature' =>  $signature,
                        'X-Timestamp'   => $timestamp,
                        'X-Request-ID'   => $client_id,


                    ])->post($url, $payload);


                    $result = $response->json();
                    // dd($result);

                    $insertData = [
                        'client_txn_id' => $client_id,
                        'amount'        => $request->amount,
                        'cust_name'     => $user->name,
                        'cust_mobile'   => $user->mobile,
                        'cust_email'    => $user->email,
                        'txn_id'        => $result['data']['order_id'] ?? null,
                        'status'        => $result['data']['status'],
                        'type'          => $type,
                        'user_id'       => $user->id,
                        'created_at'    => now(),
                        'updated_at'    => now(),
                    ];

                    try {
                        DB::table('kavach_payins')->insert($insertData);
                        Log::info('Inserted Payin Record:', $insertData);
                    } catch (\Exception $dbError) {
                        Log::error('DB Insert Error:', ['error' => $dbError->getMessage(), 'data' => $insertData]);
                    }
                    // Log::info('Laraware Payin Response', [
                    //     'request' => $payload,
                    //     'response' => $result,
                    // ]);

                    $api = $result['data'];


                    $upiUrl = $api['upi_intent'];



                    if ($response->successful() && isset($result['success']) && $result['success'] === true) {
                        return response()->json([
                            'success' => true,
                            'message' => $result['message'] ?? 'Payment intent created successfully.',
                            'data'    => $api ?? [],
                        ]);
                    }

                    return response()->json([
                        'success' => false,
                        'message' => $result['message'] ?? 'Payment request failed.',
                        'data'    => $result['data'],
                    ], 400);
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
                    'success' => false,
                    'message' => 'Invalid payment type.',
                ], 400);
        }
    }

    public function switchCallback(Request $request, $type)
    {
        switch ($type) {
            case 'cgpey':
                Log::info('CGPEY callback received:', $request->all());

                try {
                    $data = $request->all();

                    if (empty($data)) {
                        return response()->json([
                            'message' => 'No data received in request',
                            'status'  => false,
                        ], 400);
                    }

                    if (empty($data['order_id'])) {
                        Log::error('CGPEY callback missing order_id');
                        return response()->json(['success' => false, 'message' => 'Missing order_id'], 400);
                    }


                    $updateData = [
                        'status' => $data['status'] ?? 'pending',
                        'utr'    => $data['utr'] ?? null,
                        'order_id' => $data['order_id'] ?? null,
                        'type'   => $type,
                    ];

                    $updated = DB::table('kavach_payins')
                        ->where('client_txn_id', $data['order_id'])
                        ->update($updateData);

                    if (!$updated) {

                        Log::warning("No record found for order_id: {$data['order_id']}");
                    }

                    DB::table('cgpey_callback')->insert([
                        'order_id' => $data['order_id'] ?? null,
                        'utr' => $data['utr'],
                        'customer_mobile' => $data['customer_mobile'],
                        'amount' => $data['amount'],
                        'message' => $data['message'],
                        'status' => $data['status'],
                        'date' => $data['date'],
                    ]);

                    $useridRow = DB::table('kavach_payins')
                        ->where('client_txn_id', $data['order_id'])
                        ->first(['user_id']);


                    if (!$useridRow) {
                        Log::error("No user found for order_id: {$data['order_id']}");
                        return response()->json(['success' => false, 'message' => 'User not found'], 404);
                    }


                    $user = DB::table('webhooks')->where('user_id', $useridRow->user_id)->first();
                    if (empty($user) || empty($user->payin_webhook_url)) {
                        Log::error("User or webhook URL not found for user_id: {$useridRow->user_id}");
                        return response()->json(['success' => false, 'message' => 'Webhook URL not found'], 404);
                    }

                    $callbackUrl = $user->payin_webhook_url;


                    $payload = [
                        'status'          => $data['status'] ?? 'pending',
                        'order_id'        => $data['order_id'] ?? '',
                        'utr'             => $data['utr'] ?? '',
                        'customer_mobile' => $data['customer_mobile'] ?? '',
                        'amount'          => $data['amount'] ?? '',
                        'date'            => $data['updated_at'] ?? now()->toDateTimeString(),
                    ];


                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                    ])->retry(2, 200)->post($callbackUrl, $payload);

                    if ($response->successful()) {
                        Log::info('Callback sent successfully', [
                            'order_id' => $data['order_id'],
                            'response' => $response->body()
                        ]);
                    } else {
                        Log::error('Callback failed', [
                            'order_id' => $data['order_id'],
                            'status' => $response->status(),
                            'body' => $response->body()
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'Callback processed and sent successfully',
                        'callback_url' => $callbackUrl,
                        'payload' => $payload,
                    ]);
                } catch (\Exception $e) {
                    Log::error('CGPEY callback error: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Server error: ' . $e->getMessage(),
                    ], 500);
                }

                break;

            case 'spiralpay':

                Log::info('Spiral Pay callback received:', $request->all());

                try {
                    $data = $request->all();

                    if (empty($data)) {
                        return response()->json([
                            'message' => 'No data received in request',
                            'status'  => false,
                        ], 400);
                    }

                    if (empty($data['txnId'])) {
                        Log::error('Spiral Pay callback missing txnId');
                        return response()->json(['success' => false, 'message' => 'Missing txnId'], 400);
                    }


                    $updateData = [
                        'status' => strtoupper($data['status'] ?? 'pending'),
                        'utr'    => $data['utr'] ?? null,
                        'order_id' => $data['txnId'] ?? null,
                        'type'   => $type,
                    ];

                    $updated = DB::table('kavach_payins')
                        ->where('client_txn_id', $data['txnId'])
                        ->update($updateData);

                    if (!$updated) {
                        Log::warning("No record found for txnId: {$data['txnId']}");
                    }

                    DB::table('cgpey_callback')->insert([
                        'order_id' => $data['txnId'] ?? null,
                        'utr' => $data['utr'],
                        'customer_mobile' => $data['customer_mobile'] ?? 'null',
                        'amount' => $data['amount'],
                        'message' => $data['message'],
                        'status' => $data['status'],
                        'date' => $data['txnCompleteDate'],
                    ]);

                    $useridRow = DB::table('kavach_payins')
                        ->where('client_txn_id', $data['txnId'])
                        ->first(['user_id']);


                    if (!$useridRow) {
                        Log::error("No user found for txnId: {$data['txnId']}");
                        return response()->json(['success' => false, 'message' => 'User not found'], 404);
                    }


                    $user = DB::table('webhooks')->where('user_id', $useridRow->user_id)->first();
                    if (empty($user) || empty($user->payin_webhook_url)) {
                        Log::error("User or webhook URL not found for user_id: {$useridRow->user_id}");
                        return response()->json(['success' => false, 'message' => 'Webhook URL not found'], 404);
                    }

                    $callbackUrl = $user->payin_webhook_url;


                    $payload = [
                        'status'          => $data['status'] ?? 'pending',
                        'order_id'        => $data['txnId'] ?? '',
                        'utr'             => $data['utr'] ?? '',
                        'customer_mobile' => $data['customer_mobile'] ?? '',
                        'amount'          => $data['amount'] ?? '',
                        'date'            => $data['updated_at'] ?? now()->toDateTimeString(),
                    ];

                    Log::info("Attempting to send webhook to: " . $callbackUrl);
                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                    ])
                        ->timeout(10)
                        ->connectTimeout(5)
                        ->retry(2, 200)
                        ->post($callbackUrl, $payload);



                    if ($response->successful()) {
                        Log::info('Callback sent successfully', [
                            'order_id' => $data['txnId'],
                            'payload'  => $payload,
                            'response' => $response->body()
                        ]);
                    } else {
                        Log::error('Callback failed', [
                            'order_id' => $data['txnId'],
                            'status' => $response->status(),
                            'body' => $response->body()
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'Callback processed and sent successfully',
                        'callback_url' => $callbackUrl,
                        'data' => $payload,
                    ]);
                } catch (\Exception $e) {
                    Log::error('Spiral Pay callback error: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Server error: ' . $e->getMessage(),
                    ], 500);
                }
                break;
            case 'risexpay':
                Log::info('Risexx Pe callback received:', $request->all());

                try {
                    $data = $request->all();

                    if (empty($data)) {
                        return response()->json([
                            'message' => 'Risex callback no data received in request',
                            'status'  => false,
                        ], 400);
                    }

                } catch (Exception $e) {
                    Log::error('Risex Pay callback error: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Server error: ' . $e->getMessage(),
                    ], 500);
                }


                break;
            case 'rabbitPe':

                Log::info('Rabbit Pe callback received:', $request->all());


                try {
                    $data = $request->all();

                    if (empty($data)) {
                        return response()->json([
                            'message' => 'No data received in request',
                            'status'  => false,
                        ], 400);
                    }

                    if (empty($data['order_id'])) {
                        Log::error('Rabbit Pe callback missing order_id');
                        return response()->json(['success' => false, 'message' => 'Missing order_id'], 400);
                    }
                    $status = 'PENDING';
                    if ($data['status'] == 'completed') {
                        $status = "SUCCESS";
                    }



                    $updateData = [
                        'status' => $status ?? 'pending',
                        'utr'    => $data['razorpay_order_id'] ?? null,
                        'order_id' => $data['merchant_order_id'] ?? null,
                        'type'   => $type,
                    ];



                    $updated = DB::table('kavach_payins')
                        ->where('client_txn_id', $data['order_id'])
                        ->update($updateData);



                    if ($updated) {
                        Log::info("Callback updated successfully for order_id: {$data['order_id']}");
                    } else {
                        Log::warning("No record found for order_id: {$data['order_id']}");
                    }

                    DB::table('cgpey_callback')->insert([
                        'order_id' => $data['order_id'] ?? null,
                        'utr' => $data['razorpay_payment_id'],
                        'customer_mobile' => $data['customer_phone'] ?? '',
                        'amount' => $data['amount'],

                        'status' => $status,
                        'date' => $data['timestamp'],
                    ]);
                    Log::info("RabbitPe Callback inserted in cgpey_callback table", ['order_id' => $data['order_id']]);


                    $useridRow = DB::table('kavach_payins')
                        ->where('client_txn_id', $data['merchant_order_id'])
                        ->first(['user_id']);

                    if (!$useridRow) {
                        Log::error("No user found for order_id: {$data['order_id']}");
                        return response()->json(['success' => false, 'message' => 'User not found'], 404);
                    }


                    $user = DB::table('webhooks')->where('user_id', $useridRow->user_id)->first();
                    if (empty($user) || empty($user->payin_webhook_url)) {
                        Log::error("User or webhook URL not found for user_id: {$useridRow->user_id}");
                        return response()->json(['success' => false, 'message' => 'Webhook URL not found'], 404);
                    }

                    $callbackUrl = $user->payin_webhook_url;


                    $payload = [
                        'status'          => $status ?? 'pending',
                        'order_id'        => $data['order_id'] ?? '',
                        'utr'             => $data['razorpay_payment_id'] ?? '',
                        'customer_mobile' => $data['customer_phone'] ?? '',
                        'amount'          => $data['amount'] ?? '',
                        'date'            => $data['payment_date'] ?? now()->toDateTimeString(),
                    ];


                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                    ])->post($callbackUrl, $payload);

                    if ($response->successful()) {
                        Log::info('Rabbit Callback sent successfully', [
                            'order_id' => $data['order_id'],
                            'response' => $response->body()
                        ]);
                    } else {
                        Log::error('Callback failed', [
                            'order_id' => $data['order_id'],
                            'status' => $response->status(),
                            'body' => $response->body()
                        ]);
                    }

                    return response()->json([
                        'success' => true,
                        'message' => 'RabbitPe Callback processed and sent successfully',
                        'callback_url' => $callbackUrl,
                        'payload' => $payload,
                    ]);
                } catch (\Exception $e) {
                    Log::error('RabbitPe CGPEY callback error: ' . $e->getMessage());
                    return response()->json([
                        'success' => false,
                        'message' => 'Server error: ' . $e->getMessage(),
                    ], 500);
                }


                break;





            default:
                return response()->json([
                    'success' => false,
                    'message' => 'Invalid callback type'
                ], 400);
        }
    }


    public function switchPayinCheckStatus($clientTxnId = null)
    {
        //   dd($clientTxnId);
        $type = DB::table('kavach_payins')->where('client_txn_id', $clientTxnId)->first();
        // dd($type->type);
        switch ($type->type) {
            case 'cgpey':
                try {

                    $url =  $this->cgpeyCheckStatusUrl;

                    $payload = [
                        'transaction_id' => $clientTxnId ?? NULL,
                    ];

                    $header = [
                        'ip-address' => $this->ip,
                        'x-secret-key' => $this->secretkey,
                        'x-api-key' => $this->apikey,
                    ];



                    $response = Http::withHeaders([
                        'Content-Type' => 'application/json',
                    ])->post($url, $payload);



                    $result = $response->json();

                    // dd($result);


                    if ($response->failed()) {
                        return response()->json([
                            'status' => 'error',
                            'message' => 'Failed to connect to CGPEY API',
                            'response' => $result
                        ], 500);
                    }



                    if (isset($result['status'])) {

                        DB::table('kavach_payins')
                            ->where('client_txn_id', $payload['transaction_id'])
                            ->update([
                                'status'     => $result['status'],
                                'utr'        => $result['utr'] ?? null,
                                'updated_at' => now(),
                            ]);
                    }


                    return response()->json($result, $response->status());
                } catch (\Exception $e) {
                    return response()->json([
                        'status' => 'error',
                        'message' => $e->getMessage(),
                    ], 500);
                }
                break;

            case 'spiralpay':
                try {

                    $token = \App\Helpers\SpiralPayHelper::getToken();

                    $url = $this->spiralPay_checkStatusUrl . '/' . $clientTxnId;

                    $response = Http::withToken($token)->get($url);
                    // dd($response);
                    if ($response->successful()) {

                        $data = $response->json();
                        // dd($data);
                        if (isset($data['data'])) {
                            $paymentData = $data['data'];
                            $status = $paymentData['status']; //'Success' or 'Failed'

                            DB::table('kavach_payins')
                                ->where('client_txn_id', $clientTxnId)
                                ->update([
                                    'status' => strtoupper($status),
                                    'utr'    => $paymentData['utr'] ?? null,
                                ]);

                            return response()->json([
                                'status'  => true,
                                'message' => 'Status Updated Successfully!',
                                'current_status' => $status
                            ]);
                        }
                    }

                    return response()->json([
                        'status'  => false,
                        'message' => 'Check Status Api Error: ' . ($response->body() ?? 'No response'),
                    ], 400);
                } catch (\Exception $e) {
                    return response()->json([
                        'status'  => 'error',
                        'message' => 'Internal Server Error: ' . $e->getMessage(),
                    ], 500);
                }

            case 'risexpay':
                try {

                    $url = $this->risexpay_checkStatusUrl;

                    $user = DB::table('kavach_payins')->where('client_txn_id', $clientTxnId)->first();

                    $payload = [
                        'mid'      => $this->risexpay_mid ?? null,
                        'apikey'   => $this->risexpay_apikey,
                        'order_id' => $clientTxnId ?? null,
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


                    $response = Http::withHeaders($headers)->post($url, $payload);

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
                    'status' => 'error',
                    'message' => 'Invalid or unsupported type.',
                ], 400);
        }
    }



    public function addwalletAmount($user_id)
    {
        try {
            if (empty($user_id)) {
                return response()->json([
                    'status' => false,
                    'message' => 'User ID is required',
                ], 400);
            }

            $user = DB::table('users')->where('id', $user_id)->first();

            if (!$user) {
                return response()->json([
                    'status' => false,
                    'message' => 'User not found',
                ], 404);
            }


            $amounts = DB::table('kavach_payins')
                ->selectRaw("
            SUM(CASE WHEN is_auto_settlement = 0 THEN net_amount ELSE 0 END) AS totalAmount,
            SUM(CASE WHEN is_auto_settlement = 0 AND created_at >= NOW() - INTERVAL 4 HOUR THEN net_amount ELSE 0 END) AS coolingAmount,
            SUM(CASE WHEN is_auto_settlement = 1 THEN amount ELSE 0 END) AS previousSettledAmount
        ")
                ->where('user_id', $user_id)
                ->where('status', 'SUCCESS')
                ->first();

            $totalAmount = $amounts->totalAmount ?? 0;
            $previousSettledAmount = $amounts->previousSettledAmount ?? 0;
            $coolingAmount = $amounts->coolingAmount ?? 0;



            DB::table('users')->where('id', $user_id)->update(['paying_wallet_amount' => $totalAmount]);

            return response()->json([
                'status' => true,
                'message' => 'Wallet amount calculated successfully',
                'user_id' => $user_id,
                'total_wallet_amount' => $totalAmount,
                'settle_wallet_amount' => $user->transaction_amount,
                'previous_settle_wallet_amount' => $previousSettledAmount,
                'cooling_amount' =>  $coolingAmount,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }
}
