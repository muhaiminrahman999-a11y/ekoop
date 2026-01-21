<?php
include "db.php";

$order_code = $_POST['billExternalReferenceNo'];
$status     = $_POST['billpaymentStatus']; // 1 = berjaya

if ($status == "1") {
  mysqli_query($conn,"
    UPDATE history
    SET payment_status='paid'
    WHERE order_code='$order_code'
  ");
}
