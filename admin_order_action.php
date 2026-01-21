<?php
session_start();
include "db.php";

if (!isset($_SESSION['login']) || ($_SESSION['role'] ?? '') !== 'admin') {
  die("Access denied");
}

$id = $_GET['id'] ?? '';
$action = $_GET['action'] ?? '';

if($id && $action === 'confirm'){
  mysqli_query($conn,
    "UPDATE history SET payment_status='paid' WHERE id='$id'"
  );
}

if($id && $action === 'delete'){
  mysqli_query($conn,
    "DELETE FROM history WHERE id='$id'"
  );
}

header("Location: admin_orders.php");
exit;
