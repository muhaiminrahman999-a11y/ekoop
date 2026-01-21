<?php
session_start();
include "db.php";
if($_SESSION['role']!=='admin') die("Access denied");

$id = (int)$_GET['id'];

$data = mysqli_query($conn,"
  SELECT tajuk,nilai,kod_unik
  FROM kupon
  WHERE id!='$id'
  AND status='BARU'
  ORDER BY id DESC
");
?>

<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Print Kupon</title>
<style>
body{font-family:Arial;background:#f4f6fb}
.kupon{
  width:280px;
  border:2px dashed #4f46e5;
  padding:18px;
  border-radius:16px;
  margin:10px;
  display:inline-block;
}
h3{margin:0 0 10px}
.code{
  font-size:18px;
  font-weight:900;
  letter-spacing:2px;
}
@media print{
  button{display:none}
  body{background:white}
}
</style>
</head>
<body>

<button onclick="window.print()">🖨 PRINT SEMUA</button>

<?php while($k=mysqli_fetch_assoc($data)): ?>
<div class="kupon">
  <h3><?= $k['tajuk'] ?></h3>
  <p>Nilai: <b><?= $k['nilai'] ?></b></p>
  <div class="code"><?= $k['kod_unik'] ?></div>
</div>
<?php endwhile; ?>

</body>
</html>
