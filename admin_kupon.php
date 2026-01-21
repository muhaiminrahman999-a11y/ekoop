<?php
session_start();
include "db.php";
if($_SESSION['role']!=='admin'){ die("Access denied"); }

$kupon = mysqli_query($conn,"SELECT * FROM kupon ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin • Pengurusan Kupon</title>

<style>
*{
  box-sizing:border-box;
  font-family:Inter,Segoe UI,Arial,sans-serif;
}

body{
  margin:0;
  background:linear-gradient(160deg,#eef2ff,#f8fafc);
  padding:40px;
  color:#0f172a;
}

/* ===== TITLE ===== */
.page-title{
  font-size:32px;
  font-weight:900;
  margin-bottom:30px;
}

/* ===== CARD ===== */
.card{
  background:#fff;
  border-radius:24px;
  padding:28px;
  margin-bottom:34px;
  box-shadow:0 25px 60px rgba(79,70,229,.15);
}

.card h3{
  margin-top:0;
  margin-bottom:20px;
}

/* ===== FORM ===== */
.form-grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:18px;
}

input,textarea,select{
  width:100%;
  padding:13px 15px;
  border-radius:14px;
  border:1px solid #e5e7eb;
  font-size:14px;
  background:#f8fafc;
}

textarea{ resize:vertical; }

input:focus,textarea:focus,select:focus{
  outline:none;
  border-color:#6366f1;
  background:white;
  box-shadow:0 0 0 3px #6366f130;
}

.btn{
  padding:10px 14px;
  border:none;
  border-radius:12px;
  cursor:pointer;
  font-weight:800;
  font-size:13px;
}

/* ===== BUTTON ===== */
.btn-primary{
  background:linear-gradient(135deg,#4f46e5,#6366f1);
  color:white;
}

.btn-generate{
  background:#eef2ff;
  color:#4338ca;
}

.btn-toggle{ background:#e0f2fe; }
.btn-reset{ background:#fef3c7; }
.btn-delete{ background:#fee2e2; }

.btn:hover{ opacity:.85 }

/* ===== TABLE ===== */
table{
  width:100%;
  border-collapse:collapse;
}

th{
  text-align:left;
  padding:14px;
  font-size:12px;
  text-transform:uppercase;
  color:#64748b;
}

td{
  padding:14px;
  border-top:1px solid #eef2f7;
}

tr:hover td{
  background:#f8fafc;
}

/* ===== BADGE ===== */
.badge{
  padding:6px 14px;
  border-radius:999px;
  font-size:12px;
  font-weight:900;
}

.yes{ background:#dcfce7; color:#166534; }
.no{ background:#fee2e2; color:#991b1b; }

/* ===== ACTIONS ===== */
.actions{
  white-space:nowrap;
}
.actions form{
  display:inline;
}
</style>
</head>

<body>

<div class="page-title">🎟 Pengurusan Kupon</div>

<!-- ===== CREATE TEMPLATE ===== -->
<div class="card">
  <h3>➕ Cipta Template Kupon</h3>

  <form action="admin_add_kupon.php" method="post">
    <div class="form-grid">
      <input name="tajuk" placeholder="Tajuk Kupon" required>
      <input name="nilai" type="number" placeholder="Nilai">
      <input name="had_tebus" type="number" placeholder="Had Tebus (0 = tiada)">

      <select name="jenis">
        <option>DISKAUN</option>
        <option>PERCUMA</option>
        <option>AKSES</option>
        <option>LAIN</option>
      </select>

      <select name="guna_sekali">
        <option value="YA">Guna Sekali</option>
        <option value="TIDAK">Boleh Banyak Kali</option>
      </select>

      <input type="date" name="tarikh_mula">
      <input type="date" name="tarikh_tamat">
    </div>

    <textarea name="keterangan" placeholder="Keterangan Kupon" style="margin-top:18px"></textarea>

    <div style="margin-top:22px">
      <button class="btn btn-primary">✔ Simpan Template</button>
    </div>
  </form>
</div>

<!-- ===== LIST TEMPLATE ===== -->
<div class="card">
  <h3>📋 Senarai Template Kupon</h3>

  <table>
    <tr>
      <th>ID</th>
      <th>Tajuk</th>
      <th>Jenis</th>
      <th>Status</th>
      <th>Tindakan</th>
    </tr>

    <?php while($k=mysqli_fetch_assoc($kupon)): ?>
    <tr>
      <td>#<?= $k['id'] ?></td>
      <td><b><?= $k['tajuk'] ?></b></td>
      <td><?= $k['jenis'] ?></td>
      <td>
        <span class="badge <?= $k['aktif']=='YA'?'yes':'no' ?>">
          <?= $k['aktif'] ?>
        </span>
      </td>
      <td class="actions">

        <!-- GENERATE (INI YANG KAU MAHU) -->
        <form action="admin_generate_kupon.php" method="get">
          <input type="hidden" name="id" value="<?= $k['id'] ?>">
          <button class="btn btn-generate">GENERATE</button>
        </form>

        <!-- TOGGLE -->
        <form action="admin_toggle_kupon.php" method="post">
          <input type="hidden" name="id" value="<?= $k['id'] ?>">
          <input type="hidden" name="action" value="toggle">
          <button class="btn btn-toggle">ON/OFF</button>
        </form>

        <!-- RESET -->
        <form action="admin_toggle_kupon.php" method="post">
          <input type="hidden" name="id" value="<?= $k['id'] ?>">
          <input type="hidden" name="action" value="reset">
          <button class="btn btn-reset">RESET</button>
        </form>

        <!-- DELETE -->
        <form action="admin_toggle_kupon.php" method="post"
              onsubmit="return confirm('Padam kupon ini?')">
          <input type="hidden" name="id" value="<?= $k['id'] ?>">
          <input type="hidden" name="action" value="delete">
          <button class="btn btn-delete">DELETE</button>
        </form>

      </td>
    </tr>
    <?php endwhile; ?>
  </table>
</div>

</body>
</html>



