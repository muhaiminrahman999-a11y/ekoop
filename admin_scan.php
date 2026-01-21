<?php
session_start();
include "db.php";

/* ADMIN SAHAJA */
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  die("Akses ditolak");
}

$code = $_GET['code'] ?? '';

if (!$code) {
  die("Kod order tidak sah");
}

/* CARI ORDER */
$q = mysqli_query($conn,
  "SELECT * FROM history WHERE order_code='$code'"
);

$order = mysqli_fetch_assoc($q);

if (!$order) {
  die("❌ Order tidak dijumpai");
}

/* JIKA BELUM DISAHKAN */
if (($order['status'] ?? 'pending') !== 'paid') {

  mysqli_query($conn,
    "UPDATE history SET status='paid' WHERE order_code='$code'"
  );

  $msg = "✅ ORDER BERJAYA DISAHKAN";

} else {
  $msg = "ℹ️ Order ini telah disahkan sebelum ini";
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Pengesahan QR</title>
<style>
body{
  font-family:'Segoe UI',Arial;
  background:#f6f7fb;
  display:flex;
  justify-content:center;
  align-items:center;
  height:100vh;
}
.box{
  background:#fff;
  padding:30px;
  border-radius:18px;
  text-align:center;
  max-width:420px;
}
.success{ color:#16a34a; font-weight:700; }
.info{ color:#2563eb; font-weight:600; }
.btn{
  display:inline-block;
  margin-top:20px;
  background:#4f46e5;
  color:#fff;
  padding:10px 18px;
  border-radius:25px;
  text-decoration:none;
}
</style>
</head>

<body>

<div class="box">
  <h2><?= $msg ?></h2>

  <p><b>Kod:</b> <?= $order['order_code'] ?></p>
  <p><b>Nama:</b> <?= $order['nama'] ?></p>
  <p><b>Jumlah:</b> RM <?= number_format($order['total'],2) ?></p>

  <a class="btn" href="admin_orders.php">⬅ Kembali ke Senarai</a>
</div>

</body>
</html>
