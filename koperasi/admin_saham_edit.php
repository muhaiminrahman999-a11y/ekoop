<?php
session_start();
include "db.php";

if ($_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

$id = $_GET['id'];
$q = mysqli_query($conn, "SELECT * FROM saham WHERE id='$id'");
$saham = mysqli_fetch_assoc($q);

if (isset($_POST['update'])) {
  $harga = $_POST['harga'];
  mysqli_query($conn,
    "UPDATE saham SET harga='$harga' WHERE id='$id'"
  );
  header("Location: admin_saham.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Saham</title>
<style>
body{
  font-family:Segoe UI;
  background:#f6f7fb;
  padding:30px;
}
form{
  background:#fff;
  padding:20px;
  max-width:400px;
  border-radius:12px;
}
input, button{
  width:100%;
  padding:12px;
  margin-top:10px;
}
button{
  background:#4f46e5;
  color:#fff;
  border:none;
}
</style>
</head>

<body>

<h2>✏️ Edit Saham</h2>

<form method="POST">
  <label>Tarikh</label>
  <input type="text" value="<?= $saham['tarikh'] ?>" disabled>

  <label>Harga (RM)</label>
  <input type="number" step="0.01" name="harga"
         value="<?= $saham['harga'] ?>" required>

  <button name="update">Simpan</button>
</form>

</body>
</html>
