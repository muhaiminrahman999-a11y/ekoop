<?php
include "db.php";

$error = "";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {

  $nama   = mysqli_real_escape_string($conn, $_POST['nama']);
  $ic     = mysqli_real_escape_string($conn, $_POST['ic']);
  $email  = mysqli_real_escape_string($conn, $_POST['email']);
  $pass   = $_POST['password'];
  $tahun  = $_POST['tahun_masuk'];

  if (!$nama || !$ic || !$email || !$pass || !$tahun) {
    $error = "Sila lengkapkan semua maklumat";
  } else {

    // SEMAK DUPLICATE
    $check = mysqli_query($conn,"
      SELECT id FROM users
      WHERE email='$email' OR no_ic='$ic'
    ");

    if (mysqli_num_rows($check) > 0) {
      $error = "Email atau No IC telah digunakan";
    } else {

      $password = password_hash($pass, PASSWORD_DEFAULT);

      // LOGIK SVM
      $tahun_masuk = date("Y");           // contoh 2026
      $tahun_semasa = (int)$tahun;        // 1 atau 2
      $semester = ($tahun_semasa == 1) ? 1 : 3;

      mysqli_query($conn,"
        INSERT INTO users
        (username,no_ic,email,password,role,
         tahun_masuk,tahun_semasa,semester,status_pengajian)
        VALUES
        ('$nama','$ic','$email','$password','user',
         '$tahun_masuk','$tahun_semasa','$semester','SVM')
      ");

      header("Location: login.php");
      exit;
    }
  }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Pendaftaran Pelajar • SVM</title>

<style>
*{box-sizing:border-box;}

body{
  margin:0;
  min-height:100vh;
  font-family:'Segoe UI',Arial;
  background:linear-gradient(135deg,#4f46e5,#6366f1);
  display:flex;
  justify-content:center;
  align-items:center;
}

.card{
  width:420px;
  background:#fff;
  border-radius:20px;
  padding:35px 32px;
  box-shadow:0 20px 50px rgba(0,0,0,.25);
}

.card h1{
  margin:0 0 6px;
  font-size:22px;
}

.card p{
  margin:0 0 25px;
  color:#555;
  font-size:14px;
}

.input-group{
  margin-bottom:16px;
}

.input-group label{
  font-size:13px;
  font-weight:600;
  color:#444;
}

.input-group input,
.input-group select{
  width:100%;
  margin-top:6px;
  padding:12px 14px;
  border-radius:10px;
  border:1px solid #ddd;
  font-size:14px;
}

.btn{
  width:100%;
  margin-top:10px;
  padding:14px;
  border:none;
  border-radius:30px;
  background:#22c55e;
  color:#fff;
  font-weight:700;
  font-size:15px;
  cursor:pointer;
}

.error{
  background:#fee2e2;
  color:#991b1b;
  padding:10px;
  border-radius:10px;
  font-size:13px;
  margin-bottom:15px;
}

.footer{
  text-align:center;
  margin-top:18px;
  font-size:13px;
}

.footer a{
  color:#4f46e5;
  font-weight:600;
  text-decoration:none;
}
</style>
</head>

<body>

<div class="card">
  <h1>📘 Pendaftaran Pelajar</h1>
  <p>Sijil Vokasional Malaysia (SVM)</p>

  <?php if($error): ?>
    <div class="error"><?= $error ?></div>
  <?php endif; ?>

  <form method="POST">

    <div class="input-group">
      <label>Nama Penuh</label>
      <input name="nama" required>
    </div>

    <div class="input-group">
      <label>No Kad Pengenalan</label>
      <input name="ic" required>
    </div>

    <div class="input-group">
      <label>Email</label>
      <input type="email" name="email" required>
    </div>

    <div class="input-group">
      <label>Kata Laluan</label>
      <input type="password" name="password" required>
    </div>

    <div class="input-group">
      <label>Tahun Kemasukan</label>
      <select name="tahun_masuk" required>
        <option value="">-- Pilih Tahun --</option>
        <option value="1">Tahun 1 (Batch Baru)</option>
        <option value="2">Tahun 2</option>
      </select>
    </div>

    <button class="btn">Daftar Akaun</button>
  </form>

  <div class="footer">
    Sudah ada akaun? <a href="login.php">Log Masuk</a>
  </div>
</div>

</body>
</html>



