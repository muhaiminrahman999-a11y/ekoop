<?php
session_start();
include "db.php";
if($_SESSION['role']!=='admin'){ die("Access denied"); }

$id=$_POST['id'];

if($_POST['action']=='toggle'){
mysqli_query($conn,"
UPDATE kupon SET aktif=IF(aktif='YA','TIDAK','YA') WHERE id='$id'");
}

if($_POST['action']=='reset'){
mysqli_query($conn,"DELETE FROM kupon_tebus WHERE kupon_id='$id'");
}

if($_POST['action']=='delete'){
mysqli_query($conn,"DELETE FROM kupon_tebus WHERE kupon_id='$id'");
mysqli_query($conn,"DELETE FROM kupon WHERE id='$id'");
}

header("Location: admin_kupon.php");
