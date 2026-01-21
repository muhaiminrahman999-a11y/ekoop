<?php
include "db.php";

$order_code = $_GET['order'];

$order = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM history WHERE order_code='$order_code'")
);

$secretKey = "SECRET_KEY_KAU";
$category  = "CATEGORY_CODE_KAU";

$data = [
  'userSecretKey' => $secretKey,
  'categoryCode'  => $category,
  'billName'      => "Order $order_code",
  'billDescription'=> "Pembelian Kedai Koperasi",
  'billAmount'    => $order['total'] * 100,
  'billExternalReferenceNo' => $order_code,
  'billTo'        => $order['nama'],
  'billEmail'     => 'test@email.com',
  'billPhone'     => $order['telefon'],
  'billReturnUrl' => "http://localhost/auth/payment_return.php",
  'billCallbackUrl'=> "http://localhost/auth/payment_callback.php"
];

$ch = curl_init();
curl_setopt($ch, CURLOPT_URL,"https://toyyibpay.com/index.php/api/createBill");
curl_setopt($ch, CURLOPT_POST, 1);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
$response = curl_exec($ch);
curl_close($ch);

$res = json_decode($response, true);

header("Location: https://toyyibpay.com/".$res[0]['BillCode']);
exit;
