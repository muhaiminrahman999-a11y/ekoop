<?php
session_start();
include "db.php";

/* ADMIN SAHAJA */
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

$data = mysqli_query($conn,"
  SELECT id, username, ic, tahun_semasa, status_pengajian
  FROM users
  ORDER BY id DESC
");

$jumlah = mysqli_num_rows($data);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin • Pengurusan Pelajar</title>
<style>
body{font-family:Segoe UI;background:#f4f6fb;margin:0}
.container{max-width:1200px;margin:40px auto;padding:20px}
h1{margin-bottom:10px}
.card{background:#fff;border-radius:18px;box-shadow:0 15px 40px rgba(0,0,0,.1);overflow:hidden}
table{width:100%;border-collapse:collapse}
th,td{padding:16px;text-align:left}
th{background:#eef2ff}
tr:not(:last-child){border-bottom:1px solid #eee}
.badge{padding:6px 14px;border-radius:20px;font-size:12px;font-weight:700}
.svm{background:#dcfce7;color:#166534}
.tamat{background:#fee2e2;color:#991b1b}
.actions{display:flex;gap:8px}
.btn{padding:8px 16px;border-radius:20px;border:none;font-weight:700;cursor:pointer}
.update{background:#4f46e5;color:#fff}
.delete{background:#ef4444;color:#fff}
.footer{padding:20px;text-align:right}
.footer button{padding:14px 26px;border-radius:30px;border:none;background:#22c55e;color:#fff;font-weight:800}
</style>
</head>
<body>

<div class="container">
<h1>🎓 Admin • Pengurusan Pelajar</h1>
<p>Jumlah Rekod: <b><?= $jumlah ?></b></p>

<div class="card">
<table>
<tr>
  <th>Nama</th>
  <th>No IC</th>
  <th>Tahun</th>
  <th>Status</th>
  <th>Tindakan</th>
</tr>

<?php while($row=mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= htmlspecialchars($row['username']) ?></td>
  <td><?= $row['ic'] ?: '-' ?></td>
  <td>Tahun <?= $row['tahun_semasa'] ?></td>
  <td>
    <span class="badge <?= $row['status_pengajian']=='TAMAT'?'tamat':'svm' ?>">
      <?= $row['status_pengajian'] ?>
    </span>
  </td>
  <td class="actions">

  <!-- UPDATE -->
  <form action="update_student.php" method="post" style="display:inline;">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="btn update">Update</button>
  </form>

  <!-- DELETE -->
  <form action="delete_student.php" method="post" style="display:inline;"
        onsubmit="return confirm('Padam pelajar ini?')">
    <input type="hidden" name="id" value="<?= $row['id'] ?>">
    <button type="submit" class="btn delete">Buang</button>
  </form>

</td>

</tr>
<?php endwhile; ?>
</table>

<div class="footer">
<form action="auto_semester.php" method="post"
      onsubmit="return confirm('Naikkan semester untuk semua pelajar SVM?')">
  <button>🔄 Naikkan Semester & Tahun</button>
</form>
</div>

</div>
</div>
</body>
</html>



