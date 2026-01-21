<?php
session_start();
include "db.php";

/* =====================
   PROTECT PAGE
===================== */
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'user') {
  header("Location: login.php");
  exit;
}

$user_id = $_SESSION['user_id'] ?? 0;

/* =====================
   GET USER DATA
===================== */
$q = mysqli_query($conn,"
  SELECT *
  FROM users
  WHERE id='$user_id'
  LIMIT 1
");

$user = mysqli_fetch_assoc($q);

if (!$user) {
  die("Rekod ahli tidak dijumpai.");
}

/* =====================
   SAFE VARIABLES (ANTI WARNING)
===================== */
$nama          = $user['nama']          ?? 'Tidak ditetapkan';
$email         = $user['email']         ?? '-';
$ic            = $user['ic']            ?? '-';
$tahun_masuk   = $user['tahun_masuk']   ?? '-';
$tahun_semasa  = $user['tahun_semasa']  ?? '-';
$semester      = $user['semester']      ?? '-';
$gambar        = $user['gambar']        ?? '';
$sijil         = $user['sijil']         ?? '';
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Keanggotaan Pelajar</title>

<style>
:root{
  --primary:#4f46e5;
  --bg:#f6f7fb;
  --card:#ffffff;
}

body{
  margin:0;
  font-family:'Segoe UI',Arial;
  background:var(--bg);
}

.container{
  max-width:1000px;
  margin:auto;
  padding:40px 20px;
}

.card{
  background:var(--card);
  border-radius:20px;
  padding:30px;
  box-shadow:0 12px 30px rgba(0,0,0,.08);
}

/* PROFILE */
.profile{
  display:flex;
  gap:30px;
  align-items:center;
  margin-bottom:30px;
}

.avatar{
  width:140px;
  height:140px;
  border-radius:50%;
  background:#e5e7eb;
  overflow:hidden;
  display:flex;
  align-items:center;
  justify-content:center;
  font-size:40px;
  color:#9ca3af;
}

.avatar img{
  width:100%;
  height:100%;
  object-fit:cover;
}

.info h2{
  margin:0 0 5px;
}

.badge{
  display:inline-block;
  padding:6px 14px;
  border-radius:20px;
  font-size:13px;
  font-weight:600;
  background:#dcfce7;
  color:#166534;
}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:20px;
  margin-top:20px;
}

.box{
  background:#f9fafb;
  padding:18px;
  border-radius:14px;
}

.box b{
  display:block;
  font-size:13px;
  color:#6b7280;
  margin-bottom:6px;
}

/* CERT */
.cert{
  margin-top:40px;
}

.cert img{
  width:100%;
  max-width:300px;
  border-radius:10px;
  box-shadow:0 6px 15px rgba(0,0,0,.1);
}

.btn{
  margin-top:15px;
  display:inline-block;
  padding:10px 22px;
  background:var(--primary);
  color:#fff;
  border-radius:30px;
  text-decoration:none;
  font-weight:600;
}
</style>
</head>

<body>

<div class="container">
  <div class="card">

    <!-- PROFILE -->
    <div class="profile">
      <div class="avatar">
        <?php if(!empty($gambar)): ?>
          <img src="uploads/<?= htmlspecialchars($gambar) ?>">
        <?php else: ?>
          👤
        <?php endif; ?>
      </div>

      <div class="info">
        <h2><?= htmlspecialchars($nama) ?></h2>
        <div class="badge">Sijil Vokasional Malaysia (SVM)</div>
        <p><?= htmlspecialchars($email) ?></p>
      </div>
    </div>

    <!-- INFO -->
    <div class="grid">
      <div class="box">
        <b>No Kad Pengenalan</b>
        <?= htmlspecialchars($ic) ?>
      </div>

      <div class="box">
        <b>Tahun Masuk</b>
        <?= htmlspecialchars($tahun_masuk) ?>
      </div>

      <div class="box">
        <b>Tahun Semasa</b>
        Tahun <?= htmlspecialchars($tahun_semasa) ?>
      </div>

      <div class="box">
        <b>Semester</b>
        <?= htmlspecialchars($semester) ?> / 4
      </div>
    </div>

    <!-- CERT -->
    <div class="cert">
      <h3>📜 Pencapaian & Sijil</h3>

      <?php if(!empty($sijil)): ?>
        <img src="uploads/<?= htmlspecialchars($sijil) ?>">
        <br>
        <a class="btn" href="print_sijil.php" target="_blank">Cetak / PDF</a>
      <?php else: ?>
        <p>Belum ada sijil.</p>
      <?php endif; ?>
    </div>

  </div>
</div>

</body>
</html>
