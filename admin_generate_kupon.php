<?php
session_start();
include "db.php";
if($_SESSION['role']!=='admin') die("Access denied");

$kupon_id = (int)$_POST['kupon_id'];
$jumlah  = (int)$_POST['jumlah'];

$q = mysqli_query($conn,"SELECT * FROM kupon WHERE id='$kupon_id'");
$base = mysqli_fetch_assoc($q);

for($i=0;$i<$jumlah;$i++){
  $kod = strtoupper(substr(md5(uniqid().rand()),0,10));

  mysqli_query($conn,"
    INSERT INTO kupon
    (tajuk,jenis,nilai,tarikh_mula,tarikh_tamat,
     guna_sekali,aktif,kod_unik,status)
    VALUES (
      '{$base['tajuk']}',
      '{$base['jenis']}',
      '{$base['nilai']}',
      '{$base['tarikh_mula']}',
      '{$base['tarikh_tamat']}',
      '{$base['guna_sekali']}',
      'YA',
      '$kod',
      'BARU'
    )
  ");
}

header("Location: admin_print_kupon.php?id=$kupon_id");
exit;
