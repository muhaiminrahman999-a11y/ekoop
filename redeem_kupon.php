<?php
session_start();
include "db.php";

$user_id = $_SESSION['user_id'];
$kod = $_POST['kod'];

$k = mysqli_fetch_assoc(mysqli_query($conn,"
  SELECT * FROM kupon WHERE kod='$kod' AND aktif='YA'
"));

if(!$k){
  die("Kupon tidak sah");
}

mysqli_query($conn,"
  INSERT INTO kupon_tebus (kupon_id,user_id,status,tebus_pada)
  VALUES ('{$k['id']}','$user_id','TEBUS',NOW())
  ON DUPLICATE KEY UPDATE status='TEBUS', tebus_pada=NOW()
");

header("Location: kupon.php");
exit;
