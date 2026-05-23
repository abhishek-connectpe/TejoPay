<?php

namespace App\Helpers;

use CommonHelper;
use Storage;
use App\Models\TransactionHistory;

class BankopenHelper
{

    private $key;
    private $salt;
    private $baseUrl;

    public function __construct()
    {
        $this->baseUrl = env('OPENBANK_URL');
        $this->key = base64_decode(env('OPENBANK_KEY'));
        $this->secret = base64_decode(env('OPENBANK_SECRET'));
        $this->debitAccountNumber = base64_decode(env('OPENBANK_ACC_NUM'));
    }

    public function headerVal()
    {
        return "Bearer {$this->key}:{$this->secret}";
    }


    public  function initPayout($orderData, $paymentMode = 'BANK_ACCOUNT')
    {
        $mode = CommonHelper::case($orderData['mode'], 'u');
        if ($mode == 'IMPS') {
            $modeType = "4";
        } else if ($mode == 'NEFT') {
            $modeType = "2";
        } else if ($mode == 'RTGS') {
            $modeType = "3";
        } else if ($mode == 'RTGS') {
            $modeType = "3";
        }

        if ($paymentMode == 'UPI') {
            $modeType = "21";
        }
        $request =  array(
            "recepient_name" => $orderData['name'],
            "email_id" => $orderData['email'],
            "mobile_number" => $orderData['phone'],
            "otp" => "",
            "debit_account_number" => $this->debitAccountNumber,
            "transaction_types_id" => $modeType,
            "amount" => (float)$orderData['amount'],
            "merchant_ref_id" => $orderData['order_ref_id'],
            //"purpose" => $orderData['purpose'],
        );
        $allRequest = [];
        if ($paymentMode == 'BANK_ACCOUNT') {

                $allRequest =  array_merge($request, array(
                    "bene_account_number" => $orderData['account_number'],
                    "ifsc_code" => $orderData['account_ifsc'],
                ));
        } elseif ($paymentMode == 'UPI') {
            $allRequest =  array_merge($request, array(
                "vpa" => $orderData['vpa_address']
            ));
        }
        $hash = $this->headerVal();
        $headers = array(
            'Authorization: ' . $hash,
            'Content-Type: application/json',
        );
        $result = CommonHelper::curl('https://sandbox-icp-api.bankopen.co/api/payout',
            "POST",
            json_encode($allRequest),
            $headers,
            'yes',
            $orderData['user_id'],
            'BankOpen',
            'payoutInit',
            $orderData['order_ref_id']
        );

        $response['data'] = json_decode($result['response']);
        return $response;
    }


    public  function bankopenStatus($orderRefId, $userId)
    {
        $request = "";
        $hash = $this->headerVal();
        $headers = array(
            'Content-Type: application/json',
           // 'Accept : application/json',
            'Authorization: ' . $hash,
        );
        $result = CommonHelper::curl(
            $this->baseUrl . "payouts/$orderRefId",
            "GET",
            "",
            $headers,
            'yes',
            $userId,
            'BankOpen',
            'bankopenStatus',
            $orderRefId
        );

        $response['data'] = json_decode($result['response']);

        return $response;
    }


}