<?php
session_start();
include "db.php";

/* ADMIN SAHAJA */
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

if (!isset($_POST['id'])) {
  die("ID tidak diterima");
}

$id = (int) $_POST['id'];

$sql = "DELETE FROM users WHERE id = $id";
$query = mysqli_query($conn, $sql);

if ($query) {
  header("Location: admin_pelajar.php?msg=deleted");
  exit;
} else {
  die("Gagal padam: " . mysqli_error($conn));
}



