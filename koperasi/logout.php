<?php
session_start();

/* Simpan nama user untuk paparan (jika ada) */
$username = $_SESSION['user'] ?? 'Pengguna';

/* Tamatkan session */
session_unset();
session_destroy();
?>
<!DOCTYPE html>
<html lang="ms">
<head>
<meta charset="UTF-8">
<title>Logout Berjaya</title>

<style>
*{box-sizing:border-box}

body{
  margin:0;
  font-family:'Segoe UI', Arial, sans-serif;
  background:linear-gradient(135deg,#6366f1,#22c55e);
  height:100vh;
  display:flex;
  align-items:center;
  justify-content:center;
  color:#111;
}

/* CARD */
.logout-card{
  background:#fff;
  padding:40px;
  border-radius:20px;
  width:380px;
  text-align:center;
  box-shadow:0 25px 60px rgba(0,0,0,.25);
  animation:pop 0.6s ease;
}

/* ICON */
.icon{
  font-size:60px;
  margin-bottom:15px;
}

/* TEXT */
.logout-card h1{
  margin:0;
  font-size:26px;
}

.logout-card p{
  color:#6b7280;
  margin:10px 0 30px;
  font-size:15px;
}

/* BUTTON */
.logout-card a{
  display:inline-block;
  width:100%;
  padding:14px;
  background:#4f46e5;
  color:#fff;
  border-radius:30px;
  text-decoration:none;
  font-weight:600;
  transition:0.3s;
}

.logout-card a:hover{
  background:#4338ca;
}

/* ANIMATION */
@keyframes pop{
  from{transform:scale(.8);opacity:0}
  to{transform:scale(1);opacity:1}
}
</style>
</head>

<body>

<div class="logout-card">
  <div class="icon">👋</div>
  <h1>Berjaya Log Keluar</h1>
  <p>Terima kasih, <strong><?= htmlspecialchars($username) ?></strong><br>
     Jumpa lagi!</p>

  <a href="login.php">Log Masuk Semula</a>
</div>

</body>
</html>
