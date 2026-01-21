<?php
session_start();
include "db.php";

if (isset($_POST['login'])) {

  $email    = $_POST['email'];
  $password = $_POST['password'];

  // Cari user ikut email
  $data = mysqli_query($conn, "SELECT * FROM users WHERE email='$email'");
  $user = mysqli_fetch_assoc($data);

  // Semak password
  if ($user && password_verify($password, $user['password'])) {

    /* =====================
       SESSION (LENGKAP & BETUL)
    ====================== */
    $_SESSION['login']   = true;
    $_SESSION['user_id'] = $user['id'];        // ✅ INI YANG PENTING
    $_SESSION['username']= $user['username'];
    $_SESSION['user']    = $user['username'];
    $_SESSION['role']    = $user['role'];      // admin / user

    /* =====================
       REDIRECT IKUT ROLE
    ====================== */
    if ($user['role'] === 'admin') {
      header("Location: dashboard_admin.php");
    } else {
      header("Location: dashboard.php");
    }
    exit;

  } else {
    $error = "Email atau password salah / belum daftar";
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<div class="container">
  <div class="box">

    <div class="form-box">
      <h2>Login</h2>

      <form method="POST">
        <input type="email" name="email" placeholder="Email" required>
        <input type="password" name="password" placeholder="Password" required>
        <button type="submit" name="login" class="btn">Login</button>
      </form>

      <?php if (isset($error)) echo "<p class='error'>$error</p>"; ?>

      <p class="or">Don't have an account?</p>
      <a href="register.php" class="btn login-btn">Register</a>
    </div>

    <div class="welcome-box">
      <h1>Welcome!</h1>
      <p>Please login to continue</p>
    </div>

  </div>
</div>

</body>
</html>


