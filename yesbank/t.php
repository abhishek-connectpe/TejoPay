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
    
   
    
 // $decResponse = decryptResponse($hash, $iv,  $key, $res->body, $myPrivateKey, $yesBankPubKey, 'v2');
 
 
 $decResponse = decryptResponse("kVw2colatoUklZDmtFeUrHI70FO\/orImnk9iYdb7kOAQd5wq4lUMQx\/bN\/QBPg\/4yO8S5ZnDEw6HaFRzRPvPruuyBSM94T+eRhATzf\/LGOwTXQkY7RB4SqnWIpZbyuHlimMbNwNGyR+BjcRc6cAkJxge4qSqvLVfomonne7bGFWr3JlY0YtbH7DhCtj6U3G86dlgu0YeWqgMFbhKZYrE9RZzLxkpPAEZWQjwoP4IPryaT1NJ0bBx6BcyIEdr9G4C3DrVrgmILrdkRKWpDj513FsqDz6KrcrJ6TlvV45SGe6JwK0f38+DoONML5eDWpvzI8ulN9FRQ6mqblU89D+ZoQ==", "Candy3sKvnh3SMcR", "NwKY52dXmTkQ6aaDV6x18Jkjc895hN82iky6SrUlFLX86BpVbR8\/9LXlVbVbeA+chiP6eIcPPSxPuzuBJwzabkgd5Z5dIp9E4oAbkt1mL6PMZZVPRGRlpFPgp3SnynRXUK5aU4x0C+FkjI57EG866REN+SuGu7isf3xliLNr8Ct7OLdhQFOZVkFMGkg4Z4dYt0W7RKAVn8JkKBjd\/r7eEXi4S\/9kJBOlhqfq3z87aVlxC4qbFXIJ9Wp\/aLcv402xmDlIvbLAeN6mdoIg0xN62GdywzfxrmrfxAI5tjxzdSeFy4708icJT4j77q1VXK2hSNXJHzN1LOby1SN34NFaHQ==", "zmqhvVakhSMGDb9lpPfXrB+Y38KrZu9LNQuRWWzHpmyUqif\/RA\/8wz2SZyEHiBUMVuT6WOYlswELaPmruFX5u77HRuXuBrBcLP898\/x2JNIg5TtzVlteeh68VoWTiTQ4wP8\/DEUFXNOPF5iwTtN74SgYR4v8GdQQ\/leJE6tGLHyGiJKd7ZzLWq7D2Px7Yw9BItYcKBXg0mIWnQGK02biQO394sxsk7JA40KYdl1lh5onu4CS8qj2ij25RVQa4aOx2umz+MV4vTBsNd0Ra8+Qwq23v1RdZHp42hMZ7O37i3AL7OK2V4XRm73E2R0B\/x+\/wQ4E3OCZ+akvU1agQnp3ovVCjIozNjsH+InTo5h2OyJ15gfERKsMKLZBFWQSGs3Y0CVnbG1hEOYDN+7C66egAYewUU4fTwDHp43oR0j2XR8BvoaW5AwQfQHma7tjkBuj8OoljLnyQKu5M0IBXmbFRp1lyV0SzMxVW4kjkVavmeOiJrsF0l5jIS9LtXkJ3wSmN38F\/izXK4A5GKgwAYjCfDCawCIJlfvops4z7esD3YGwC96j7OIrAZjUisAOdKpqqpiRJgHDpYBKiW0=", $myPrivateKey, $yesBankPubKey, 'v2');
 
 
 // $decResponse = decryptResponse("MVCrCYchux+Ny40R\/m12jKQlTbk4tJp7oKKi4MgNFv6QJyhNQ9NAkY3u56As4mDM+oxn4XWLu8TzxRDw5BG9lzCQZJWBu76zswSwJm3FZjOrKrLbZR\/OZtk56LLoriM9ceJ3gh28\/wdEMSRqKOLroHcnOlvC+Ia4tYTw6xkkrI1SjGMXcjno1LcCfO+og463CBMcUDxr7tUiB4yvgaMS7fGnH0fSOz5ChLaoKufPej+emPmM18O9op9\/s61vQ0wpWd9BKqNutfi2PuOKnkxlleb24MxCxbs6xZSl7eJa+69t+ZpvHKYdqpR2EscarNJVKV+HMfo2\/E2Y2Sfo7sycmA==", "3233403012681385",  "Vhs2ZJRIB5Iq9eEKpYh0x5E5IiF5kv5yYLoGObogwG+yO\/Zl9peiBD0dLICeKfPiFdgWYJRpLj9tUrHf9vZzNU1NUCdSvb+20WV8HA7WKZUqY2eVVlWHkA48Rl6RMST3R37TjPd27l9Vr32xFv03Ts5nMnw2n9pGJGoxb6JFIsi3lPf2b\/i5SqYVLoM9MkTIAAlfmZqgSs8fm56LxkbuYUbu\/rGQQ\/mtISR1HaGeFgsm2DFmL3gqwBNoNNSdqHVjbuk1IkvzX\/OI6c0J0XHYVW+xMUh5zmIhU\/4kQJs8sPuGwfc+XSIqM6hi5hGKCMJqVmWxDsoznFqOCwmvSRMFNA==", "N6bkP4Mq8zMQinFiD\/MZGGGgmRbMEXefy+n15IEhN2vMMb+51nf6vEpGutygJ\/Lte\/atdOEUk7nC0utqeXvd+Vwv8PbwnFOphvCfuApdOBgzQDUMU7Sq4TU4OVV108ttOiyPjjD4cw47PdBuqkG91CR3hJK1N7AYOfsW\/JZzy3OjP7516UBZNT5N27FbMkUpaEZjmZm5WzsCTwX3z4RSPrzn9abvWtebEEwm0kH+7GIryCCvHsqDIaMgamNUxKmYkUNvMqiG2BegiHPAro937C09pQ7A4EOv0OLzrcZkXl2SR1BasFzYrwmUGuZfPjKFnVG8OOV4Sf35j7BRxKqJSidT3AXzjE3CpcJof61fd0ecXJJaTKjynqiHPm+u5Kjue98NKCHy3Fp5IbacUqCWKZ0M1MfO\/3aASslZnqSSkopH8hk\/o97ng4Et1qsJAFzvNqRBV+c3bFwY7IWNTOdY4wIf7bwdhibd1dtsdCIMuVKeTozY91ATXDRaTRxNrsiWTorVCeCNCPO3MmlxdJPhnRce\/BAOzf+aYEsaN31WjjC542KnjVjNSqc\/aGEL5XKMP6D8s1E\/Jugx59\/QMxlRhoy5CvFm+HbqlemgtSdBCQNrTf8nhuH72ckGqehzhjVmlSGhU+YR83kAqZotI7aifT6Y7SBUDg65rZaiQ9UlxNYTuaFDfU8G1YVe+CLrCkTuhb0S+Ms6lJghA89VgJq0WvgCXrqoJQnl", $myPrivateKey, $yesBankPubKey, 'v2');
 
 
  

    
   // $decResponse = decryptResponse("EvfyN2b6sA2D8wqEPlDlAIJBASYYXzQ3Bi7nnOQMHHYvA62ynPvrHUbaResX1C5CROb2UlV0Rj51E2cOt4E1CAM3zY2beUKZqQETmsW4F+\/+MYXdxXnrvYwXkCdSspzOnNzjZItDG03no2nCIrTuvuHhmcmnq9j+qA9kr3LV0z5M7xkF1xaa\/NX5EHo9uD0JD3YRL6iINhcHxjnrghiYfRP9ltCRVX33Ey7FMjzutrn57zFG4YmL7H+8ejMeSfNzHhv3nwN+IdbXI6SMN+w8S52Lf\/62zgdyCi9AKpLb\/SEWlRjVmcUwjwDCWW0KEHN2ItDuMhTA4294l9bBu7DQtQ==", "9121280065187939",  "ICbyORSwHxnYpLwF1XMtkkkonUE4FfVVF1F0JgUHUDeOoD+KA+c1pzKsILwVWNKYVsHjQOyOBxOcuGIh9I4ypAE76S75blTos50N40VhRvD780+z4zs8khAU1SnEGJI0Rrh1NNRjuXhRGrtgwpfOemsR9Izw4Ku3zYzY3qFGY\/1dZ1s1cs04ZsmjMhfMgl47VnDC7Y8IYd+GLYt\/QLulVSbzWqP0FttyUkv4tCXqAS\/P4ZCQ8XY9eAWQVYk800XnY6h\/zEgDey+M15zVKR9c52yifHQqqpMASmr38uXC5aP\/UPXwdq2XmRyBzF6Vn1nxPTaGHcn4jI1y8P5lIZ01UA==", "LkC+gHsJ3cwGIa2hZ48eswMFOlTXgFHtr565cZRq7eqsrqwhvkuXmVRIDpWK29AOCQxKtZEArAvIKH5bVZTn5cBBBVEu03+5k3DJuPL3DjCu6kDYmF1hAZ1VINqtuK9R2w\/HAlX2HdEdz4Xrn6vvCRJ5w+booTu25LVseiuDcc\/LH6T7Ui0wP5TaXc7AL4pV8oq+5VmByvNWbDAShlR27dM6uiG7cXQqgAtPZHqb9KMXYfreQo8YPHjXQdvs\/h7q5ImwgfxOHruHRw0Qcf\/iDyZpzjVlaa4BIx13k68vfRlyF8araeE1Iv8k8SSflEJK14ONw4Gfbji1Ud1A0XNTbPuGx4UmsWHpuqfBP3zjlyKXf5\/LmgPNY2uxjtbKI08fdy7Yn4\/1jFFIJd5wbJgwT0PdRKUm1YMYI\/Z5H69QMc82R2vPo8xVBbrYRU970E0bOA3FwULKwPNxXOGk2NYsxMc7PpZgj4soLNpvVNo4ZKoT+wtKH0d0DFczOdHhv3ERG+GgiluEVgWJIDPlxutPNEZHTDMWREetO9Dwdi6fxJKEsZAsy5L\/5KRAkpbmTZbPuy7S1GtbeiUJm\/qUiJ5p+WnFzrlN71Jph5F9Stl42\/DVm4ULiESF7TnXKIPQfudqqpTBCItL38AfbH1\/AKpu6wa\/HU31X8m2JfxEH05PF5uxIjRiE9jnIv7PkcslhSY3Bhx+G7AEgEvlwCMeNftW87ZL4F851iMB", $myPrivateKey, $yesBankPubKey, 'v2');
    //print_r($body).'<br>';
    print_r($decResponse);
   
exit;

?>
