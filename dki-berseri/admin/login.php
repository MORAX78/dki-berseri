<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="UTF-8">
  <title>Login Admin | RPTRA DKI Berseri</title>
  <link rel="stylesheet" href="admin_dashboard.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<body>
<div class="login-wrapper">
  <form action="cek_login.php" method="POST" class="login-form">
    <div class="login-logo">
      <img src="uploads/berseri-logo.jpg" alt="Logo RPTRA" />
      <h2>Admin Login</h2>
    </div>
    <?php
    session_start();
    if (isset($_SESSION['error'])) {
      echo '<div class="login-error">'.$_SESSION['error'].'</div>';
      unset($_SESSION['error']);
    }
    ?>
    <div class="login-row">
      <i class="fas fa-user"></i>
      <input type="text" name="username" placeholder="Username" required>
    </div>
    <div class="login-row">
      <i class="fas fa-lock"></i>
      <input type="password" name="password" placeholder="Password" required>
    </div>
    <button type="submit" class="login-btn">Login</button>
    <div class="login-footer">
      <small>&copy; <?= date('Y') ?> RPTRA DKI Berseri</small>
    </div>
  </form>
</div>
</body>
</html>
