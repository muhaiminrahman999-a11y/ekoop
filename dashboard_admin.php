<?php
session_start();
if (
  empty($_SESSION['login']) ||
  $_SESSION['login'] !== true ||
  ($_SESSION['role'] ?? '') !== 'admin'
) {
  header("Location: login.php");
  exit;
}
$username = $_SESSION['username'] ?? 'Admin';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin Dashboard</title>

<style>
*{
  box-sizing:border-box;
  font-family:Poppins,Segoe UI,Arial,sans-serif;
}

body{
  margin:0;
  background:
    radial-gradient(circle at 15% 15%, #6366f140, transparent 35%),
    radial-gradient(circle at 85% 20%, #22c55e30, transparent 40%),
    linear-gradient(180deg,#f8fafc,#eef2ff);
  color:#111827;
}

/* WRAPPER */
.wrapper{
  max-width:1200px;
  margin:auto;
  padding:50px;
}

/* HERO */
.hero{
  background:rgba(255,255,255,.9);
  backdrop-filter:blur(10px);
  border-radius:28px;
  padding:34px 38px;
  box-shadow:0 30px 70px rgba(0,0,0,.12);
}
.hero h1{
  margin:0;
  font-size:38px;
  font-weight:800;
}
.hero p{
  margin:10px 0 0;
  color:#6b7280;
}

/* STATS */
.stats{
  display:flex;
  gap:14px;
  flex-wrap:wrap;
  margin-top:22px;
}
.stat{
  background:white;
  padding:10px 18px;
  border-radius:999px;
  font-size:13px;
  box-shadow:0 8px 20px rgba(0,0,0,.08);
}

/* QUICK ACTION */
.actions{
  margin:26px 0;
}
.actions a{
  margin-right:16px;
  font-weight:600;
  color:#4f46e5;
  text-decoration:none;
}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(250px,1fr));
  gap:26px;
  margin-top:26px;
}

/* ===== CARD (KECIL & SERAGAM) ===== */
.card{
  background:rgba(255,255,255,.95);
  backdrop-filter:blur(6px);
  border-radius:24px;
  padding:22px;
  box-shadow:0 20px 45px rgba(0,0,0,.14);
  transition:.3s;
  position:relative;
  overflow:hidden;

  /* SAIZ SERAGAM */
  height:170px;
  display:flex;
  flex-direction:column;
  justify-content:center;
}

.card::before{
  content:"";
  position:absolute;
  top:0;
  left:0;
  width:100%;
  height:4px;
  background:linear-gradient(90deg,#6366f1,#22c55e);
}

.card:hover{
  transform:translateY(-8px);
  box-shadow:0 28px 60px rgba(0,0,0,.18);
}

.card h3{
  margin:0;
  font-size:20px;
}

.card p{
  margin-top:8px;
  font-size:13px;
  color:#6b7280;
  line-height:1.4;
}

.card small{
  display:block;
  margin-top:10px;
  font-size:12px;
  color:#9ca3af;
}

/* NOTE */
.note{
  margin-top:45px;
  background:white;
  border-radius:20px;
  padding:22px 26px;
}
.note ul{
  margin:10px 0 0;
  padding-left:18px;
  color:#6b7280;
}

/* FOOT */
.footer{
  margin-top:28px;
  color:#6b7280;
  font-size:14px;
}

/* LINK */
a{color:inherit;text-decoration:none}
</style>
</head>

<body>

<div class="wrapper">

  <!-- HERO -->
  <div class="hero">
    <h1>Dashboard</h1>
    <p>Selamat datang, <strong><?= htmlspecialchars($username) ?></strong></p>
    <p style="font-size:14px">
      Hari ini: <?= date('d M Y') ?> • Sistem berjalan normal
    </p>

    <div class="stats">
      <div class="stat">📦 Produk: <b>128</b></div>
      <div class="stat">⚠️ Stok rendah: <b>7</b></div>
      <div class="stat">👥 Pengguna: <b>32</b></div>
      <div class="stat">🧾 Order hari ini: <b>14</b></div>
    </div>
  </div>

  <!-- ACTION -->
  <div class="actions">
    ➕ <a href="admin_produk_add.php">Tambah Produk</a>
    👥 <a href="admin_pelajar_add.php">Daftar Anggota</a>
    🧾 <a href="admin_orders.php">Semak Order</a>
  </div>

  <!-- MODULE -->
  <div class="grid">

    <a href="admin_produk.php">
      <div class="card">
        <h3>📦 Produk</h3>
        <p>Urus katalog dan stok produk.</p>
        <small>Kemaskini inventori</small>
      </div>
    </a>

    <a href="admin_saham.php">
      <div class="card">
        <h3>💰 Saham</h3>
        <p>Pantau pelaburan & stok.</p>
        <small>7 item hampir habis</small>
      </div>
    </a>

    <a href="admin_pelajar.php">
      <div class="card">
        <h3>👥 Anggota</h3>
        <p>Urus pengguna sistem.</p>
        <small>32 pengguna aktif</small>
      </div>
    </a>

    <a href="admin_orders.php">
      <div class="card">
        <h3>🧾 Order</h3>
        <p>Semak transaksi masuk.</p>
        <small>14 order hari ini</small>
      </div>
    </a>

    <a href="admin_kupon.php">
      <div class="card">
        <h3>🎟 Kupon</h3>
        <p>Pengurusan promosi.</p>
        <small>Tambah kupon baharu</small>
      </div>
    </a>

  </div>

  <!-- NOTE -->
  <div class="note">
    <strong>📝 Nota Sistem</strong>
    <ul>
      <li>Kemaskini stok setiap hari</li>
      <li>Sahkan order sebelum tamat waktu bekerja</li>
      <li>Pengguna baharu perlukan kelulusan admin</li>
    </ul>
  </div>

  <div class="footer">
    ⏰ Kemaskini terakhir: Hari ini • Status keselamatan: Normal
  </div>

</div>

</body>
</html>



