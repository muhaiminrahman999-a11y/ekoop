<?php
session_start();
include "db.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

if (isset($_POST['save'])) {
  $nama  = mysqli_real_escape_string($conn, $_POST['nama']);
  $harga = $_POST['harga'];
  $stok  = $_POST['stok'];

  $gambar = $_FILES['gambar']['name'];
  $tmp    = $_FILES['gambar']['tmp_name'];

  move_uploaded_file($tmp, "image/".$gambar);

  $status = $stok > 0 ? 'available' : 'out';

  mysqli_query($conn,
    "INSERT INTO produk (nama,harga,stok,gambar,status)
     VALUES ('$nama','$harga','$stok','$gambar','$status')"
  );

  header("Location: admin_produk.php");
  exit;
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Tambah Produk</title>

<style>
*{
  box-sizing:border-box;
  font-family:'Segoe UI', Arial, sans-serif;
}

body{
  margin:0;
  background:#f6f7fb;
  padding:40px;
  color:#111827;
}

/* HEADER */
.header{
  margin-bottom:25px;
}

.header h2{
  margin:0;
  font-size:26px;
}

/* CARD FORM */
.card{
  background:#ffffff;
  max-width:480px;
  border-radius:16px;
  padding:28px;
  box-shadow:0 10px 30px rgba(0,0,0,.06);
}

/* FORM */
label{
  display:block;
  margin-top:16px;
  font-size:14px;
  font-weight:600;
}

input[type=text],
input[type=number],
input[type=file]{
  width:100%;
  padding:12px 14px;
  margin-top:8px;
  border-radius:10px;
  border:1px solid #e5e7eb;
  font-size:14px;
}

input:focus{
  outline:none;
  border-color:#6366f1;
}

/* BUTTON */
.actions{
  display:flex;
  gap:10px;
  margin-top:24px;
}

.btn{
  flex:1;
  padding:12px;
  border-radius:10px;
  border:none;
  font-weight:600;
  font-size:14px;
  cursor:pointer;
}

.save{
  background:#22c55e;
  color:white;
}

.back{
  background:#e5e7eb;
  color:#111827;
  text-decoration:none;
  text-align:center;
  line-height:38px;
}

.btn:hover{
  opacity:.9;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
  <h2>➕ Tambah Produk</h2>
  <p style="color:#6b7280;margin-top:6px;">
    Sila isi maklumat produk dengan lengkap.
  </p>
</div>

<!-- FORM CARD -->
<div class="card">
<form method="POST" enctype="multipart/form-data">

  <label>Nama Produk</label>
  <input type="text" name="nama" placeholder="Contoh: Air Mineral" required>

  <label>Harga (RM)</label>
  <input type="number" step="0.01" name="harga" placeholder="0.00" required>

  <label>Stok</label>
  <input type="number" name="stok" placeholder="0" required>

  <label>Gambar Produk</label>
  <input type="file" name="gambar" required>

  <div class="actions">
    <button class="btn save" name="save">Simpan Produk</button>
    <a href="admin_produk.php" class="btn back">Batal</a>
  </div>

</form>
</div>

</body>
</html>

