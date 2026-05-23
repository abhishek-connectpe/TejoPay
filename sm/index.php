<?php
require_once "EncryptDecryptService.php";

$partnerKey = "Y1RkR1ZuNV";
$sellerIdentifier = "RAFI001";
$actionName = "REGISTER_UPI_INTENT";
$orderId = uniqid("ORDER");
$amount = "100.00";
$expiryInMinutes = "10";
$version = "v2";

$bankPublicKey = file_get_contents("YBL_UAT_Public.pem");
$partnerPrivateKey = file_get_contents("partner_private.key");

$plainRequestBody = json_encode([
    "orderId" => $orderId,
    "partnerKey" => $partnerKey,
    "actionName" => $actionName,
    "p1" => $sellerIdentifier,
    "p2" => $amount,
    "p3" => $expiryInMinutes
]);

$encService = new EncryptDecryptService();
$encryptedData = $encService->encryptRequest($partnerKey, $plainRequestBody, $partnerPrivateKey, $bankPublicKey, $version);

$headers = [
    "Content-Type: application/json",
    "token: {$encryptedData['requestToken']}",
    "key: {$encryptedData['encryptedSecretKey']}",
    "partner: {$encryptedData['encryptedPartnerKey']}",
    "iv: {$encryptedData['plainRequestIv']}"
];

$url = "https://api.uatyespayhub.in/services/seller/v2/ps";

$encryptedBody = json_encode([
    "body" => $encryptedData['encryptRequestBody']
]);

$ch = curl_init($url);
curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode([
    "body" => $encryptedData['encryptRequestBody']
]));

$response = curl_exec($ch);
$httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

echo "HTTP Code: $httpCode<br>";
echo "Raw Encrypted Response:<br><pre>$response</pre>";

$logContent = "====== YES BANK API REQUEST ======\n"
    . "Request URL: $url\n"
    . "HTTP Code: $httpCode\n"
    . "Plain Body:\n$plainRequestBody\n\n"
    . "Encrypted Body:\n$encryptedBody\n\n"
    . "Headers:\n" . print_r($headers, true) . "\n"
    . "Encrypted Response:\n$response\n\n"
    . "==================================\n";

file_put_contents(__DIR__ . "yesbank.log", $logContent, FILE_APPEND);
?>
