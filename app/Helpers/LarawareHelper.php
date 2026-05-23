<?php

namespace App\Helpers;



class LarawareHelper
{

    private $auth_code;
    private $client_id;
    private $secret_key;
    private $ip;
    private $bank_id;
    private $bank_profile_id;
    private $bank_account_number;
    private $baseUrl;
    private $lat;
    private $long;

    public function __construct()
    {
        $this->baseUrl='https://nxtbanking.ai';
        $this->clientId='client_ce1ea0378c5b4716d2c20958b49d898d244788f61a2e43e6';
        $this->clientSecretKey='sk_b75a25fe5e3f335c41650ac464ffb0c2558dcb4aa0017a2469f99494a11ad4e1';        
    }


    public function larawareTransfer($orderData)
    {
        //  dd($orderData);
        \Log::info('order data is ',[$orderData]);
        try{
            $purpose = CommonHelper::case($orderData['purpose'], 'u');
            if (!in_array($purpose, ['SALARY', 'REIMBURSEMENT', 'BONUS', 'INCENTIVE', 'CUSTOMER_REFUND', 'OTHERS'])) {
                $purpose = ($purpose == 'REFUND') ? 'CUSTOMER_REFUND' : 'OTHERS';
            }
        
            $mode = CommonHelper::case($orderData['mode'], 'u');
            $ifsc = isset($orderData['account_ifsc']) ? CommonHelper::case($orderData['account_ifsc'], 'u') : '';
        
            $accountNo = ($mode == 'UPI') ? $orderData['vpa_address'] : $orderData['account_number'];
        
            $payeeName = $orderData['first_name'] . ' ' . $orderData['last_name'];
            if (strlen($payeeName) >= 49) {
                $payeeName = substr($payeeName, 0, 49);
            }
            $payeeName = $this->special_character_remove($payeeName);
        
            $phone = $orderData['phone'];
        
            $body = [
                "transaction_id" => $orderData['order_ref_id'],
                "account_holder_name" => $payeeName,
                "account_number" => $accountNo,
                "ifsc_code" =>  $ifsc,
                "amount" => (int)$orderData['amount'],
                "mode"=> $mode,
                "mobile"=> $phone,
                "remarks"=> "Test transaction",
                "latitude"=>26.8664879,
                "longitude"=>80.9962649,
                "purpose"=> $purpose
            ];
           
            $url = $this->baseUrl . "/api/v1/payout/initiate";

            $method = "POST";
            $uri = "/api/v1/payout/initiate";
            $timestamp = time();
            $rawBody = json_encode($body, JSON_UNESCAPED_SLASHES);

            $stringToSign = $method.'|'.$uri.'|'.$timestamp.'|'.$rawBody;

            $secretKey =$this->clientSecretKey;

            $signature = hash_hmac('sha256', $stringToSign, $secretKey);
            \Log::info('signature is ',[$signature]);
           $header = [
            "Content-Type: application/json",
            "X-Client-ID: {$this->clientId}",
            "X-Signature: {$signature}",
            "X-Timestamp: {$timestamp}",
            "X-Request-ID: " . uniqid()   
           ];       
        
            $result = CommonHelper::curl( $url,"POST",json_encode($body),$header,'yes',$orderData['user_id'],'cyroTransfer','cyroTransfer',$orderData['order_ref_id']);
               
            
            $response['data'] = json_decode($result['response']);
        
            return $response; 

        }catch(\Exception $e){
            \Log::error([$e->getMessage()]);
            return response()->json([
                'message'=> $e->getMessage(),
                'status'=> false,
            ]);
        }       
            
    }


    public function LarawareTransferStatus($orderRefId, $date, $userId)
    {
        $header = [
            "Content-Type: application/json",
            "Client-ID: application/json",
            "Client-Secret: application/json",
        ];
    
        // $query = [
        //     "payout_refno" => $orderRefId
        // ];
        $query = [
            "secret_key" => $orderRefId,
            "client_id" => $orderRefId,
            "type" => 'status-check',
            "externalRef" => $orderRefId,
        ];

        $url = $this->baseUrl . "/78jhkjh73/api/v1/endpoint/CYROStatusCheck?" . http_build_query($query);
    
        $body = [
            'merchantId' => $this->merchantId,
            'clientid' => $this->clientid,
            'clientSecretKey' => $this->clientSecretKey
        ];
    
       
        $result = CommonHelper::curl($url,"POST", json_encode($body),$header,'yes',$userId,'cyro', 'cyroTransferStatus', $orderRefId);
       
        $response['data'] = json_decode($result['response']);
    
        return $response;
        
        Log::info('Cyro API Response:', ['response' => $response]);
    }

    
    
    
     public  function ipAutoSettlement($orderData, $name)
    {
        $orderData = (array) $orderData;

        $purpose = 'OTHERS';
        $mode = CommonHelper::case($orderData['mode'], 'u');
        $ifsc = CommonHelper::case($orderData['account_ifsc'], 'u');
        $accountNo = $orderData['account_number'];
        $payeeName = $name;
            if (strlen($payeeName) >= 49) {
               $payeeName = substr($payeeName,0, 49);
            }
        $payeeName =  $this->special_character_remove($payeeName);
        $request =  [
            'payer' => [
                "bankId" => $this->bank_id,
                "bankProfileId" => $this->bank_profile_id,
                "accountNumber" => $this->bank_account_number,
            ],
            'payee' => [
                "name" => $payeeName,
                "accountNumber" => $accountNo,
                "bankIfsc" => $ifsc,
            ],
            'transferAmount' => (float)$orderData['amount'],
            'externalRef' => $orderData['settlement_txn_id'],
            'transferMode' => $mode,
            'latitude' => $this->lat,
            'longitude' => $this->long,
            'remarks' => 'remarks',
            'alertEmail' => '',
            'purpose' => $purpose
        ];
        $parameters = json_encode($request);
        $header = array(
            'X-Ipay-Auth-Code:'.$this->auth_code,
            'X-Ipay-Client-Id:'.$this->client_id,
            'X-Ipay-Client-Secret:'.$this->secret_key,
            'X-Ipay-Endpoint-Ip:'.$this->ip,
            'Content-Type: application/json',
        );
 
        $result = CommonHelper::curl(
            $this->baseUrl . '/payments/payout',
            "POST",
            $parameters,
            $header,
            'yes',
            $orderData['user_id'],
            'instantpay',
            'ipAutoSettlement',
            $orderData['settlement_txn_id']
        );

        $response['data'] = json_decode($result['response']);
        return $response;
    }

