<?php

namespace App\Helpers;

class PayinSignatureHelper
{

    public static function generateRisexPaySignature($payload, $secretKey)
    {
         $timestamp = time();

        ksort($payload);

        $canonicalArray = [];

        foreach ($payload as $key => $value) {
            $canonicalArray[] = $key . '=' . $value;
        }

        $canonicalString =
            'timestamp=' . $timestamp . '&' .
            implode('&', $canonicalArray);

        $signature = hash_hmac(
            'sha256',
            $canonicalString,
            $secretKey
        );

        return [
            'timestamp' => $timestamp,
            'signature' => $signature,
            'canonical_string' => $canonicalString
        ];
    }


}
