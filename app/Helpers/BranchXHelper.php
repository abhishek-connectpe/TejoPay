<?php

namespace App\Helpers;


class BranchXHelper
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
    private $token;


    public function __construct()
    {
        $this->baseUrl             = env('BASE_URL_BRANCH_X');
        $this->token               = env('BRANCH_X_TOKEN');
        
    }


    public  function branchXMoneyTransfer($orderData)
    {
        \Log::info("Calling Function branchXMoneyTransfer");
        $purpose = CommonHelper::case($orderData['purpose'], 'u');
            if (in_array($purpose, ['SALARY', 'REIMBURSEMENT', 'BONUS', 'INCENTIVE', 'CUSTOMER_REFUND', 'OTHERS']) == false) {
                if ($purpose == 'REFUND') {
                    $purpose = 'CUSTOMER_REFUND';
                } else {
                    $purpose = 'OTHERS';
                }
            }
        $mode = CommonHelper::case($orderData['mode'], 'u');
        if (isset($orderData['account_ifsc']) && !empty($orderData['account_ifsc'])) {
          $ifsc = CommonHelper::case($orderData['account_ifsc'], 'u');
        } else {
            $ifsc = '';
        }
            if ($mode == 'UPI') {
                $accountNo = $orderData['vpa_address'];
            } else {
                $accountNo = $orderData['account_number'];
            }
        $payeeName = $orderData['first_name'].' '.$orderData['last_name'];
            if (strlen($payeeName) >= 49) {
               $payeeName = substr($payeeName,0, 49);
            }
        $payeeName =  $this->special_character_remove($payeeName);
        
       $emailId = $orderData['email'];
       $bankName = $orderData['bank_name'];

        $header = array(
		    "cache-control: no-cache",
		    "Content-Type: application/json",
		    "apiToken:8CABD92EEEEA8A812941C2B5FF91C0AE"//.$this->token
		);
		
        
        $query = [
            "amount" => $orderData['amount'],
            "mobileNumber" => $orderData['phone'],
            "beneficiaryName" => $payeeName,
            "accountNumber" => $accountNo,
            "ifscCode" => $ifsc,
            "bankName" => $bankName,
            "requestId" =>$orderData['order_ref_id'],
            "transferMode" => 'IMPS',
            "latitude" => '26.86'.rand(1111,9999),
            "longitude" => '80.99'.rand(1111,9999),
            "emailId" => $emailId,
            "purpose" => 'Settlement'
            ];
        //$url  = $this->baseUrl."payout";
        $url  = "https://10x.api.branchx.in/service/payout";
         \Log::info("API Call ". $url);
        $result = CommonHelper::curl($url, "POST", json_encode($query),$header,'yes', $orderData['user_id'], 'branchXMoneyTransfer', 'branchXMoneyTransfer',$orderData['order_ref_id'] ); 
    
        $response['data'] = json_decode($result['response']);
        
        
        if (isset($response['data']->message) && (
            stripos($response['data']->message, 'insufficient') !== false ||
            stripos($response['data']->message, 'balance') !== false
        )) {
            $response['data']->message = 'Service is temporarily down. Please try again later.';
        }
        if (isset($response['data']->message) && (
            stripos($response['data']->message, 'BranchX') !== false ||
            stripos($response['data']->message, 'Internal') !== false
        )) {
            $response['data']->message = 'RAFI Internal server error';
        }
        
        return $response;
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

    public  function mMoneyTransferStatus($orderRefId, $date, $userId)
    {
        

        $header = array(
		    "cache-control: no-cache",
		    "Content-Type: application/json",
		    "apiToken:8CABD92EEEEA8A812941C2B5FF91C0AE"
		);
        
         $url  = 'https://10x.api.branchx.in/service/status_check';
         $query = [
             "apiToken" => "8CABD92EEEEA8A812941C2B5FF91C0AE",//$this->token,
             "requestId" => $orderRefId
             ];
       
        $result = CommonHelper::curl($url, "POST", json_encode($query),$header,'yes', '', 'branchX', 'branchXTransferStatus',$orderRefId);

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