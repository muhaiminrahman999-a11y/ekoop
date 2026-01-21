<?php
session_start();

/* DATA PRODUK */
$produk = [
  1 => ["nama"=>"Roti","harga"=>2.00],
  2 => ["nama"=>"Coklat","harga"=>2.50],
  3 => ["nama"=>"Biskut","harga"=>1.80],
];

/* UPDATE KUANTITI */
if (isset($_POST['update'])) {
  foreach ($_POST['qty'] as $id=>$qty) {
    if ($qty <= 0) {
      unset($_SESSION['cart'][$id]);
    } else {
      $_SESSION['cart'][$id] = $qty;
    }
  }
}

/* KOSONGKAN TROLI */
if (isset($_GET['clear'])) {
  unset($_SESSION['cart']);
}

/* CHECKOUT (DUMMY) */
if (isset($_POST['checkout'])) {
  unset($_SESSION['cart']);
  $msg = "✅ Checkout berjaya (contoh sahaja)";
}

$cart = $_SESSION['cart'] ?? [];
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Troli</title>
<style>
body{font-family:Segoe UI;background:#f6f7fb;padding:30px;}
table{width:100%;background:#fff;border-radius:12px;border-collapse:collapse;}
th,td{padding:14px;}
th{background:#eef2ff;}
input{width:60px;padding:6px;}
button,a.btn{padding:8px 14px;border-radius:20px;border:none;background:#4f46e5;color:#fff;text-decoration:none;}
.red{background:#dc2626;}
.green{background:#22c55e;}
</style>
</head>
<body>

<h2>🧺 Troli Anda</h2>

<?php if (!empty($msg)) echo "<p>$msg</p>"; ?>

<?php if (!$cart): ?>
<p>Troli kosong</p>
<a href="kedai.php">← Kembali ke Kedai</a>
<?php exit; endif; ?>

<form method="POST">
<table>
<tr>
  <th>Produk</th>
  <th>Harga</th>
  <th>Kuantiti</th>
  <th>Jumlah</th>
</tr>

<?php
$total = 0;
foreach ($cart as $id=>$qty):
  $p = $produk[$id];
  $sub = $p['harga'] * $qty;
  $total += $sub;
?>
<tr>
  <td><?= $p['nama'] ?></td>
  <td>RM <?= number_format($p['harga'],2) ?></td>
  <td>
    <input type="number" name="qty[<?= $id ?>]" value="<?= $qty ?>">
  </td>
  <td>RM <?= number_format($sub,2) ?></td>
</tr>
<?php endforeach; ?>

<tr>
  <th colspan="3">Jumlah Keseluruhan</th>
  <th>RM <?= number_format($total,2) ?></th>
</tr>
</table>

<br>
<button name="update">Kemaskini Troli</button>
<button name="checkout" class="green">Checkout</button>
<a href="?clear=1" class="btn red">Kosongkan</a>
</form>

<br>
<a href="kedai.php">← Terus Beli</a>

</body>
</html>

