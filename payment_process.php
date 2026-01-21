<?php
include "db.php";

$code = $_GET['code'] ?? '';

if(!$code){
  die("Kod pesanan tidak sah");
}

// UPDATE STATUS BAYARAN
mysqli_query($conn,"
  UPDATE history
  SET payment_status='paid'
  WHERE order_code='$code'
");

// CLEAR CART
echo "
<script>
localStorage.removeItem('cart');
window.location='receipt.php?code=$code';
</script>
";
