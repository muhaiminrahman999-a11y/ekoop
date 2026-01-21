<?php
session_start();
include "db.php";

/* ADMIN SAHAJA */
if (!isset($_SESSION['login']) || ($_SESSION['role'] ?? '') !== 'admin') {
  header("Location: login.php");
  exit;
}

/* AMBIL ORDER */
$orders = mysqli_query($conn,
  "SELECT * FROM history ORDER BY id DESC"
);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Admin – Senarai Order</title>

<style>
*{box-sizing:border-box;font-family:Poppins,Segoe UI,Arial,sans-serif}

body{
  margin:0;
  background:#f6f7fb;
  padding:40px;
  color:#111827;
}

h2{
  margin-bottom:20px;
  font-size:26px;
}

/* TABLE WRAP */
.table-wrap{
  background:#fff;
  border-radius:18px;
  box-shadow:0 20px 45px rgba(0,0,0,.08);
  overflow:hidden;
}

/* TABLE */
table{
  width:100%;
  border-collapse:collapse;
}

th,td{
  padding:16px 14px;
  text-align:left;
  font-size:14px;
}

th{
  background:#eef2ff;
  font-weight:700;
}

tr:not(:last-child){
  border-bottom:1px solid #eef2f7;
}

/* STATUS BADGE */
.badge{
  padding:6px 14px;
  border-radius:999px;
  font-size:12px;
  font-weight:700;
  display:inline-block;
}

.pending{
  background:#fef3c7;
  color:#92400e;
}

.paid{
  background:#dcfce7;
  color:#166534;
}

/* BUTTON */
.actions{
  display:flex;
  gap:8px;
}

.btn{
  padding:7px 14px;
  border-radius:10px;
  font-size:13px;
  font-weight:600;
  text-decoration:none;
  border:none;
  cursor:pointer;
}

/* BUTTON WARNA */
.view{ background:#4f46e5;color:#fff; }
.confirm{ background:#16a34a;color:#fff; }
.delete{ background:#dc2626;color:#fff; }

.btn:hover{ opacity:.85 }

/* EMPTY */
.empty{
  text-align:center;
  padding:40px;
  color:#6b7280;
}
</style>
</head>

<body>

<h2>🧾 Admin – Senarai Order</h2>

<div class="table-wrap">
<table>
<tr>
  <th>Kod Order</th>
  <th>Nama</th>
  <th>Telefon</th>
  <th>Jumlah</th>
  <th>Bayaran</th>
  <th>Status</th>
  <th>Tindakan</th>
</tr>

<?php if($orders && mysqli_num_rows($orders)>0): ?>
  <?php while($o=mysqli_fetch_assoc($orders)): 
    $status = $o['payment_status'] ?? 'pending';
  ?>
  <tr>
    <td><?= htmlspecialchars($o['order_code']) ?></td>
    <td><?= htmlspecialchars($o['nama']) ?></td>
    <td><?= htmlspecialchars($o['telefon']) ?></td>
    <td><b>RM <?= number_format($o['total'],2) ?></b></td>
    <td><?= htmlspecialchars($o['payment_method']) ?></td>

    <td>
      <span class="badge <?= $status==='paid'?'paid':'pending' ?>">
        <?= $status==='paid'?'DISAHKAN':'BELUM DISAHKAN' ?>
      </span>
    </td>

    <td>
      <div class="actions">

        <!-- LIHAT -->
        <a class="btn view" href="admin_order_view.php?id=<?= $o['id'] ?>">
          Lihat
        </a>

        <!-- SAHKAN -->
        <?php if($status!=='paid'): ?>
        <a class="btn confirm"
           href="admin_order_action.php?action=confirm&id=<?= $o['id'] ?>"
           onclick="return confirm('Sahkan bayaran order ini?')">
           Sahkan
        </a>
        <?php endif; ?>

        <!-- PADAM -->
        <a class="btn delete"
           href="admin_order_action.php?action=delete&id=<?= $o['id'] ?>"
           onclick="return confirm('Padam order ini?')">
           Padam
        </a>

      </div>
    </td>
  </tr>
  <?php endwhile; ?>

<?php else: ?>
<tr>
  <td colspan="7" class="empty">
    Tiada order direkodkan
  </td>
</tr>
<?php endif; ?>

</table>
</div>

</body>
</html>
