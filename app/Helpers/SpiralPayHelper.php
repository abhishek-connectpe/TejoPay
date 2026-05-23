<?php

namespace App\Helpers;

use Firebase\JWT\JWT;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class SpiralPayHelper
{
    private $baseUrl;
    private $payoutEndpoint;

    public function __construct()
    {
        $this->baseUrl = 'https://api.rasokart.in/';
        $this->payoutEndpoint = 'api/v1/payments/initiate';
    }

    public static function generateToken()
    {
        $payload = [
            'clientId' => env('SPIRAL_CLIENT_ID'),
            'userName' => env('SPIRAL_USERNAME'),
            'iat' => time(),
            'exp' => time() + 3600
        ];

        $secret = env('SPIRAL_CLIENT_SECRET');

        // Note: Make sure the JWT library version supports this syntax
        return JWT::encode($payload, $secret, 'HS256');
    }

    public static function getToken()
    {
        return Cache::remember('spiralpay_token', 3500, function () {
            return self::generateToken();
        });
    }

    public function spiralpayTransfer($orderData)
    {
        Log::info('SpiralPay initiation started:', ['order_id' => $orderData['order_ref_id'] ?? 'N/A']);

        try {
            // Purpose mapping
            $purpose = strtoupper($orderData['purpose'] ?? 'OTHERS');
            $allowedPurposes = ['SALARY', 'REIMBURSEMENT', 'BONUS', 'INCENTIVE', 'CUSTOMER_REFUND', 'OTHERS'];
            
            if (!in_array($purpose, $allowedPurposes)) {
                $purpose = ($purpose == 'REFUND') ? 'CUSTOMER_REFUND' : 'OTHERS';
            }

            // Data formatting
            $mode = strtoupper($orderData['mode'] ?? 'BANK');
            $ifsc = isset($orderData['account_ifsc']) ? strtoupper($orderData['account_ifsc']) : '';
            $accountNo = ($mode == 'UPI') ? ($orderData['vpa_address'] ?? '') : ($orderData['account_number'] ?? '');
            
            $payeeName = ($orderData['first_name'] ?? '') . ' ' . ($orderData['last_name'] ?? '');
            $payeeName = $this->special_character_remove(substr($payeeName, 0, 49));
            
            // 1. Pehle sirf digits nikaalein (Remove 'C', 'A', '4' etc.)
            $onlyNumbers = preg_replace('/[^0-9]/', '', $orderData['order_ref_id']);
            
            // 2. Sirf last ke 14 digits lein (Taki range 100000000000 - 9999999999999999 ke beech rahe)
            $validTrxId = substr($onlyNumbers, -14);

            // Agar ID 12 digit se chhoti ho jaye toh pad karein
            $validTrxId = str_pad($validTrxId, 12, "0", STR_PAD_LEFT);
            
            DB::table('orders')
            ->where('order_ref_id', $orderData['order_ref_id'])
            ->update(['order_ref_id' => $validTrxId]);

            $headers = [
                'Authorization: Bearer ' . self::getToken(), // Format standard for CURL
                'Content-Type: application/json',
            ];
 
            Log::info('SpiralPay header:', [$headers]);
            
            $body = [
                "trxId"             => $validTrxId,
                "amount"            => (int)$orderData['amount'],
                "mobileNumber"      => $orderData['phone'] ?? '',
                "bankName"          => $orderData['bank_name'] ?? 'N/A',
                "accountNumber"     => (string)$accountNo,
                "ifscCode"          => $ifsc,
                "accountHolderName" => $payeeName,
                "purpose"           => $purpose
            ];

            Log::info('SpiralPay Body:', [$body]);
            $url = $this->baseUrl . $this->payoutEndpoint;

            // Important: Check if CommonHelper::curl uses $headers as array of strings or key-value
            $result = CommonHelper::curl($url, "POST", json_encode($body), $headers, 'yes', $orderData['user_id'], 'SpiralTransfer', 'SpiralTransfer', $orderData['order_ref_id']);
            
            Log::info('SpiralPay Response:', [$result]);

            return [
                'status' => true,
                'data'   => json_decode($result['response'] ?? '{}' , true)
            ];

        } catch (\Exception $e) {
            Log::error('SpiralPay Error: ' . $e->getMessage());
            return [
                'status'  => false,
                'message' => $e->getMessage(),
            ];
        }
    }

    public function special_character_remove($string)
    {
        // Alphanumeric aur spaces ke alawa sab remove karega
        $string = preg_replace('/[^a-zA-Z0-9\s]/', '', $string);
        return trim($string);
    }
}