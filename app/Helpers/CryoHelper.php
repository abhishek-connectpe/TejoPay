<?php

namespace App\Helpers;



class CryoHelper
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
        $this->baseUrl             ='https://api.connectcyro.com';
        $this->merchantId          ='3771840';
        $this->clientid            ='DE45TRY6-2XTY-U789-MKI9-RL36Q5OPLDGJ';
        $this->clientSecretKey     ='6Y5C6WN5R586V7SER56YBP2Y9V8X2Q1Y';
        
    }


    public function cyroTransfer($orderData)
    {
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
        
          
            $query = [
                "payout_refno" => $orderData['order_ref_id'],
                "amount" => $orderData['amount'],
                "account_name" => $payeeName,
                "account_no" => $accountNo,
                "ifsc" => $ifsc,
                "payout_mode" => 'IMPS',
                "user_mobile_number" => $phone
            ];
        
          
            $body = [
                'merchantId' => $this->merchantId,
                'clientid' => $this->clientid,
                'clientSecretKey' => $this->clientSecretKey
            ];
        
           
            $url = $this->baseUrl . "/78jhkjh73/api/v1/endpoint/CYROPayout?" . http_build_query($query);
        
            
            $header = [
                "cache-control: no-cache",
                "Content-Type: application/json"
            ];
        
        
            $result = CommonHelper::curl( $url,"POST",json_encode($body),$header,'yes',$orderData['user_id'],'cyroTransfer','cyroTransfer',$orderData['order_ref_id']);
               
            
            $response['data'] = json_decode($result['response']);
        
            return $response;
            
            
            
            
            
     }


    public function cyroTransferStatus($orderRefId, $date, $userId)
    {
        $header = [
            "cache-control: no-cache",
            "Content-Type: application/json"
        ];
    
        $query = [
            "payout_refno" => $orderRefId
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

}