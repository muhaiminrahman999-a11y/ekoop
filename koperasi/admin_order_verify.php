<?php
session_start();
include "db.php";

if ($_SESSION['role'] !== 'admin') exit;

$id = $_POST['id'];

mysqli_query($conn,
  "UPDATE orders SET used='yes', status='paid' WHERE id=$id"
);

header("Location: admin_orders.php");
