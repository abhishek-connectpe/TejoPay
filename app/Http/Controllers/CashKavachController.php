<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class CashKavachController extends Controller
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
     * Check  status by transferId
     */
    public function checkStatus($transferId)
    {
        $resp = Http::withHeaders([
            'AuthorizedKey' => $this->key, // key given by CashKavach Admin
        'Content-Type'  => 'application/json',
        ])->get("{$this->base}/transfers/{$transferId}/status");

        if ($resp->failed()) {
            return response()->json(['ok'=>false, 'detail'=>$resp->body()], 500);
        }

        $json = $resp->json();

        // update DB if we have an internal record
        \DB::table('cashkavach_transfers')
            ->where('transfer_id', $transferId)
            ->update([
                'status_payload' => json_encode($json),
                'updated_at' => now(),
            ]);

        return response()->json(['ok'=>true, 'status'=>$json]);
    }

    /**
     * Webhook endpoint — verify signature and process event
     */
    public function webhook(Request $req)
    {
        Log::info('CashKavach webhook received', [$req->all()]);
        $signatureHeader = $req->header('X-CashKavach-Signature') ?? $req->header('X-Signature');
        $payload = $req->getContent();

        // If the provider uses HMAC-SHA256: HMAC(payload, secret)
        if ($this->secret && $signatureHeader) {
            $computed = hash_hmac('sha256', $payload, $this->secret);
            if (!hash_equals($computed, $signatureHeader)) {
                Log::warning('Invalid webhook signature', ['computed'=>$computed, 'header'=>$signatureHeader]);
                return response('invalid signature', 400);
            }
        }

        $json = $req->json()->all();
        Log::info('CashKavach webhook received', ['event' => $json]);

        
        $eventType = $json['event'] ?? $json['type'] ?? null;

        if ($eventType) {
            switch ($eventType) {
                case 'payment_succeeded':
                case 'transfer.succeeded':
                    // update DB by transfer id
                    $transferId = $json['data']['transferId'] ?? $json['data']['id'] ?? null;
                    if ($transferId) {
                        \DB::table('cashkavach_transfers')->where('transfer_id', $transferId)
                            ->update(['status' => 'succeeded', 'updated_at' => now()]);
                    }
                    break;
                case 'payment_failed':
                case 'transfer.failed':
                    $transferId = $json['data']['transferId'] ?? $json['data']['id'] ?? null;
                    if ($transferId) {
                        \DB::table('cashkavach_transfers')->where('transfer_id', $transferId)
                            ->update(['status' => 'failed', 'updated_at' => now()]);
                    }
                    break;
                // add more event types per your provider
            }
        }

        return response()->json(['ok'=>true]);
    }
    
    public function payin(Request $request){
        
        dd($request->all());
        $request->validate([
        'amount' => 'required|numeric',
        'type' => 'required|string',
    ]);
    
     $user = Auth::user();
   
     $clientTxnId = "TXN". rand(100,999) . time();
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
    ])->post('https://api.cashkavach.com/api/Payment', $body);

    if ($response->failed()) {
        return response()->json([
            'ok' => false,
            'detail' => $response->body()
        ], 500);
    }

    $responseData = $response->json();

    // check if payment link exists
    if (isset($responseData['data']['dataContent']['payment_link'])) {
        $paymentLink = $responseData['data']['dataContent']['payment_link'];
        return redirect()->away($paymentLink); 
    }
    
    return response()->json([
        'ok' => false,
        'detail' => 'Payment link not found in response',
        'response' => $responseData
    ], 500);
  }
}
