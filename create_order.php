<?php
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_test_xxxxx";       // apna key_id dalna
$keySecret = "your_secret_key"; // apna secret dalna

$api = new Api($keyId, $keySecret);
$amount = $_POST['amount'];

$order = $api->order->create([
  'receipt' => 'order_rcptid_11',
  'amount' => $amount,
  'currency' => 'INR'
]);

echo json_encode($order);