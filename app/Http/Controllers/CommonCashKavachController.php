<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use App\Models\KavachPayin;



class CommonCashKavachController extends Controller
{
    protected $base;
    protected $key;
    protected $secret;
    protected $barcodeBase;
    protected $cashkavach_base;
    
    public function __construct()
    {
        $this->base = "https://rafifintech.in/";
        $this->key  = "7cr0VzsrRvDxdsTvcyEnYLCejdA9Fh8gtUsqhY2xp4jH0ObIHymkYQ==";
        $this->cashkavach_base = "https://api.cashkavach.com";
        $this->secret = config('services.cashkavach.secret', env('CASH_KAVACH_SECRET'));
        $this->barcodeBase = "https://quickchart.io/barcode";
        // $this->barcodeBase = env('QUICKCHART_BARCODE_BASE', 'https://quickchart.io/barcode');
    }

  
    

    /**
     * Fetch balance from Cash Kavach account 
     */
    public function fetchBalance(Request $req)
   {
    $resp = Http::withHeaders([
        'AuthorizedKey' => $this->key, // key given by CashKavach Admin
        'Content-Type'  => 'application/json',
    ])->post("{$this->cashkavach_base}/api/CheckBalance", [
        'balanceType' => 'MAIN',
    ]);

    if ($resp->failed()) {
        return response()->json([
            'ok'     => false,
            'detail' => $resp->body(),
        ], 500);
    }

    return response()->json([
        'ok'      => true,
        'balance' => $resp->json(),
    ]);
}


