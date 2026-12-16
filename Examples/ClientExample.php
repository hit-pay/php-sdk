<?php

require_once '../vendor/autoload.php';

$apiKey = 'YOUR_API_KEY';
$salt = 'YOUR_SALT';

$hitPayClient = new \HitPay\Client($apiKey, false);

try {
    $request = new \HitPay\Request\CreatePayment();

    $request->setAmount(66)
        ->setCurrency('SGD');
    $result = $hitPayClient->createPayment($request);

    print_r($result);

    $data = $hitPayClient->getPaymentStatus($result->getId());
    print_r($data);

    $data = $hitPayClient->deletePaymentRequest($data->getId());
    print_r($data);

} catch (\Exception $e) {
    print_r($e->getMessage());
}