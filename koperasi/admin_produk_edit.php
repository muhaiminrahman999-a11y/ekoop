<?php
session_start();
include "db.php";

$id = $_GET['id'];
$p = mysqli_fetch_assoc(mysqli_query($conn,"SELECT * FROM produk WHERE id=$id"));

if (isset($_POST['update'])) {
  $nama  = $_POST['nama'];
  $harga = $_POST['harga'];
  $stok  = $_POST['stok'];
  $status = $stok > 0 ? 'available' : 'out';

  mysqli_query($conn,
    "UPDATE produk SET
     nama='$nama',
     harga='$harga',
     stok='$stok',
     status='$status'
     WHERE id=$id"
  );

  header("Location: admin_produk.php");
}
?>
<!DOCTYPE html>
<html>
<head>
<title>Edit Produk</title>
</head>
<body>

<h2>✏️ Edit Produk</h2>

<form method="POST">
  <input name="nama" value="<?= $p['nama'] ?>">
  <input name="harga" value="<?= $p['harga'] ?>">
  <input name="stok" value="<?= $p['stok'] ?>">
  <button name="update">Update</button>
</form>

</body>
</html>
