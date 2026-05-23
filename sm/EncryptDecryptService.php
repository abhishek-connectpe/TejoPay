<?php

class EncryptDecryptService {

    public function encryptRequest($plain_partner_key, $plain_request_body, $partner_private_key, $bank_public_key, $version) {
        $request_iv = self::generateIv(16);
        $secret_key = self::generateKey(32);
        $request_token = self::signData($plain_request_body, $partner_private_key);
        $encrypted_secret_key = self::rsaEncrypt($secret_key, $bank_public_key);
        $encrypted_partner_key = self::rsaEncrypt($plain_partner_key, $bank_public_key);
        $encrypt_request_body = "";
        if($version == "v2") {
            $encrypt_request_body = self::gcmEncrypt($plain_request_body, $secret_key, $request_iv);
        }
        return [
            'encryptedSecretKey'=> $encrypted_secret_key,
            'plainRequestIv'=> $request_iv,
            'encryptedPartnerKey'=> $encrypted_partner_key,
            'encryptRequestBody'=> $encrypt_request_body,
            'requestToken'=> $request_token
        ];
    }

    public function decryptResponse($response_hash, $response_iv, $response_secret_key, $response_body, $partner_private_key, $bank_public_key, $version) {
        $secret_key = self::rsaDecrypt($response_secret_key, $partner_private_key);
        $response = "";
        if($version == "v2") {
            $response = self::gcmDecrypt($response_body, $secret_key, $response_iv);
        }
        $result = self::verifyData($response, $response_hash, $bank_public_key);
        if ($result == 1) {
            return $response;
        }
        return '';
    }

    public function generateIv($iv_size) {
        return substr(str_shuffle(md5(time())), 0, $iv_size);
    }

    public function generateKey($key_size) {
        return substr(str_shuffle(md5(time())), 0, $key_size);
    }

    public function gcmEncrypt($plain_text, $symmetric_key, $iv) {
        try {
            $encrypt_text = openssl_encrypt($plain_text, 'aes-256-gcm', $symmetric_key, OPENSSL_NO_PADDING, $iv, $tag);
            return base64_encode($encrypt_text . $tag);
        } catch(Exception $ex) {
            return json_encode(['Message'=> $ex->getMessage()]);
        }
    }

    public function gcmDecrypt($base64_text, $symmetric_key, $iv) {
        try {
            $encrypt_text = base64_decode($base64_text);
            $method = '';
            if (strlen($symmetric_key) == 16) {
                $method = 'aes-128-gcm';
            } else if (strlen($symmetric_key) == 24) {
                $method = 'aes-192-gcm';
            } else if (strlen($symmetric_key) == 32) {
                $method = 'aes-256-gcm';
            }
            return openssl_decrypt(substr($encrypt_text, 0, -16), $method, $symmetric_key, OPENSSL_NO_PADDING, $iv, substr($encrypt_text, -16), '');
        } catch(Exception $ex) {
            return json_encode(['Message'=> $ex->getMessage()]);
        }
    }

    function signData($data, $private_key){
        openssl_sign($data, $signature, $private_key, OPENSSL_ALGO_SHA1);
        return base64_encode($signature);
    }

    function verifyData($data, $sign, $public_key){
        $signature = base64_decode($sign);
        return openssl_verify($data, $signature, $public_key, OPENSSL_ALGO_SHA1);
    }

    public function rsaEncrypt($plain_text, $public_key) {
        try {
            openssl_public_encrypt($plain_text, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);
            return base64_encode($encrypted);
        } catch(Exception $ex) {
            return json_encode(['rsaEncrypt Message'=> $ex->getMessage()]);
        }
    }

    public function rsaDecrypt($base64_text, $private_key){
        try {
            $cipher_text = base64_decode($base64_text);
            openssl_private_decrypt($cipher_text, $decrypted, $private_key, OPENSSL_PKCS1_PADDING);
            return $decrypted;
        } catch(Exception $ex) {
            return json_encode(['rsaDecryption Message'=> $ex->getMessage()]);
        }
    }
}
