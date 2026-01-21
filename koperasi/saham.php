<?php
include "db.php";

$q = mysqli_query($conn,"
  SELECT tarikh, harga
  FROM saham
  ORDER BY tarikh ASC
  LIMIT 14
");

$labels = [];
$data = [];

while ($r = mysqli_fetch_assoc($q)) {
  $labels[] = date('j M', strtotime($r['tarikh']));
  $data[]   = (float)$r['harga'];
}

if(count($data)<2){
  $data = [0,0];
  $labels = ['-','-'];
}

$today = end($data);
$yesterday = prev($data);
$diff = round($today - $yesterday,2);
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Saham Koperasi</title>
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<style>
*{box-sizing:border-box}

body{
  margin:0;
  font-family:'Inter','Segoe UI',system-ui;
  background:
    radial-gradient(circle at top right,#22c55e33,transparent 40%),
    radial-gradient(circle at bottom left,#4f46e533,transparent 45%),
    #0f172a;
  color:#e5e7eb;
  min-height:100vh;
}

/* TOP BAR */
.topbar{
  height:64px;
  display:flex;
  align-items:center;
  padding:0 28px;
  font-size:20px;
  font-weight:700;
}

/* HERO */
.hero{
  max-width:1100px;
  margin:20px auto;
  padding:30px;
  background:linear-gradient(135deg,#4f46e5,#22c55e);
  border-radius:28px;
  color:#fff;
  position:relative;
  overflow:hidden;
}

.hero::after{
  content:"";
  position:absolute;
  inset:0;
  background:
    radial-gradient(circle at 80% 20%,rgba(255,255,255,.25),transparent 40%);
}

.hero small{opacity:.9}
.hero h1{
  font-size:52px;
  margin:6px 0;
}

/* STATS */
.stats{
  display:flex;
  gap:18px;
  margin-top:18px;
}

.stat{
  background:rgba(255,255,255,.18);
  backdrop-filter:blur(12px);
  padding:16px 22px;
  border-radius:18px;
  font-weight:600;
}

.up{color:#dcfce7}
.down{color:#fee2e2}

/* CONTENT */
.container{
  max-width:1100px;
  margin:30px auto;
  padding:0 20px;
}

/* GLASS CARD */
.card{
  background:rgba(255,255,255,.08);
  backdrop-filter:blur(14px);
  border-radius:26px;
  padding:26px;
  box-shadow:0 30px 80px rgba(0,0,0,.4);
}

.card h3{
  margin:0 0 18px;
  font-size:22px;
}
</style>
</head>

<body>

<div class="topbar">📈 Saham Koperasi</div>

<!-- HERO -->
<div class="hero">
  <small>Nilai Semasa</small>
  <h1>RM <?= number_format($today,2) ?></h1>

  <div class="stats">
    <div class="stat <?= $diff>=0?'up':'down' ?>">
      <?= $diff>=0?'▲ Naik':'▼ Turun' ?>
      RM <?= number_format(abs($diff),2) ?>
    </div>
    <div class="stat">
      14 Hari Prestasi
    </div>
  </div>
</div>

<!-- CHART -->
<div class="container">
  <div class="card">
    <h3>Trend Harga Saham</h3>
    <canvas id="chart" height="120"></canvas>
  </div>
</div>

<script>
new Chart(document.getElementById('chart'),{
  type:'line',
  data:{
    labels:<?= json_encode($labels) ?>,
    datasets:[{
      data:<?= json_encode($data) ?>,
      borderColor:'<?= $diff>=0?'#22c55e':'#ef4444' ?>',
      backgroundColor:'<?= $diff>=0
        ? 'rgba(34,197,94,.35)'
        : 'rgba(239,68,68,.35)' ?>',
      fill:true,
      tension:.45,
      borderWidth:4,
      pointRadius:6,
      pointBackgroundColor:'#0f172a',
      pointBorderWidth:3
    }]
  },
  options:{
    plugins:{legend:{display:false}},
    scales:{
      x:{grid:{display:false},ticks:{color:'#c7d2fe'}},
      y:{
        ticks:{callback:v=>'RM '+v,color:'#c7d2fe'},
        grid:{color:'rgba(255,255,255,.08)'}
      }
    }
  }
});
</script>

</body>
</html>
