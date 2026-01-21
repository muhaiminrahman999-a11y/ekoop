<?php
session_start();
include "db.php";

if (!isset($_SESSION['login']) || $_SESSION['role'] !== 'admin') {
  header("Location: login.php");
  exit;
}

$data = mysqli_query($conn, "SELECT * FROM produk ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin Produk</title>

<style>
*{
  box-sizing:border-box;
  font-family:'Segoe UI', Arial, sans-serif;
}

body{
  margin:0;
  background:#f6f7fb;
  padding:40px;
  color:#111827;
}

/* HEADER */
.header{
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:25px;
}

.header h2{
  margin:0;
  font-size:26px;
}

/* BUTTON */
.btn{
  padding:10px 16px;
  border-radius:10px;
  color:#fff;
  text-decoration:none;
  font-size:14px;
  font-weight:600;
  display:inline-block;
}

.add{
  background:#22c55e;
}

.edit{
  background:#4f46e5;
}

.del{
  background:#ef4444;
}

.btn:hover{
  opacity:.9;
}

/* TABLE WRAPPER */
.table-box{
  background:#ffffff;
  border-radius:14px;
  overflow:hidden;
  box-shadow:0 10px 30px rgba(0,0,0,.06);
}

/* TABLE */
table{
  width:100%;
  border-collapse:collapse;
}

th,td{
  padding:16px;
  text-align:left;
}

th{
  background:#eef2ff;
  font-size:14px;
  text-transform:uppercase;
  letter-spacing:.5px;
}

td{
  font-size:14px;
}

tr:not(:last-child){
  border-bottom:1px solid #eee;
}

/* IMAGE */
td img{
  width:60px;
  height:60px;
  object-fit:cover;
  border-radius:10px;
  background:#f3f4f6;
}

/* STATUS */
.status{
  padding:6px 12px;
  border-radius:999px;
  font-size:12px;
  font-weight:600;
  display:inline-block;
}

.aktif{
  background:#dcfce7;
  color:#166534;
}

.habis{
  background:#fee2e2;
  color:#991b1b;
}

/* ACTION */
.action a{
  margin-right:6px;
}

/* EMPTY */
.empty{
  text-align:center;
  padding:40px;
  color:#6b7280;
}
</style>
</head>

<body>

<!-- HEADER -->
<div class="header">
  <h2>📦 Admin – Produk Kedai</h2>
  <a href="admin_produk_add.php" class="btn add">+ Tambah Produk</a>
</div>

<!-- TABLE -->
<div class="table-box">
<table>
<tr>
  <th>Gambar</th>
  <th>Nama Produk</th>
  <th>Harga</th>
  <th>Stok</th>
  <th>Status</th>
  <th>Tindakan</th>
</tr>

<?php if(mysqli_num_rows($data) > 0): ?>
  <?php while($p = mysqli_fetch_assoc($data)): ?>
  <tr>
    <td>
      <img src="image/<?= htmlspecialchars($p['gambar']); ?>">
    </td>

    <td>
      <strong><?= htmlspecialchars($p['nama']); ?></strong>
    </td>

    <td>
      RM <?= number_format($p['harga'],2); ?>
    </td>

    <td>
      <?= $p['stok']; ?>
    </td>

    <td>
      <?php if($p['stok'] > 0): ?>
        <span class="status aktif">Aktif</span>
      <?php else: ?>
        <span class="status habis">Habis</span>
      <?php endif; ?>
    </td>

    <td class="action">
      <a href="admin_produk_edit.php?id=<?= $p['id']; ?>" class="btn edit">Edit</a>
      <a href="admin_produk_delete.php?id=<?= $p['id']; ?>"
         class="btn del"
         onclick="return confirm('Padam produk ini?')">
         Delete
      </a>
    </td>
  </tr>
  <?php endwhile; ?>
<?php else: ?>
  <tr>
    <td colspan="6" class="empty">
      Tiada produk dijumpai.
    </td>
  </tr>
<?php endif; ?>

</table>
</div>

</body>
</html>
