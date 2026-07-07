<?php
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ShopEase Admin | Log Complaint</title>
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
      <a href="register.php" class="nav-link">＋ Add Customer</a>
      <a href="complaint.php" class="nav-link active">✎ Add Complaint</a>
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
        <h1 class="page-title">Log Complaint</h1>
        <p class="page-sub">Record a complaint from a customer</p>
      </div>
    </div>

    <section class="section-block">
      <div class="form-card">
        <div class="form-header">
          <span class="form-icon">📝</span>
          <div>
            <h2>Complaint Form</h2>
            <p>Record a complaint or review</p>
          </div>
        </div>

        <form action="process.php" method="POST">
          <input type="hidden" name="form_type" value="complaint" />

          <div class="form-row">
            <div class="form-group">
              <label for="cid">Customer ID</label>
              <input type="number" id="cid" name="customer_id" placeholder="e.g. 101" required />
            </div>
            <div class="form-group">
              <label for="cname">Customer Name</label>
              <input type="text" id="cname" name="customer_name" placeholder="e.g. John Smith" required />
            </div>
          </div>

          <div class="form-group">
            <label for="type">Type</label>
            <select id="type" name="type" required>
              <option value="">-- Select Type --</option>
              <option value="Complaint">Complaint</option>
              <option value="Review">Review / Feedback</option>
              <option value="Return Request">Return Request</option>
              <option value="Refund Request">Refund Request</option>
              <option value="Delivery Issue">Delivery Issue</option>
              <option value="Other">Other</option>
            </select>
          </div>

          <div class="form-group">
            <label for="priority">Priority Level</label>
            <select id="priority" name="priority" required>
              <option value="">-- Select Priority --</option>
              <option value="High">🔴 High — Needs Immediate Attention</option>
              <option value="Medium">🟡 Medium — Handle Soon</option>
              <option value="Low">🟢 Low — No Rush</option>
            </select>
          </div>

          <div class="form-group">
            <label for="description">Description</label>
            <textarea id="description" name="description" rows="4" placeholder="Describe the complaint..." required></textarea>
          </div>

          <div class="form-actions">
            <a href="index.php" class="btn btn-ghost">← Cancel</a>
            <button type="submit" class="btn btn-primary">Log Complaint</button>
          </div>
        </form>
      </div>
    </section>

    <section class="section-block">
      <div class="tip-box">
        <span class="tip-icon">💡</span>
        <div>
          <strong>Tip:</strong> Make sure all complaint details are accurate and complete before logging.
        </div>
      </div>
    </section>
  </main>
</body>
</html>
