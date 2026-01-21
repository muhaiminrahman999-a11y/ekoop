<?php
include "db.php";
$id = $_GET['id'];
mysqli_query($conn,"DELETE FROM produk WHERE id=$id");
header("Location: admin_produk.php");
