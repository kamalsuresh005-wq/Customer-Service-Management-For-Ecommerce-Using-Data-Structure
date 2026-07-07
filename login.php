<?php
require_once 'auth.php';

if (isLoggedIn()) {
    header('Location: index.php');
    exit();
}

$error = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $redirect = $_POST['redirect'] ?? 'index.php';

    if (verifyAdminLogin($username, $password)) {
        $_SESSION['is_logged_in'] = true;
        $_SESSION['username'] = $username;
        header('Location: ' . $redirect);
        exit();
    }

    $error = 'Invalid username or password.';
}

$redirectTarget = $_GET['redirect'] ?? 'index.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>ShopEase Admin | Login</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="standalone">
  <div class="standalone-header">
    <div class="brand-mark">🛒</div>
    <div>
      <div class="brand-name">ShopEase</div>
      <div class="brand-sub">Customer Care System</div>
    </div>
  </div>

  <div class="standalone-body">
    <div class="login-shell">
      <div class="login-hero">
        <div class="hero-badge">Secure Access</div>
        <h1>Welcome back to ShopEase</h1>
        <p>Manage customer service, complaints, and records from one elegant dashboard.</p>
      </div>

      <div class="login-card">
        <div class="result-icon">🔐</div>
        <h2>Admin Login</h2>
        <p class="sub">Please sign in to continue.</p>

        <?php if ($error !== ''): ?>
          <div class="tip-box error-box">
            <span class="tip-icon">⚠️</span>
            <div><?= htmlspecialchars($error) ?></div>
          </div>
        <?php endif; ?>

        <form action="login.php" method="POST" class="login-form">
          <input type="hidden" name="redirect" value="<?= htmlspecialchars($redirectTarget) ?>" />
          <div class="form-group">
            <label for="username">Username</label>
            <input type="text" id="username" name="username" placeholder="Enter username" required />
          </div>
          <div class="form-group">
            <label for="password">Password</label>
            <input type="password" id="password" name="password" placeholder="Enter password" required />
          </div>
          <button type="submit" class="btn btn-primary login-btn">Login</button>
        </form>
      </div>
    </div>
  </div>
</body>
</html>
