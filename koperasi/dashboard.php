<?php
session_start();
if (!isset($_SESSION['login'])) {
  header("Location: login.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Dashboard E-Koop</title>

<style>
*{
  box-sizing:border-box;
  font-family:Inter,Segoe UI,Arial,sans-serif;
}

body{
  margin:0;
  display:flex;
  color:#0f172a;

  /* ===== PREMIUM BACKGROUND ===== */
  background:
    radial-gradient(circle at 12% 18%, #6366f155, transparent 38%),
    radial-gradient(circle at 88% 22%, #22c55e35, transparent 40%),
    radial-gradient(circle at 50% 90%, #0ea5e935, transparent 45%),
    linear-gradient(180deg,#f8fafc,#eef2ff);
}

/* ===== SIDEBAR ===== */
.sidebar{
  width:240px;
  min-height:100vh;
  background:linear-gradient(160deg,#4f46e5,#6366f1);
  padding:28px 20px;
  color:white;
  display:flex;
  flex-direction:column;
  box-shadow:6px 0 30px rgba(0,0,0,.18);
}

.sidebar h2{
  margin:0 0 30px;
  font-size:24px;
  font-weight:900;
}

.sidebar a{
  padding:14px 16px;
  margin-bottom:10px;
  border-radius:16px;
  color:white;
  text-decoration:none;
  font-weight:600;
  opacity:.85;
  transition:.25s;
}

.sidebar a:hover{
  background:rgba(255,255,255,.2);
  transform:translateX(4px);
  opacity:1;
}

.sidebar a.active{
  background:rgba(255,255,255,.32);
  box-shadow:inset 0 0 0 1px rgba(255,255,255,.35);
  opacity:1;
}

.sidebar .logout{
  margin-top:auto;
  background:rgba(0,0,0,.25);
}

/* ===== MAIN ===== */
.main{
  flex:1;
  padding:44px;
  position:relative;
}

/* ===== WELCOME ===== */
.welcome{
  background:rgba(255,255,255,.9);
  backdrop-filter:blur(10px);
  border-radius:30px;
  padding:32px 36px;
  box-shadow:0 22px 55px rgba(0,0,0,.12);
  margin-bottom:36px;
}

.welcome h1{
  margin:0;
  font-size:32px;
  font-weight:900;
}

.welcome p{
  margin-top:6px;
  color:#64748b;
  font-size:15px;
}

/* ===== CARD GRID ===== */
.cards{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:28px;
}

/* ===== CARD ===== */
.card{
  background:rgba(255,255,255,.95);
  backdrop-filter:blur(6px);
  border-radius:28px;
  padding:26px;
  box-shadow:
    0 22px 55px rgba(0,0,0,.15),
    inset 0 1px 0 rgba(255,255,255,.7);
  transition:.35s;
  position:relative;
  overflow:hidden;
}

/* Accent line */
.card::before{
  content:"";
  position:absolute;
  top:0; left:0;
  width:100%;
  height:4px;
  background:linear-gradient(90deg,#6366f1,#22c55e);
  opacity:.85;
}

.card:hover{
  transform:translateY(-12px);
  box-shadow:0 32px 75px rgba(0,0,0,.2);
}

.card h3{
  margin:0;
  font-size:19px;
  font-weight:800;
}

.card p{
  margin-top:8px;
  color:#64748b;
  font-size:14px;
}

/* ICON */
.icon{
  font-size:30px;
  margin-bottom:14px;
}

/* LINK RESET */
.cards a{
  text-decoration:none;
  color:inherit;
}
</style>
</head>

<body>

<!-- SIDEBAR -->
<aside class="sidebar">
  <h2>E-Koop</h2>

  <a class="active">🏠 Dashboard</a>
  <a href="saham.php">💰 Saham & Anggota</a>
  <a>📘 Info Koperat</a>
  <a href="kedai.php">🛒 Kedai</a>
  <a href="logout.php" class="logout">🚪 Logout</a>
</aside>

<!-- MAIN -->
<main class="main">

  <div class="welcome">
    <h1>Selamat Datang 👋</h1>
    <p><?= htmlspecialchars($_SESSION['username']) ?></p>
  </div>

  <div class="cards">

    <a href="keanggotaan.php">
      <div class="card">
        <div class="icon">👥</div>
        <h3>Anggota</h3>
        <p>Urus maklumat ahli koperasi</p>
      </div>
    </a>

    <a href="saham.php">
      <div class="card">
        <div class="icon">💰</div>
        <h3>Saham</h3>
        <p>Status pelaburan & transaksi</p>
      </div>
    </a>

    <a href="kedai.php">
      <div class="card">
        <div class="icon">📦</div>
        <h3>Produk</h3>
        <p>Pengurusan kedai koperasi</p>
      </div>
    </a>

    <a href="kupon_user.php">
      <div class="card">
        <div class="icon">📊</div>
        <h3>KUPON</h3>
        <p>KUPON PROMOSI KOPERASI</p>
      </div>
    </a>

  </div>

</main>

</body>
</html>





