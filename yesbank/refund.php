<?php

function encryptRequest($plain_partner_key, $plain_request_body, $partner_private_key, $bank_public_key, $version, $request_iv, $secret_key) {
    $request_token = signData($plain_request_body, $partner_private_key);
    $encrypted_secret_key = rsaEncrypt($secret_key, $bank_public_key);
    $encrypted_partner_key = rsaEncrypt($plain_partner_key, $bank_public_key);
    $encrypt_request_body = "";

    if ($version == "v2") {
        $encrypt_request_body = gcmEncrypt($plain_request_body, $secret_key, $request_iv);
    }

    return [
        'encryptedSecretKey' => $encrypted_secret_key,
        'plainRequestIv' => $request_iv,
        'encryptedPartnerKey' => $encrypted_partner_key,
        'encryptRequestBody' => $encrypt_request_body,
        'requestToken' => $request_token
    ];
}

function decryptResponse($response_hash, $response_iv, $response_secret_key, $response_body, $partner_private_key, $bank_public_key, $version) {
    $secret_key = rsaDecrypt($response_secret_key, $partner_private_key);
  
    $response = "";

    if ($version == "v2") {
       
        $response = gcmDecrypt($response_body, $secret_key, $response_iv);
    }
    
   
     

    $result = verifyData($response, $response_hash, $bank_public_key);

    return $result === 1 ? $response : '';
}

function generateIv($iv_size) {
      return substr(str_shuffle(md5(time())), 0, $iv_size);
}


function generateKey($key_size) {
      return substr(str_shuffle(md5(time())), 0, $key_size);
} 


function gcmEncrypt($plain_text, $symmetric_key, $iv) {
    try {
        $tag = '';
        $cipher_text = openssl_encrypt($plain_text, 'aes-256-gcm', $symmetric_key, OPENSSL_RAW_DATA, $iv, $tag);
        return base64_encode($cipher_text . $tag);
    } catch (Exception $ex) {
        return json_encode(['Message' => $ex->getMessage()]);
    }
}

function gcmDecrypt($base64_text, $symmetric_key, $iv) {
	 try{
		 $encrypt_text = base64_decode($base64_text); // Convert the base64 encoded ciphertext to binary
		 $method = '';
		 if (strlen($symmetric_key) == 16) {
		 $method = 'aes-128-gcm';
		 } else if (strlen($symmetric_key) == 24) {
		 $method = 'aes-192-gcm';
		 } else if (strlen($symmetric_key) == 32) {
		 $method = 'aes-256-gcm';
		 }
		 $plain_text = openssl_decrypt(substr($encrypt_text, 0, -16), $method, $symmetric_key, OPENSSL_NO_PADDING, $iv, substr($encrypt_text, -16), '');
		 return $plain_text;
	 }catch(Exception $ex) {
	 	return json_encode(['Message'=> $ex->getMessage()]);
	 }
  }

function signData($data, $private_key) {
    openssl_sign($data, $signature, $private_key, OPENSSL_ALGO_SHA1);
    return base64_encode($signature);
}


function verifyData($data, $sign, $public_key){
        $signature = base64_decode($sign);
        $result = openssl_verify($data, $signature, $public_key, OPENSSL_ALGO_SHA1);
        return $result;
}


function rsaEncrypt($plain_text, $public_key) {
    try {
        openssl_public_encrypt($plain_text, $encrypted, $public_key, OPENSSL_PKCS1_PADDING);
        return base64_encode($encrypted);
    } catch (Exception $ex) {
        return json_encode(['rsaEncrypt Message' => $ex->getMessage()]);
    }
}

function rsaDecrypt($base64_text, $private_key) {
    try {
        $cipher_text = base64_decode($base64_text);
        openssl_private_decrypt($cipher_text, $decrypted, $private_key, OPENSSL_PKCS1_PADDING);
        return $decrypted;
    } catch (Exception $ex) {
        return json_encode(['rsaDecryption Message' => $ex->getMessage()]);
    }
}



    $partnerKey = "Y1RkR1ZuNV";  
    
    $myPubKey = file_get_contents('https://rafifintech.in/yesbank/keys/public.key');
    $yesBankPubKey = file_get_contents('https://rafifintech.in/yesbank/keys/bankPublic.key');
    $myPrivateKey = file_get_contents('https://rafifintech.in/yesbank/keys/private.key');
    
   
    $apiUrl = "https://api.uatyespayhub.in/services/seller/v2/ps";
    
    $plainBody = json_encode([
        "orderId" => "GRSC".rand(1111111,9999999),
        "actionName" => "PS_COLLECTION_REFUND",
        "partnerKey" => "Y1RkR1ZuNV",
        "p1" => "511200405406",
        "p2" => "117.00",
        "p3" => "test",
        "p4" => "ONLINE"
    ]);
    
    $request_iv = generateIv(16); 
    $secret_key = generateKey(32);
    
    

   $encBody = encryptRequest($partnerKey, $plainBody, $myPrivateKey, $yesBankPubKey, 'v2', $request_iv, $secret_key);

    $headers = [
        "Content-Type: application/json",
        "Accept: application/json",
        "token: {$encBody['requestToken']}",
        "partner: {$encBody['encryptedPartnerKey']}",
        "key: {$encBody['encryptedSecretKey']}",
        "iv: " . $encBody['plainRequestIv']
    ];
    
    $payload = json_encode([
        "body" => $encBody['encryptRequestBody']
    ]);
    
  

echo '<pre>';
print_r($apiUrl).'<br>';
print_r($plainBody);
print_r($headers);
print_r($payload);
echo '</pre>'; 


$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, $apiUrl);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_HEADER, true); 

$response = curl_exec($ch);
$headerSize = curl_getinfo($ch, CURLINFO_HEADER_SIZE);
$header = substr($response, 0, $headerSize);
$body = substr($response, $headerSize);
curl_close($ch);




$headerLines = explode("\r\n", $header);


$hash = $key = $iv = null;

// Loop through each header line
foreach ($headerLines as $line) {
    if (stripos($line, 'hash:') === 0) {
        $hash = trim(substr($line, 5));
    }
    if (stripos($line, 'key:') === 0) {
        $key = trim(substr($line, 4));
    }
    if (stripos($line, 'iv:') === 0) {
        $iv = trim(substr($line, 3));
    }
}


$headerData = [
    'key' => $key,
    'iv' => $iv,
    'hash' => $hash,
];

$res = json_decode($body);
    
/* echo $hash.'<br>';
 echo $iv.'<br>';
 echo $key.'<br>';
 echo $body.'<br>';
 echo $myPrivateKey.'<br>';
 echo $yesBankPubKey.'<br>';*/
 

    
    $decResponse = decryptResponse($hash, $iv,  $key, $res->body, $myPrivateKey, $yesBankPubKey, 'v2');
    print_r($body).'<br>';
    print_r($decResponse);
   
exit;

?>
