<?php
session_start();
include "db.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

if (!isset($_POST['id'])) {
  die("ID tidak diterima");
}

$id = (int) $_POST['id'];

/* TEST DULU */
echo "ID yang ditekan: " . $id;
exit;
