<?php
include "db.php";

$order_saved = false;
$order_code = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama    = $_POST['nama'] ?? '';
  $telefon = $_POST['telefon'] ?? '';
  $method  = $_POST['payment'] ?? '';
  $cart    = json_decode($_POST['cart'] ?? '', true);

  if ($nama && $telefon && $method && is_array($cart) && count($cart) > 0) {

    $order_code = "ORD-" . strtoupper(substr(uniqid(), -6));
    $total = 0;

    foreach ($cart as $item) {
      $total += $item['price'] * $item['qty'];
    }

    mysqli_query($conn,"
      INSERT INTO history
      (order_code,nama,telefon,total,payment_method,payment_status)
      VALUES
      ('$order_code','$nama','$telefon','$total','$method','pending')
    ");

    $order_id = mysqli_insert_id($conn);

    foreach ($cart as $produk => $item) {
      mysqli_query($conn,"
        INSERT INTO history_items
        (order_id,produk,harga,qty)
        VALUES
        ('$order_id','$produk','".$item['price']."','".$item['qty']."')
      ");
    }

    $order_saved = true;
  }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Checkout</title>

<style>
*{box-sizing:border-box;font-family:Inter,Segoe UI,Arial,sans-serif;}

body{
  margin:0;
  background:linear-gradient(135deg,#eef2ff,#fdf2f8);
  min-height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
}

/* MAIN WRAP */
.wrap{
  width:920px;
  max-width:95%;
  display:grid;
  grid-template-columns:1.2fr 1fr;
  gap:30px;
}

/* LEFT PANEL (VIBE) */
.left{
  background:linear-gradient(160deg,#6366f1,#22c55e);
  border-radius:30px;
  padding:40px;
  color:white;
  position:relative;
  overflow:hidden;
}

.left h1{
  margin:0;
  font-size:38px;
  font-weight:900;
}

.left p{
  margin-top:12px;
  max-width:300px;
  opacity:.9;
}

.blob{
  position:absolute;
  width:220px;
  height:220px;
  border-radius:50%;
  background:rgba(255,255,255,.15);
  bottom:-60px;
  right:-60px;
}

/* RIGHT CARD */
.card{
  background:white;
  border-radius:28px;
  padding:30px;
  box-shadow:0 20px 40px rgba(0,0,0,.12);
}

/* STEP */
.step{
  display:flex;
  align-items:center;
  gap:12px;
  margin-bottom:20px;
}

.circle{
  width:36px;
  height:36px;
  border-radius:50%;
  background:#6366f1;
  color:white;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:800;
}

/* FORM */
input,select{
  width:100%;
  padding:14px;
  border-radius:14px;
  border:1.5px solid #e5e7eb;
  margin-top:12px;
  font-size:14px;
}

input:focus,select:focus{
  outline:none;
  border-color:#6366f1;
}

/* BUTTON */
button{
  width:100%;
  margin-top:22px;
  padding:15px;
  border:none;
  border-radius:999px;
  background:#22c55e;
  color:white;
  font-weight:900;
  font-size:15px;
  cursor:pointer;
  transition:.2s;
}

button:hover{
  background:#16a34a;
  transform:translateY(-2px);
}

/* RESULT */
.success{
  text-align:center;
}

.code{
  font-size:26px;
  font-weight:900;
  letter-spacing:1px;
  margin:12px 0;
  color:#6366f1;
}

.pay-btn{
  background:#6366f1;
}
.pay-btn:hover{background:#4f46e5;}
</style>
</head>

<body>

<div class="wrap">

<!-- LEFT -->
<div class="left">
  <h1>Checkout</h1>
  <p>Satu langkah terakhir sebelum barang sampai ke tangan anda.</p>
  <div class="blob"></div>
</div>

<!-- RIGHT -->
<div class="card">

<?php if(!$order_saved): ?>

  <div class="step">
    <div class="circle">1</div>
    <b>Maklumat Pelanggan</b>
  </div>

  <form method="POST" onsubmit="return submitOrder()">
    <input name="nama" placeholder="Nama penuh" required>
    <input name="telefon" placeholder="No telefon" required>

    <div class="step" style="margin-top:20px;">
      <div class="circle">2</div>
      <b>Kaedah Bayaran</b>
    </div>

    <select name="payment" required>
      <option value="">Pilih bayaran</option>
      <option>QR Pay</option>
      <option>E-Wallet</option>
      <option>Kad Debit / Kredit</option>
    </select>

    <input type="hidden" name="cart" id="cartData">
    <button>Teruskan</button>
  </form>

<?php else: ?>

  <div class="success">
    <h2>🎉 Pesanan Direkodkan</h2>
    <p>Kod pesanan anda</p>
    <div class="code"><?= $order_code ?></div>
    <button class="pay-btn" onclick="goPay()">Pergi ke Bayaran</button>
  </div>

<?php endif; ?>

</div>
</div>

<script>
function submitOrder(){
  let cart = JSON.parse(localStorage.getItem("cart")) || {};
  if(Object.keys(cart).length === 0){
    alert("Troli kosong");
    return false;
  }
  document.getElementById("cartData").value = JSON.stringify(cart);
  return true;
}

function goPay(){
  window.location="payment_process.php?code=<?= $order_code ?>";
}
</script>

</body>
</html>






