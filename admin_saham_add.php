<?php
session_start();
include "db.php";

/* =====================
   SEKAT USER BIASA
====================== */
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

$message = "";

/* =====================
   TAMBAH / UPDATE SAHAM
====================== */
if (isset($_POST['add'])) {

  $tarikh = $_POST['tarikh'];
  $harga  = $_POST['harga'];

  // Semak tarikh dah wujud atau belum
  $check = mysqli_query($conn,
    "SELECT id FROM saham WHERE tarikh='$tarikh'"
  );

  if (mysqli_num_rows($check) > 0) {
    // UPDATE jika tarikh dah ada
    mysqli_query($conn,
      "UPDATE saham SET harga='$harga' WHERE tarikh='$tarikh'"
    );
    $message = "✅ Harga saham berjaya dikemaskini";
  } else {
    // INSERT jika tarikh baru
    mysqli_query($conn,
      "INSERT INTO saham (tarikh, harga)
       VALUES ('$tarikh', '$harga')"
    );
    $message = "✅ Saham baru berjaya ditambah";
  }
}
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Tambah Saham</title>

<style>
body{
  font-family:'Segoe UI', Arial, sans-serif;
  background:#f6f7fb;
  padding:40px;
}

.container{
  max-width:420px;
  background:#fff;
  padding:25px;
  border-radius:14px;
  box-shadow:0 10px 25px rgba(0,0,0,0.08);
}

h2{
  margin-top:0;
}

label{
  font-weight:600;
  display:block;
  margin-top:15px;
}

input{
  width:100%;
  padding:12px;
  border-radius:8px;
  border:1px solid #d1d5db;
  margin-top:6px;
}

button{
  width:100%;
  margin-top:20px;
  padding:14px;
  border:none;
  border-radius:30px;
  background:#22c55e;
  color:#fff;
  font-size:15px;
  font-weight:600;
  cursor:pointer;
}

button:hover{
  background:#16a34a;
}

.msg{
  margin-top:15px;
  padding:10px;
  background:#ecfdf5;
  color:#065f46;
  border-radius:8px;
  font-size:14px;
}
.back{
  display:block;
  margin-top:15px;
  text-align:center;
  text-decoration:none;
  color:#4f46e5;
}
</style>
</head>

<body>

<div class="container">

<h2>➕ Tambah / Kemaskini Saham</h2>

<?php if ($message): ?>
  <div class="msg"><?= $message ?></div>
<?php endif; ?>

<form method="POST">
  <label>Tarikh</label>
  <input type="date" name="tarikh" required>

  <label>Harga (RM)</label>
  <input type="number" step="0.01" name="harga" required>

  <button name="add">Simpan</button>
</form>

<a href="admin_saham.php" class="back">← Kembali ke Senarai Saham</a>

</div>

</body>
</html>
