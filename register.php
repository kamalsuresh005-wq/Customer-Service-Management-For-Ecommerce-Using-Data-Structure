<?php
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ShopEase Admin | Register Customer</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <aside class="sidebar">
    <div class="sidebar-brand">
      <span class="brand-icon">🛒</span>
      <div>
        <div class="brand-name">ShopEase</div>
        <div class="brand-sub">System</div>
      </div>
    </div>
    <nav class="sidebar-nav">
      <span class="nav-label">Main</span>
      <a href="index.php" class="nav-link">▣ Dashboard</a>
      <a href="register.php" class="nav-link active">＋ Add Customer</a>
      <a href="complaint.php" class="nav-link">✎ Add Complaint</a>
      <a href="records.php" class="nav-link">≡ View Records</a>
    </nav>
    <div class="sidebar-footer">
      <div class="admin-badge">
        <div class="admin-avatar">A</div>
        <div>
          <div class="admin-name">Admin</div>
          <div class="admin-role">User</div>
        </div>
      </div>
      <a href="logout.php" class="logout-link">Logout</a>
    </div>
  </aside>

  <main class="main">
    <div class="topbar">
      <div>
        <h1 class="page-title">Register Customer</h1>
        <p class="page-sub">Add a new customer</p>
      </div>
    </div>

    <section class="section-block">
      <div class="form-card">
        <div class="form-header">
          <span class="form-icon">👤</span>
          <div>
            <h2>New Customer</h2>
            <p>Enter customer information</p>
          </div>
        </div>

        <form action="process.php" method="POST">
          <input type="hidden" name="form_type" value="register" />

          <div class="form-row">
            <div class="form-group">
              <label for="name">Full Name</label>
              <input type="text" id="name" name="name" placeholder="e.g. John Smith" required />
            </div>
            <div class="form-group">
              <label for="phone">Phone Number</label>
              <input type="tel" id="phone" name="phone" placeholder="e.g. 555-1234567" required />
            </div>
          </div>

          <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3" placeholder="Enter full address" required></textarea>
          </div>

          <div class="form-actions">
            <a href="index.php" class="btn btn-ghost">← Cancel</a>
            <button type="submit" class="btn btn-primary">Register Customer</button>
          </div>
        </form>
      </div>
    </section>

    <section class="section-block">
      <div class="tip-box">
        <span class="tip-icon">💡</span>
        <div>
          <strong>Tip:</strong> Fill in all the information carefully before registering a customer.
        </div>
      </div>
    </section>
  </main>
</body>
</html>
