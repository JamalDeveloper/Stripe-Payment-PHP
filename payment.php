<?php

require "vendor/autoload.php";

\Stripe\Stripe::setApiKey('sk_test_*********************');

header('Content-Type: application/json');
$amount = isset($_POST['amount']) ? (int) $_POST['amount'] : 0;


$paymentIntent = \Stripe\PaymentIntent::create( [
    'amount' => $amount * 100,
    'currency' => 'usd',
    'payment_method' => $_POST['payment_method'],
    'confirm' => true,
    'capture_method' => 'automatic',
    'automatic_payment_methods' => [
        'enabled' => true,
        'allow_redirects' => 'never',
    ],

]);

if ($paymentIntent->status == 'succeeded') {
    echo json_encode([
        'status' => 'success',
        'client_secret' => $paymentIntent->client_secret,
        'message' => 'Payment successful'
    ]);
} else {
    echo json_encode([
        'status' => 'failed',
        'message' => 'Payment failed'
    ]);
}


?>