<?php
include "db.php";

/*
  Auto naik semester & tahun
  Digunakan oleh admin
*/

$users = mysqli_query($conn,"
  SELECT * FROM users
  WHERE status = 'SVM'
");

while($u = mysqli_fetch_assoc($users)){

  if($u['semester'] < 4){

    $new_sem = $u['semester'] + 1;
    $new_tahun = ceil($new_sem / 2);

    mysqli_query($conn,"
      UPDATE users
      SET semester = '$new_sem',
          tahun_semasa = '$new_tahun'
      WHERE id = '".$u['id']."'
    ");

  }else{
    // Tamat SVM
    mysqli_query($conn,"
      UPDATE users
      SET status = 'Tamat'
      WHERE id = '".$u['id']."'
    ");
  }
}

echo "✅ Semester & Tahun berjaya dikemaskini";
