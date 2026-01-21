<?php
include "db.php";
$produk = mysqli_query($conn,"
  SELECT * FROM produk 
  WHERE status='available' AND stok > 0
  ORDER BY id DESC
");
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Kedai Koperasi</title>

<style>
*{box-sizing:border-box;font-family:Inter,Segoe UI,Arial,sans-serif}

body{
  margin:0;
  background:#f8fafc;
  color:#0f172a;
}

/* ===== HEADER ===== */
header{
  position:sticky;
  top:0;
  height:72px;
  background:white;
  display:flex;
  align-items:center;
  justify-content:space-between;
  padding:0 28px;
  box-shadow:0 6px 20px rgba(0,0,0,.06);
  z-index:50;
}

header h1{
  margin:0;
  font-size:20px;
  font-weight:900;
}

/* ===== GRID WRAP ===== */
.wrapper{
  max-width:1100px;
  margin:60px auto 140px;
  padding:0 28px;
}

/* ===== GRID ===== */
.shop{
  display:grid;
  grid-template-columns:repeat(auto-fill,minmax(220px,1fr));
  gap:26px;
}

/* ===== CARD ===== */
.card{
  background:white;
  border-radius:26px;
  padding:16px;
  box-shadow:0 14px 32px rgba(0,0,0,.08);
  transition:.25s;
}

.card:hover{
  transform:translateY(-6px);
}

.card img{
  width:100%;
  height:160px;
  object-fit:contain;
  background:#f1f5f9;
  border-radius:18px;
}

.card h3{
  margin:14px 0 6px;
  font-size:16px;
  font-weight:900;
}

.price{
  color:#2563eb;
  font-weight:900;
  font-size:15px;
  margin-bottom:12px;
}

/* ===== BUTTON ===== */
.card button{
  width:100%;
  padding:14px;
  border:none;
  border-radius:999px;
  background:#2563eb;
  color:white;
  font-weight:900;
  cursor:pointer;
  transition:.2s;
}

.card button:hover{
  background:#1e40af;
}

/* ===== FLOATING CART (BIRU KEKAL) ===== */
.cart-float{
  position:fixed;
  bottom:28px;
  right:28px;
  background:#2563eb;
  color:white;
  padding:16px 22px;
  border-radius:999px;
  font-weight:900;
  display:flex;
  align-items:center;
  gap:10px;
  box-shadow:0 18px 40px rgba(37,99,235,.45);
  cursor:pointer;
  z-index:100;
}

.cart-count{
  background:white;
  color:#2563eb;
  min-width:28px;
  height:28px;
  border-radius:50%;
  display:flex;
  align-items:center;
  justify-content:center;
  font-weight:900;
}

/* ===== CART MODAL ===== */
.cart-modal{
  position:fixed;
  inset:0;
  background:rgba(0,0,0,.45);
  display:none;
  justify-content:center;
  align-items:center;
  z-index:200;
}

.cart-box{
  background:white;
  width:360px;
  border-radius:26px;
  padding:22px;
}

.cart-item{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin:8px 0;
}

.qty{
  background:#e5e7eb;
  border:none;
  border-radius:8px;
  padding:4px 8px;
  font-weight:700;
}

.remove{
  background:#ef4444;
  color:white;
  border:none;
  border-radius:8px;
  padding:4px 8px;
}

.action{
  width:100%;
  padding:14px;
  border:none;
  border-radius:999px;
  font-weight:900;
  margin-top:10px;
}

.checkout{background:#22c55e;color:white}
.close{background:#0f172a;color:white}
</style>
</head>

<body>

<header>
  <h1>🛒 Kedai Koperasi</h1>
</header>

<div class="wrapper">
  <div class="shop">
  <?php while($p = mysqli_fetch_assoc($produk)): ?>
    <div class="card">
      <img src="image/<?= $p['gambar'] ?>">
      <h3><?= $p['nama'] ?></h3>
      <div class="price">RM <?= number_format($p['harga'],2) ?></div>
      <button onclick="addToCart('<?= $p['nama'] ?>',<?= $p['harga'] ?>)">
        Tambah ke Beg 🛍️
      </button>
    </div>
  <?php endwhile; ?>
  </div>
</div>

<!-- FLOATING CART -->
<div class="cart-float" onclick="openCart()">
  🧺 Beg Belian
  <div class="cart-count" id="cartCount">0</div>
</div>

<!-- CART MODAL -->
<div class="cart-modal" id="cartModal">
  <div class="cart-box">
    <h3>Beg Belian</h3>
    <div id="cartList"></div>
    <b>Jumlah: RM <span id="cartTotal">0.00</span></b>
    <button class="action checkout" onclick="goCheckout()">Checkout</button>
    <button class="action close" onclick="closeCart()">Tutup</button>
  </div>
</div>

<script>
let cart = JSON.parse(localStorage.getItem("cart")) || {};

function addToCart(n,p){
  cart[n] ? cart[n].qty++ : cart[n]={price:p,qty:1};
  save();
}

function save(){
  localStorage.setItem("cart",JSON.stringify(cart));
  updateCount();
}

function updateCount(){
  let t=0;
  for(let i in cart) t+=cart[i].qty;
  cartCount.innerText=t;
}

function openCart(){
  let h="",t=0;
  for(let i in cart){
    let s=cart[i].price*cart[i].qty;
    t+=s;
    h+=`
      <div class="cart-item">
        <span>${i}</span>
        <span>
          <button class="qty" onclick="changeQty('${i}',-1)">−</button>
          ${cart[i].qty}
          <button class="qty" onclick="changeQty('${i}',1)">+</button>
          RM ${s.toFixed(2)}
          <button class="remove" onclick="removeItem('${i}')">✕</button>
        </span>
      </div>`;
  }
  cartList.innerHTML=h||"Beg kosong";
  cartTotal.innerText=t.toFixed(2);
  cartModal.style.display="flex";
}

function changeQty(n,q){
  cart[n].qty+=q;
  if(cart[n].qty<=0) delete cart[n];
  save(); openCart();
}

function removeItem(n){
  delete cart[n]; save(); openCart();
}

function closeCart(){cartModal.style.display="none";}
function goCheckout(){window.location="checkout.php";}

updateCount();
</script>

</body>
</html>

