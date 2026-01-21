<?php
session_start();
include "db.php";

/* =====================
   PROTECT USER
===================== */
if (!isset($_SESSION['user_id'])) {
  header("Location: login.php");
  exit;
}

/* =====================
   AMBIL KUPON (BETUL)
===================== */
$sql = "
SELECT *,
  CASE
    WHEN tarikh_mula > CURDATE() THEN 'AKAN_DATANG'
    WHEN tarikh_tamat < CURDATE() THEN 'TAMAT'
    ELSE 'AKTIF'
  END AS status_view
FROM kupon
WHERE aktif='YA'
AND tarikh_tamat >= CURDATE()
ORDER BY tarikh_mula ASC
";

$kupon = mysqli_query($conn,$sql);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Kupon Eksklusif</title>

<style>
*{box-sizing:border-box}
body{
  margin:0;
  font-family:'Segoe UI',sans-serif;
  background:radial-gradient(circle at top,#eef2ff,#e5e7eb);
  padding:50px;
  color:#111827;
}

/* TITLE */
h2{
  font-size:34px;
  font-weight:900;
  margin-bottom:40px;
}

/* GRID */
.grid{
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(420px,1fr));
  gap:40px;
}

/* COUPON */
.coupon{
  background:#fff;
  border-radius:28px;
  display:grid;
  grid-template-columns:1fr 200px;
  position:relative;
  box-shadow:0 30px 80px rgba(0,0,0,.18);
  overflow:hidden;
}

/* STRIP */
.coupon::before{
  content:"";
  position:absolute;
  left:0;
  top:0;
  width:8px;
  height:100%;
  background:linear-gradient(180deg,#22c55e,#4f46e5);
}

/* PERFORATION */
.coupon::after{
  content:"";
  position:absolute;
  right:200px;
  top:0;
  width:2px;
  height:100%;
  background:repeating-linear-gradient(
    to bottom,
    transparent,
    transparent 10px,
    rgba(0,0,0,.2) 10px,
    rgba(0,0,0,.2) 18px
  );
}

/* LEFT */
.left{
  padding:30px 35px;
}
.badge{
  display:inline-block;
  padding:6px 16px;
  border-radius:20px;
  font-size:12px;
  font-weight:900;
  background:#eef2ff;
  margin-bottom:16px;
}
.title{
  font-size:26px;
  font-weight:900;
  margin-bottom:6px;
}
.desc{
  color:#4b5563;
  margin-bottom:22px;
}
.meta{
  display:flex;
  justify-content:space-between;
  font-size:14px;
  margin-bottom:30px;
}

/* BUTTON */
button{
  padding:14px 28px;
  border:none;
  border-radius:999px;
  background:linear-gradient(90deg,#22c55e,#16a34a);
  color:#fff;
  font-weight:900;
  font-size:15px;
  cursor:pointer;
  transition:.25s;
}
button:hover{
  transform:translateY(-2px);
  box-shadow:0 12px 30px rgba(34,197,94,.5);
}
button.disabled{
  background:#9ca3af;
  cursor:not-allowed;
  box-shadow:none;
}

/* RIGHT */
.right{
  background:linear-gradient(135deg,#f8fafc,#eef2ff);
  display:flex;
  flex-direction:column;
  justify-content:center;
  align-items:center;
  padding:20px;
}
.qr{
  background:#fff;
  padding:14px;
  border-radius:18px;
  box-shadow:0 15px 40px rgba(0,0,0,.2);
}
.qr img{
  width:150px;
  height:150px;
}
.code{
  margin-top:14px;
  font-size:13px;
  font-weight:800;
  letter-spacing:1px;
}
</style>
</head>

<body>

<h2>🎟 Kupon Eksklusif Anda</h2>

<?php if(mysqli_num_rows($kupon)==0): ?>
  <p>Tiada kupon aktif buat masa ini.</p>
<?php endif; ?>

<div class="grid">

<?php while($k=mysqli_fetch_assoc($kupon)): ?>

<div class="coupon">

  <div class="left">
    <span class="badge"><?= htmlspecialchars($k['jenis']) ?></span>

    <div class="title"><?= htmlspecialchars($k['tajuk']) ?></div>
    <div class="desc"><?= htmlspecialchars($k['keterangan']) ?></div>

    <div class="meta">
      <div><b>Nilai:</b> <?= htmlspecialchars($k['nilai']) ?></div>
      <div><b>Kod:</b> <?= htmlspecialchars($k['kod']) ?></div>
    </div>

    <?php if($k['status_view']==='AKTIF'): ?>
      <form action="kupon_tebus.php" method="post">
        <input type="hidden" name="kod" value="<?= $k['kod'] ?>">
        <button>Tebus Kupon</button>
      </form>

    <?php elseif($k['status_view']==='AKAN_DATANG'): ?>
      <button class="disabled" disabled>
        Akan Bermula <?= date('d M Y',strtotime($k['tarikh_mula'])) ?>
      </button>
    <?php endif; ?>
  </div>

  <div class="right">
    <div class="qr">
      <img src="https://api.qrserver.com/v1/create-qr-code/?size=180x180&data=<?= $k['kod'] ?>">
    </div>
    <div class="code"><?= htmlspecialchars($k['kod']) ?></div>
  </div>

</div>

<?php endwhile; ?>

</div>

</body>
</html>
