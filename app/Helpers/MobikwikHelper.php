<?php

namespace App\Helpers;

class MobikwikHelper
{
    public static function encryptPayload(array $payload, string $publicKeyBase64, string $keyVersion = '1.0'): array
    {
        
        $jsonPayload = json_encode($payload, JSON_UNESCAPED_SLASHES);

       
        $sessionKey = random_bytes(32); 

        
        $iv = random_bytes(16);

        
        $tag = '';
        $encryptedPayload = openssl_encrypt(
            $jsonPayload,
            'aes-256-gcm',
            $sessionKey,
            OPENSSL_RAW_DATA,
            $iv,
            $tag,
            '',
            16
        );

        if ($encryptedPayload === false) {
            throw new \Exception('AES encryption failed');
        }

        // Append GCM tag
        $encryptedPayload .= $tag;
 
        // Load RSA public key
        $publicKey = file_get_contents(storage_path('keys/bbps_public_key.pem'));

        if (!$publicKey) {
            throw new \Exception('Invalid RSA public key');
        }

        // Encrypt AES session key using RSA
        openssl_public_encrypt(
            $sessionKey,
            $encryptedSessionKey,
            $publicKey,
            OPENSSL_PKCS1_PADDING
        );

        return [
            'encryptedSessionKey' => base64_encode($encryptedSessionKey),
            'encryptedPayload'    => base64_encode($encryptedPayload),
            'iv'                  => base64_encode($iv),
            'keyVersion'          => $keyVersion
        ];
    }
}
