<?php
require_once 'auth.php';
requireLogin();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ShopEase Admin | Dashboard</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- ===== SIDEBAR ===== -->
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
      <a href="index.php" class="nav-link active">
        <span class="nav-icon">▣</span> Dashboard
      </a>
      <a href="register.php" class="nav-link">
        <span class="nav-icon">＋</span> Add Customer
      </a>
      <a href="complaint.php" class="nav-link">
        <span class="nav-icon">✎</span> Add Complaint
      </a>
      <a href="records.php" class="nav-link">
        <span class="nav-icon">≡</span> View Records
      </a>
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

  <!-- ===== MAIN CONTENT ===== -->
  <main class="main">

    <div class="topbar professional-topbar">
      <div class="topbar-heading">
        <div class="topbar-badge">Customer Care Center</div>
        <h1 class="page-title page-title-fancy">🛒 ShopEase</h1>
        <p class="page-sub page-quote">“Happy customers are the heartbeat of every great service.”</p>
        <p class="page-quote">Deliver support with care, turn every issue into a loyal customer story.</p>
      </div>
      <div class="topbar-right">
        <div class="status-pill"><span class="status-dot"></span> System Online</div>
      </div>
    </div>

    <div class="stats-grid">
      <?php
        // Read customer count
        $customersFile = 'data/customers.json';
        $totalCustomers = 0;
        if (file_exists($customersFile)) {
          $customers = json_decode(file_get_contents($customersFile), true) ?? [];
          $totalCustomers = count($customers);
        }

        // Read complaint statistics
        $complaintsFile = 'data/complaints.json';
        $openComplaints = 0;
        $resolvedComplaints = 0;
        $queueSize = 0;
        if (file_exists($complaintsFile)) {
          $complaints = json_decode(file_get_contents($complaintsFile), true) ?? [];
          foreach ($complaints as $complaint) {
            if ($complaint['status'] === 'Pending') {
              $openComplaints++;
            } elseif ($complaint['status'] === 'Resolved') {
              $resolvedComplaints++;
            }
            $queueSize = max($queueSize, $complaint['queue'] ?? 0);
          }
        }
      ?>
      <div class="stat-card">
        <div class="stat-icon">👥</div>
        <div class="stat-info">
          <div class="stat-number"><?php echo $totalCustomers; ?></div>
          <div class="stat-label">Total Customers</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">📋</div>
        <div class="stat-info">
          <div class="stat-number"><?php echo $openComplaints; ?></div>
          <div class="stat-label">Open Complaints</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">✔</div>
        <div class="stat-info">
          <div class="stat-number"><?php echo $resolvedComplaints; ?></div>
          <div class="stat-label">Resolved</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon">⏳</div>
        <div class="stat-info">
          <div class="stat-number"><?php echo $queueSize; ?></div>
          <div class="stat-label">In Queue</div>
        </div>
      </div>
    </div>

    <section class="section-block">
      <div class="section-heading">
        <h2 class="section-title">Quick Actions</h2>
        <p class="section-subtitle">Manage support work efficiently</p>
      </div>
      <div class="action-grid">
        <a href="register.php" class="action-card">
          <div class="action-icon">👤</div>
          <div class="action-text">
            <strong>Register Customer</strong>
            <p>Add a new customer to the system</p>
          </div>
          <span class="action-arrow">→</span>
        </a>
        <a href="complaint.php" class="action-card">
          <div class="action-icon">📝</div>
          <div class="action-text">
            <strong>Log Complaint</strong>
            <p>Record a new complaint or review</p>
          </div>
          <span class="action-arrow">→</span>
        </a>
        <a href="records.php" class="action-card">
          <div class="action-icon">📊</div>
          <div class="action-text">
            <strong>View All Records</strong>
            <p>Browse customers and complaints</p>
          </div>
          <span class="action-arrow">→</span>
        </a>
      </div>
    </section>

    <section class="section-block insight-panel">
      <div class="insight-card">
        <h3>Service Summary</h3>
        <p>Monitor customer activity and complaint flow from one place.</p>
      </div>
      <div class="insight-card">
        <h3>Admin Focus</h3>
        <p>Keep pending requests visible and resolve them quickly.</p>
      </div>
    </section>

  </main>
</body>
</html>
