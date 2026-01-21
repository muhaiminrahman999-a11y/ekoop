<?php
session_start();
include "db.php";

/* =====================
   SECURITY: ADMIN SAHAJA
===================== */
if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

/* =====================
   DELETE SAHAM
===================== */
if (isset($_GET['delete'])) {
  $id = (int)$_GET['delete'];
  mysqli_query($conn, "DELETE FROM saham WHERE id=$id");
  header("Location: admin_saham.php");
  exit;
}

/* =====================
   UPDATE SAHAM
===================== */
if (isset($_POST['update'])) {
  $id    = (int)$_POST['id'];
  $harga = $_POST['harga'];

  mysqli_query($conn,
    "UPDATE saham SET harga='$harga' WHERE id=$id"
  );

  header("Location: admin_saham.php");
  exit;
}

/* =====================
   AMBIL DATA
===================== */
$data = mysqli_query($conn,
  "SELECT * FROM saham ORDER BY tarikh DESC"
);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin - Saham</title>

<style>
body{
  font-family:'Segoe UI', Arial;
  background:#f6f7fb;
  padding:30px;
}
h2{
  margin-bottom:15px;
}
a.btn{
  padding:8px 14px;
  background:#4f46e5;
  color:#fff;
  text-decoration:none;
  border-radius:20px;
  font-weight:600;
}
.add{
  background:#22c55e;
  margin-bottom:20px;
  display:inline-block;
}
table{
  width:100%;
  background:#fff;
  border-radius:14px;
  overflow:hidden;
  border-collapse:collapse;
}
th, td{
  padding:14px;
}
th{
  background:#eef2ff;
}
tr:not(:last-child){
  border-bottom:1px solid #eee;
}
input{
  padding:8px;
  width:100px;
}
button{
  padding:8px 14px;
  border:none;
  border-radius:20px;
  cursor:pointer;
  font-weight:600;
}
.save{
  background:#22c55e;
  color:#fff;
}
.delete{
  background:#dc2626;
  color:#fff;
}
</style>
</head>

<body>

<h2>📈 Admin – Pengurusan Saham</h2>

<a href="admin_saham_add.php" class="btn add">➕ Tambah Saham</a>

<table>
<tr>
  <th>Tarikh</th>
  <th>Harga (RM)</th>
  <th>Tindakan</th>
</tr>

<?php while($row = mysqli_fetch_assoc($data)): ?>
<tr>
  <td><?= $row['tarikh'] ?></td>

  <!-- EDIT TERUS -->
  <td>
    <form method="POST" style="display:flex; gap:10px;">
      <input type="hidden" name="id" value="<?= $row['id'] ?>">
      <input type="number" step="0.01" name="harga"
             value="<?= $row['harga'] ?>" required>
      <button name="update" class="save">Simpan</button>
    </form>
  </td>

  <!-- DELETE -->
  <td>
    <a href="?delete=<?= $row['id'] ?>"
       onclick="return confirm('Padam saham ini?')">
      <button class="delete">Delete</button>
    </a>
  </td>
</tr>
<?php endwhile; ?>

</table>

</body>
</html>