    /**
     * Check  status by clientTxnId
     */
 public function KavachCheckStatus($clientTxnId = null)
{
    try {
       
        if (empty($clientTxnId)) {
            return response()->json([
                'status' => false,
                'message' => 'client_txn_id is required',
            ], 400);
        }

        $response = Http::withHeaders([
            'AuthorizedKey' => $this->key,
        ])->post("{$this->cashkavach_base}/api/PaymentStatus", [
            'client_txn_id' => $clientTxnId,
        ]);

        if ($response->failed()) {
            return response()->json([
                'status' => false,
                'error' => $response->body(),
            ], $response->status());
        }

        // Decode API response
        $responseData = $response->json();
        // dd($responseData);
        $dataContent  = $responseData['dataContent'] ?? null;
        // dd($dataContent);
        $dataContentArray = $dataContent ? json_decode($dataContent, true) : null;
        //  dd($dataContentArray);
        //Update DB if dataContent exists
        if ($dataContentArray) {
            DB::table('kavach_payins')->where('client_txn_id', $clientTxnId)->update([
                'txn_id'       => $dataContentArray['TransactionId'] ?? null,
                'utr'          => $dataContentArray['BankRrnNo'] ?? null,
                'payer_upi_id' => $dataContentArray['UpiId'] ?? null,
                'status'       => strtolower($dataContentArray['Status'] ?? ''),
            ]);
        }

        // Return API data as JSON
        return response()->json([
            'status' => true,
            'data'   => $dataContentArray,
            'message' => 'Status Raised Successfully!'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}



    /**
     * Webhook endpoint — verify signature and process event
     */
    public function webhook(Request $req)
    {
        $response = $req->all();
        $dataContent = $response['dataContent'] ?? null;
        
        DB::table('kavach_payin_logs')->insert([
        'response'   => json_encode($dataContent),
        'created_at' => now(),                   
        'updated_at' => now()
        ]);
        
        Log::info('CashKavach webhook received', [$req->all()]);
        
        
    if ($dataContent) {
        // Extract useful columns
        $orderId     = $dataContent['order_Id'] ?? null;
        $txnId       = $dataContent['Transaction_Id'] ?? null;
        $utr         = $dataContent['UTR'] ?? null;
        $name        = $dataContent['name'] ?? null;
        $accountNo   = $dataContent['accountNo'] ?? null;
        $ifsc        = $dataContent['ifsc'] ?? null;
        $payerUpiId  = $dataContent['payer_UPIID'] ?? null;
        $amount      = $dataContent['amount'] ?? null;
        $paymentMode = $dataContent['payment_mode'] ?? null;
        $status      = $dataContent['status'] ?? null;
        $npciTxnId   = $dataContent['npciTxnId'] ?? null;
        $qrType      = $dataContent['qrType'] ?? null;

        // Update or insert into kavach_payins table based on order_id
        DB::table('kavach_payins')->where('client_txn_id',$orderId)->update(
            [
                'txn_id'       => $txnId,
                'utr'          => $utr,
                'account_no'   => $accountNo,
                'ifsc'         => $ifsc,
                'payer_upi_id' => $payerUpiId,
                'amount'       => $amount,
                'payment_mode' => $paymentMode,
                'status'       => strtolower($status),
                'npcitxn_id'   => $npciTxnId,
                'qrtype'       => $qrType,
            ]
        );
        
        
          // client webhook handle start code here
        
        $user = DB::table('kavach_payins')
    ->join('users', 'users.email', '=', 'kavach_payins.cust_email')
    ->where('kavach_payins.client_txn_id', $orderId)
    ->select('users.webhook_url')
    ->first();
    
    
    Log::info('user data = ', [$user]);
            
        

        if ($user && $user->webhook_url) {
            try {
                // Forward the webhook data to user's webhook URL
                $res = Http::withHeaders([
                    'Content-Type' => 'application/json'
                ])->post($user->webhook_url, [
                    'client_txn_id' => $orderId,
                    'txn_id'        => $txnId,
                    'utr'           => $utr,
                    'account_no'    => $accountNo,
                    'ifsc'          => $ifsc,
                    'payer_upi_id'  => $payerUpiId,
                    'amount'        => $amount,
                    'payment_mode'  => $paymentMode,
                    'status'        => strtolower($status),
                    'npcitxn_id'    => $npciTxnId,
                    'qrtype'        => $qrType,
                ]);
                
                 Log::info('webhook send to user successfully', [$res]);
            } catch (\Exception $e) {
                Log::error('User webhook forward failed', [
                    'url'     => $user->webhook_url,
                    'error'   => $e->getMessage(),
                    'payload' => $dataContent
                ]);
            }
        }

        // return response()->json(['ok' => true]);
        // client webhook handle end code here

        return response()->json(['ok'=>true]);
    }
   }
   
    
  public function payin(Request $request)
{
    $request->validate([
        'amount' => 'required|numeric',
    ]);

    $user = Auth::user();

    $clientTxnId = "TXN" . rand(100, 999) . time();

    $body = [
        "client_txn_id" => $clientTxnId, 
        "amount" => $request->amount,
        "customer_email" => $user->email, 
        "customer_name" => $user->name,
        "customer_mobile" => $user->mobile,
        "redirect_url" => route('payinList') 
    ];

    $response = Http::withHeaders([
        'AuthorizedKey' => $this->key,
        'Content-Type' => 'application/json'
    ])->post("{$this->cashkavach_base}/api/Payment", $body);

    if ($response->failed()) {
        return response()->json([
            'ok' => false,
            'detail' => $response->body()
        ], 500);
    }

    $payin = KavachPayin::create([
        'client_txn_id' => $clientTxnId,
        'cust_name'     => $user->name,  
        'cust_email'    => $user->email,
        'cust_mobile'   => $user->mobile,
        'amount'        => $request->amount,
        'user_id'       => $user->id,
    ]);

    return response()->json([
        'ok' => true,
        'data' => $response->json()
    ]);
}



public function payingApi(Request $req)
{
    try {
        // Validation
        $req->validate([
            'amount'         => 'required|numeric',
            'client_txn_id'  => 'required',
            'customer_email' => 'required|email',
            'customer_name'  => 'required|string',
            'customer_mobile'=> 'required',
            'redirect_url'   => 'required|url'
        ]);

        // Client transaction id
        $clientTxnId = $req->client_txn_id;

        // Body for API
        $body = [
            "client_txn_id"  => $clientTxnId,
            "amount"         => $req->amount,
            "customer_email" => $req->customer_email,
            "customer_name"  => $req->customer_name,
            "customer_mobile"=> $req->customer_mobile,
            "redirect_url"   => $req->redirect_url,
        ];
            
        $header = $req->header('AuthorizedKey');
        
        if($header !== '7cr0VzsrRvDxdahens23493njdnRjH0ObIHymkYQ=='){
            return response()->json([
                'status' => false,
                'message' => 'invailed authorized key'
                
            ]);
        }
        
        // dd($header);
        
        if(!$header){
            return response()->json([
                'status' => false,
                'message' => 'authorized key not found'
            ]);
        }
        
        // Call Cash Kavach API
        $response = Http::withHeaders([
            'AuthorizedKey' => $this->key,
            'Content-Type'  => 'application/json'
        ])->post("{$this->cashkavach_base}/api/Payment", $body);

        if ($response->failed()) {
            return response()->json([
                'success' => false,
                'detail'  => $response->body()
            ], 500);
        }

        // Save in DB
        $payin = KavachPayin::create([
            'client_txn_id' => $clientTxnId,
            'cust_name'     => $req->customer_name,
            'cust_email'    => $req->customer_email,
            'cust_mobile'   => $req->customer_mobile,
            'amount'        => $req->amount,
        ]);

        // Return API response
        return response()->json([
            'success' => true,
            'data'    => $response->json()
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'success' => false,
            'message' => $e->getMessage(),
        ], 500);
    }
}

 public function payinCheckStatusApi(Request $req)
{
    try {
       
        $req->validate([
            'client_txn_id' => 'required',
        ]);

        $header = $req->header('AuthorizedKey');    
        if ($header !== '7cr0VzsrRvDxdahens23493njdnRjH0ObIHymkYQ==') {
            return response()->json([
                'statusCode' => 'AUTH_ERR',
                'statusMsg'  => 'Invalid authorized key',
            ], 401);
        }

        
        $data = KavachPayin::where('client_txn_id', $req->client_txn_id)
            ->select('status', 'amount', 'utr', 'payer_upi_id')
            ->first();

        
        if (!$data) {
            return response()->json([
                'statusCode' => 'NOT_FOUND',
                'statusMsg'  => 'Transaction not found',
                'data'       => null,
            ], 404);
        }

        
        return response()->json([
            'statusCode' => 'TXN',
            'statusMsg'  => 'Payment details fetched successfully',
            'data'       => $data,
        ], 200);

    } catch (\Exception $e) {
       
        return response()->json([
            'statusCode' => 'ERROR',
            'statusMsg'  => 'Something went wrong',
            'error'      => $e->getMessage(),
        ], 500);
    }
}


  
}
