<?php
session_start();
include "db.php";

if ($_SESSION['role'] !== 'admin') exit;

$data = mysqli_query($conn,"
  SELECT id, semester
  FROM users
  WHERE status_pengajian='SVM'
");

while($u=mysqli_fetch_assoc($data)){
  if($u['semester'] < 4){
    $new_sem = $u['semester'] + 1;
    $new_tahun = ceil($new_sem / 2);

    mysqli_query($conn,"
      UPDATE users
      SET semester='$new_sem',
          tahun_semasa='$new_tahun'
      WHERE id='".$u['id']."'
    ");
  } else {
    mysqli_query($conn,"
      UPDATE users
      SET status_pengajian='TAMAT'
      WHERE id='".$u['id']."'
    ");
  }
}

header("Location: admin_pelajar.php");
exit;


