<?php
session_start();
include "../db.php";

if ($_SESSION['role'] !== 'admin') {
  header("Location: ../login.php");
  exit;
}

if(isset($_POST['simpan'])){
  $nama = $_POST['nama'];
  $harga = $_POST['harga'];

  mysqli_query($conn,
    "INSERT INTO produk (nama, harga)
     VALUES ('$nama', '$harga')"
  );

  header("Location: produk.php");
}
?>

<h2>Tambah Produk</h2>

<form method="POST">
  <input type="text" name="nama" placeholder="Nama produk" required><br><br>
  <input type="number" step="0.01" name="harga" placeholder="Harga" required><br><br>
  <button name="simpan">Simpan</button>
</form>
