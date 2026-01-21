<?php
include "db.php";

$order_code = $_GET['billExternalReferenceNo'];

$order = mysqli_fetch_assoc(
  mysqli_query($conn,"SELECT * FROM history WHERE order_code='$order_code'")
);

if ($order['payment_status'] !== 'paid') {
  echo "<h2>⏳ Bayaran belum berjaya</h2>";
  exit;
}
?>

<h2>✅ Bayaran Disahkan</h2>
<p>Kod Order: <?= $order_code ?></p>

<img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= $order_code ?>">

<p>Tunjuk QR ini di kaunter</p>
