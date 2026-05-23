<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Http;




class QuickPeHelper
{

    private $baseUrl;
    private $token;
   
    public function __construct()
    {
        $this->baseUrl ='https://ubi.kwicpay.com/';
        $this->token ='o2H989G7SVqMKlPsXlOPtc3GVfuPMO';
       
        
    }
    
     public function payout($payload)
    {
        
       
      
        $url = $this->baseUrl.'api/smartpay/transaction';
       

        try {
            $response = Http::post($url, [
            'token' => $this->token,
            'transactionType' => 'spayout',
            'apitxnid' => $payload['client_ref_id'],
            'amount' => $payload['amount'],
            'firstName' => $payload['contact']['first_name'] ?? '',
            'lastName' => $payload['contact']['last_name'] ?? '',
            'email' => $payload['contact']['email'] ?? '',
            'mobile' => $payload['contact']['phone'] ?? '',
            'mode' => $payload['mode'] ?? 'imps',
            'accountNumber' => $payload['contact']['account_number'] ?? '',
            'ifsc' => $payload['contact']['account_ifsc'] ?? '',
            'bank' => $payload['contact']['bank_name'] ?? '',
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }

   
    public function checkStatus($payload)
    {
        // dd($payload->client_ref_id);
        $url = $this->baseUrl.'api/smartpay/transactionStatus';

        try {
            $response = Http::post($url, [
                'token' => 'o2H989G7SVqMKlPsXlOPtc3GVfuPMO',
                'apitxnid' => $payload->client_ref_id,
            ]);

            return $response->json();
        } catch (\Exception $e) {
            return [
                'status' => 'error',
                'message' => $e->getMessage(),
            ];
        }
    }
    
    
}