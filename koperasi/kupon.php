<?php
session_start();
include "db.php";
$user_id = $_SESSION['user_id'];

$data = mysqli_query($conn,"
  SELECT k.*, kt.status
  FROM kupon k
  LEFT JOIN kupon_tebus kt 
    ON k.id = kt.kupon_id AND kt.user_id='$user_id'
  WHERE k.aktif='YA'
");
?>
<!DOCTYPE html>
<html>
<head>
<title>Kupon Saya</title>
<script src="https://cdn.jsdelivr.net/npm/jsbarcode"></script>
<style>
.card{background:#fff;padding:20px;border-radius:14px;margin-bottom:20px}
.badge{padding:6px 12px;border-radius:20px;font-weight:bold}
.ok{background:#dcfce7;color:#166534}
.used{background:#fee2e2;color:#991b1b}
</style>
</head>
<body style="background:#f4f6fb;padding:30px">

<h2>🎟️ Kupon Saya</h2>

<?php while($k=mysqli_fetch_assoc($data)): ?>
<div class="card">
  <h3><?= $k['tajuk'] ?></h3>
  <p><?= $k['keterangan'] ?></p>

  <svg id="bc<?= $k['id'] ?>"></svg>
  <script>
    JsBarcode("#bc<?= $k['id'] ?>", "<?= $k['kod'] ?>",{height:60});
  </script>

  <?php if($k['status']=='TEBUS'): ?>
    <div class="badge used">❌ Sudah ditebus</div>
  <?php else: ?>
    <form action="redeem_kupon.php" method="post">
      <input type="hidden" name="kod" value="<?= $k['kod'] ?>">
      <button>✔ Tebus Kupon</button>
    </form>
  <?php endif; ?>
</div>
<?php endwhile; ?>

</body>
</html>
