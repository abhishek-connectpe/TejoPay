<?php

namespace App\Helpers;


class EkoIndiaHelper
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
        $this->baseUrl               = env('BASE_URL_EKO');
        $this->eko_key               = env('EKO_KEY');
        $this->eko_password_key      = env('EKO_PASSWORD_KEY');
        $this->eko_developer_key     = env('EKO_DEVELOPER_KEY');
        $this->eko_user_code         = env('EKO_USER_CODE');
        $this->eko_initiator_id      = env('INITIATOR_ID');
    }


    public  function ekoIndiaTransfer($orderData)
    {
        
        $key='7865654c-2149-40d3-a184-aff404864a68';
        $devloper_key ='a9a9bd9975d8237cdfc8a4ccdca33d0e';
        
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
        
        $encodedKey = base64_encode($key);
        $secret_key_timestamp = "".round(microtime(true) * 1000);
        $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
        $secret_key = base64_encode($signature);

        $header = array(
		    "cache-control: no-cache",
		    "developer_key: ".$devloper_key,
		    "secret-key: ".$secret_key,
		    "secret-key-timestamp: ".$secret_key_timestamp 
		);
		
        $query = "initiator_id=".$this->eko_initiator_id."&amount=".$orderData['amount']."&payment_mode=5&client_ref_id=".$orderData['order_ref_id']."&recipient_name=".$payeeName."&ifsc=".$ifsc."&account=".$accountNo."&service_code=45&sender_name=payscope&source=payscope&tag=payout&beneficiary_account_type=1";

        $url  = $this->baseUrl."v1/agent/user_code:".$this->eko_user_code."/settlement";
            
        $result = CommonHelper::curl($url, "POST", $query,$header,'yes', $orderData['user_id'], 'ekoIndiaTransfer', 'ekoIndiaTransfer',$orderData['order_ref_id'] ); 
     
        $response['data'] = json_decode($result['response']);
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

    public  function ekoIndiaTransferStatus($orderRefId, $date, $userId)
    {
        $key='7865654c-2149-40d3-a184-aff404864a68';
        $devloper_key ='a9a9bd9975d8237cdfc8a4ccdca33d0e'; 
        $encodedKey = base64_encode($key);
        $secret_key_timestamp = "".round(microtime(true) * 1000);
        $signature = hash_hmac('SHA256', $secret_key_timestamp, $encodedKey, true);
        $secret_key = base64_encode($signature);

        $header = array(
		    "cache-control: no-cache",
		    "developer_key: ".$devloper_key,
		    "secret-key: ".$secret_key,
		    "secret-key-timestamp: ".$secret_key_timestamp 
		);
        
         $url  = $this->baseUrl."v1/transactions/client_ref_id:".$orderRefId."?initiator_id=".$this->eko_initiator_id;
         $query = "";
       
        $result = CommonHelper::curl($url, "GET", $query,$header,'yes', '', 'ekoIndia', 'ekoIndiaTransferStatus',$orderRefId);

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