<?php
session_start();
include "db.php";
if($_SESSION['role']!=='admin'){ die("Access denied"); }

$kod = strtoupper(substr(md5(uniqid()),0,10));

mysqli_query($conn,"
INSERT INTO kupon
(kod,tajuk,keterangan,jenis,nilai,had_tebus,
 tarikh_mula,tarikh_tamat,guna_sekali)
VALUES
('$kod','$_POST[tajuk]','$_POST[keterangan]',
 '$_POST[jenis]','$_POST[nilai]','$_POST[had_tebus]',
 ".($_POST['tarikh_mula']?"'$_POST[tarikh_mula]'":"NULL").",
 ".($_POST['tarikh_tamat']?"'$_POST[tarikh_tamat]'":"NULL").",
 '$_POST[guna_sekali]')
");

header("Location: admin_kupon.php");
