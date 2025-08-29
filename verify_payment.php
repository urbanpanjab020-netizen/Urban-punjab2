<?php
require('razorpay-php/Razorpay.php');
use Razorpay\Api\Api;

$keyId = "rzp_test_xxxxx";
$keySecret = "your_secret_key";

$api = new Api($keyId, $keySecret);

$attributes = [
  'razorpay_order_id' => $_POST['razorpay_order_id'],
  'razorpay_payment_id' => $_POST['razorpay_payment_id'],
  'razorpay_signature' => $_POST['razorpay_signature']
];

try {
  $api->utility->verifyPaymentSignature($attributes);
  echo json_encode(["success" => true]);
} catch(Exception $e) {
  echo json_encode(["success" => false]);
}