<?php
session_start();
include "db.php";

$user=$_SESSION['user_id'];
$kod=$_POST['kod'];

$q=mysqli_query($conn,"SELECT * FROM kupon WHERE kod='$kod' AND aktif='YA'");
$k=mysqli_fetch_assoc($q);
if(!$k){ die("Kupon tidak sah"); }

$used=mysqli_num_rows(mysqli_query($conn,"
SELECT * FROM kupon_tebus
WHERE kupon_id='$k[id]' AND user_id='$user'
"));

if($k['guna_sekali']=='YA' && $used>0){
die("Kupon sudah ditebus");
}

mysqli_query($conn,"
INSERT INTO kupon_tebus (kupon_id,user_id,status)
VALUES ('$k[id]','$user','USED')
");

echo "✅ Kupon BERJAYA ditebus";
