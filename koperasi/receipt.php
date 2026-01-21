<?php
include "db.php";

$code = $_GET['code'] ?? '';

$q = mysqli_query($conn,"
  SELECT * FROM history
  WHERE order_code='$code' AND payment_status='paid'
");

$order = mysqli_fetch_assoc($q);
if(!$order) die("Resit tidak dijumpai");
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Resit Rasmi</title>

<style>
*{box-sizing:border-box}

body{
  margin:0;
  font-family:'Segoe UI',system-ui,-apple-system;
  background:
    linear-gradient(135deg,#4f46e5,#22c55e);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  padding:30px;
}

/* RESIT CARD */
.receipt{
  background:#fff;
  width:420px;
  border-radius:22px;
  padding:28px;
  box-shadow:0 25px 60px rgba(0,0,0,.25);
  position:relative;
  overflow:hidden;
}

/* TOP STRIP */
.receipt::before{
  content:"";
  position:absolute;
  top:0; left:0;
  width:100%;
  height:10px;
  background:linear-gradient(90deg,#4f46e5,#22c55e);
}

/* HEADER */
.header{
  text-align:center;
  margin-bottom:20px;
}
.header h2{
  margin:10px 0 4px;
}
.status{
  display:inline-block;
  background:#dcfce7;
  color:#166534;
  padding:6px 14px;
  border-radius:999px;
  font-size:13px;
  font-weight:600;
}

/* INFO */
.info{
  margin:18px 0;
  font-size:15px;
}
.info p{
  margin:8px 0;
  display:flex;
  justify-content:space-between;
}
.info span{
  color:#6b7280;
}

/* TOTAL */
.total{
  background:#f6f7fb;
  padding:14px;
  border-radius:14px;
  font-size:18px;
  font-weight:700;
  text-align:center;
  margin:18px 0;
}

/* QR */
.qr{
  text-align:center;
  margin:20px 0;
}
.qr img{
  width:200px;
  border-radius:12px;
}

/* FOOTER */
.footer{
  text-align:center;
  font-size:13px;
  color:#6b7280;
}
.small{
  font-size:12px;
  margin-top:6px;
}
</style>
</head>

<body>

<div class="receipt">

  <div class="header">
    <div class="status">✔ BAYARAN BERJAYA</div>
    <h2>🧾 Resit Rasmi</h2>
    <div class="small">E-Koperasi</div>
  </div>

  <div class="info">
    <p><span>Kod Pesanan</span><b><?= $order['order_code'] ?></b></p>
    <p><span>Nama</span><b><?= htmlspecialchars($order['nama']) ?></b></p>
    <p><span>Kaedah</span><b><?= htmlspecialchars($order['payment_method']) ?></b></p>
  </div>

  <div class="total">
    Jumlah Bayaran<br>
    RM <?= number_format($order['total'],2) ?>
  </div>

  <div class="qr">
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=<?= $order['order_code'] ?>">
    <div class="small">Tunjukkan QR ini kepada kaunter</div>
  </div>

  <div class="footer">
    Terima kasih atas pembelian anda 🙏<br>
    <span class="small">Resit ini sah tanpa tandatangan</span>
  </div>

</div>

</body>
</html>