    public  function instantpayBalanceCheck($orderRefId)
    {

        $request = [
            "bankId" => $this->bank_id,
            "bankProfileId" => $this->bank_profile_id,
            "accountNumber" => $this->bank_account_number,
            "latitude" => env('INSTANTPAY_LAT'),
            "longitude" => env('INSTANTPAY_LONG'),
            'externalRef' => $orderRefId
        ];
        $headers = array(
            'X-Ipay-Auth-Code:'.$this->auth_code,
            'X-Ipay-Client-Id:'.$this->client_id,
            'X-Ipay-Client-Secret:'.$this->secret_key,
            'X-Ipay-Endpoint-Ip:'.$this->ip,
            'Content-Type: application/json',
        );
        $result = CommonHelper::curl(
            $this->baseUrl . "/accounts/balance",
            "POST",
            json_encode($request),
            $headers,
            'yes',
            '',
            'instantpay',
            'instantpayBalanceCheck',
            $orderRefId,
            json_encode($request)
        );

        $response['data'] = json_decode($result['response']);

        return $response;
    }

   public function special_character_remove($string)
   {
        $string = str_replace(array('[\', \']'), '', $string);
        $string = preg_replace('/\[.*\]/U', '', $string);
        $string = preg_replace('/&(amp;)?#?[a-z0-9]+;/i', '-', $string);
        $string = htmlentities($string, ENT_COMPAT, 'utf-8');
        $string = preg_replace('/&([a-z])(acute|uml|circ|grave|ring|cedil|slash|tilde|caron|lig|quot|rsquo);/i', '\\1', $string );
        $string = preg_replace(array('/[^a-z0-9]/i', '/[-]+/') , ' ', $string);
        return trim($string, '-');
    }


    /**
     * Verify Bank Account API
     */
    public function verifyBankAccount($bankDetails, $refNo, $userId)
    {
        

        $params = [
            'payee' => [
                'accountNumber' => $bankDetails->account_number,
                'bankIfsc' => $bankDetails->ifsc,
            ],
            'externalRef' => $refNo,
            'consent' => 'Y',
            'isCached' => '1',
            'latitude' => $this->lat,
            'longitude' => $this->long,
        ];

        $headers = array(
            'X-Ipay-Auth-Code:' . $this->auth_code,
            'X-Ipay-Client-Id:' . $this->client_id,
            'X-Ipay-Client-Secret:' . $this->secret_key,
            'X-Ipay-Endpoint-Ip:' . $this->ip,
            'Content-Type: application/json',
        );

        return CommonHelper::curl(
            $this->baseUrl . "/identity/verifyBankAccount",
            "POST",
            json_encode($params),
            $headers,
            'yes',
            $userId,
            'instantpay',
            'verifyBankAccount',
            $refNo
        );
    }

     public function checkLarawareStatus($request)
    {
        // dd($request);
        $method    = 'POST';
        $uri       = '/api/v1/payout/status';
        $timestamp = time(); 
        $requestId = $this->generateRequestId();

        $bodyArray = [
            'transaction_id' =>$request->order_ref_id,
        ];

       if (!$bodyArray) {
            return response()->json([
                'success' => false,
                'message' => 'transaction id not found'
            ], 400);
        }


        $body = json_encode($bodyArray, JSON_UNESCAPED_SLASHES);

        // Generate signature
        $signature = $this->generateSignature(
            $method,
            $uri,
            $timestamp,
            $body
        );

        $headers = [
            'X-Client-ID: ' . $this->clientId,
            'X-Signature: ' .  $signature,
            'X-Timestamp: ' . $timestamp,
            'X-Request-ID: ' . $requestId,
            'Content-Type: application/json',
        ];

        $ch = curl_init($this->baseUrl . $uri);

        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => $headers,
            CURLOPT_SSL_VERIFYPEER => true,
            CURLOPT_TIMEOUT        => 30,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);

        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);

            return [
                'success' => false,
                'message' => 'Curl error',
                'error'   => $error,
            ];
        }

        curl_close($ch);

       return response([
            'http_code' => $httpCode,
            'response'  => json_decode($response, true),
        ]);

    }

    protected function generateRequestId(): string
    {
        return uniqid('REQ_', true);
    }

    protected function generateSignature(
        string $method,
        string $uri,
        int $timestamp,
        string $body
    ): string {
        $payload = strtoupper($method) . '|' .
                   $uri . '|' .
                   $timestamp . '|' .
                   $body;

        return hash_hmac('sha256', $payload, $this->clientSecretKey);
    }

}