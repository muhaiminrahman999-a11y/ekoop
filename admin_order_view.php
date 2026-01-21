<?php
session_start();
include "db.php";

if (!isset($_SESSION['login']) || ($_SESSION['role'] ?? '') !== 'admin') {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'] ?? 0;

$q = mysqli_query($conn,"SELECT * FROM history WHERE id='$id'");
$data = mysqli_fetch_assoc($q);
if(!$data) die("Order tidak dijumpai");

$items = mysqli_query($conn,
  "SELECT * FROM history_items WHERE order_id='$id'"
);

if(isset($_POST['confirm'])){
  mysqli_query($conn,
    "UPDATE history SET payment_status='paid' WHERE id='$id'"
  );
  header("Location: admin_orders.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Detail Order</title>

<style>
*{box-sizing:border-box;font-family:Inter,Segoe UI,Arial,sans-serif}

body{
  margin:0;
  background:#f4f6fb;
  padding:40px;
  color:#0f172a;
}

/* ===== CONTAINER ===== */
.wrap{
  max-width:480px;   /* <<< PADAT */
  margin:auto;
}

/* ===== CARD ===== */
.card{
  background:#fff;
  border-radius:14px;
  padding:22px;
  box-shadow:0 12px 28px rgba(0,0,0,.08);
}

/* ===== HEADER ===== */
.top{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:16px;
}
.top h2{
  margin:0;
  font-size:18px;
}

/* STATUS */
.status{
  font-size:11px;
  font-weight:700;
  padding:6px 10px;
  border-radius:999px;
}
.pending{
  background:#fff7ed;
  color:#c2410c;
}
.paid{
  background:#ecfdf5;
  color:#065f46;
}

/* ===== INFO GRID ===== */
.info{
  display:grid;
  grid-template-columns:1fr 1fr;
  gap:12px;
  margin-bottom:18px;
}
.info div{
  background:#f8fafc;
  padding:10px 12px;
  border-radius:10px;
}
.info small{
  display:block;
  font-size:11px;
  color:#64748b;
}
.info b{
  font-size:13px;
}

/* ===== TABLE ===== */
table{
  width:100%;
  border-collapse:collapse;
  font-size:13px;
}
th{
  text-align:left;
  color:#64748b;
  font-weight:600;
  padding-bottom:8px;
}
td{
  padding:8px 0;
  border-bottom:1px dashed #e5e7eb;
}

/* ===== TOTAL ===== */
.total{
  display:flex;
  justify-content:space-between;
  margin-top:14px;
  font-weight:800;
  font-size:14px;
}

/* ===== ACTION ===== */
.actions{
  margin-top:20px;
}
button{
  width:100%;
  padding:12px;
  border:none;
  border-radius:10px;
  font-weight:700;
  cursor:pointer;
}
.confirm{
  background:#16a34a;
  color:white;
}
.back{
  margin-top:8px;
  background:#e5e7eb;
}
.note{
  text-align:center;
  margin-top:12px;
  font-size:13px;
  color:#16a34a;
}
</style>
</head>

<body>

<div class="wrap">
  <div class="card">

    <div class="top">
      <h2>🧾 Order #<?= htmlspecialchars($data['order_code']) ?></h2>
      <span class="status <?= ($data['payment_status'] ?? 'pending')==='paid'?'paid':'pending' ?>">
        <?= ($data['payment_status'] ?? 'pending')==='paid'
          ? 'DISAHKAN'
          : 'BELUM SAHKAN' ?>
      </span>
    </div>

    <div class="info">
      <div>
        <small>Nama</small>
        <b><?= htmlspecialchars($data['nama']) ?></b>
      </div>
      <div>
        <small>Telefon</small>
        <b><?= htmlspecialchars($data['telefon']) ?></b>
      </div>
      <div>
        <small>Bayaran</small>
        <b><?= htmlspecialchars($data['payment_method']) ?></b>
      </div>
      <div>
        <small>Jumlah</small>
        <b>RM <?= number_format($data['total'],2) ?></b>
      </div>
    </div>

    <table>
      <tr>
        <th>Produk</th>
        <th>Harga</th>
        <th>Qty</th>
      </tr>

      <?php while($i=mysqli_fetch_assoc($items)): ?>
      <tr>
        <td><?= htmlspecialchars($i['produk']) ?></td>
        <td>RM <?= number_format($i['harga'],2) ?></td>
        <td><?= $i['qty'] ?></td>
      </tr>
      <?php endwhile; ?>
    </table>

    <div class="total">
      <span>Total</span>
      <span>RM <?= number_format($data['total'],2) ?></span>
    </div>

    <div class="actions">
      <?php if(($data['payment_status'] ?? 'pending')!=='paid'): ?>
        <form method="POST">
          <button class="confirm" name="confirm">Sahkan Order</button>
        </form>
      <?php else: ?>
        <div class="note">✔ Order telah disahkan</div>
      <?php endif; ?>

      <a href="admin_orders.php">
        <button class="back">Kembali</button>
      </a>
    </div>

  </div>
</div>

</body>
</html>
