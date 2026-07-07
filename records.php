<?php
require_once 'auth.php';
requireLogin();

$customersFile = 'data/customers.json';
$complaintsFile = 'data/complaints.json';

if (isset($_GET['delete_customer']) && is_numeric($_GET['delete_customer'])) {
  $deleteId = (int)$_GET['delete_customer'];
  if (file_exists($customersFile)) {
    $customers = json_decode(file_get_contents($customersFile), true) ?? [];
    $updatedCustomers = [];
    $deleted = false;

    foreach ($customers as $customer) {
      if ((int)($customer['id'] ?? 0) === $deleteId) {
        $deleted = true;
        continue;
      }
      $updatedCustomers[] = $customer;
    }

    if ($deleted) {
      file_put_contents($customersFile, json_encode($updatedCustomers, JSON_PRETTY_PRINT));
      header('Location: records.php?deleted=1');
      exit();
    }
  }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ShopEase Admin | Records</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body>

  <!-- SIDEBAR -->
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
      <a href="index.php"     class="nav-link">▣ Dashboard</a>
      <a href="register.php"  class="nav-link">＋ Add Customer</a>
      <a href="complaint.php" class="nav-link">✎ Add Complaint</a>
      <a href="records.php"    class="nav-link active">≡ View Records</a>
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

  <!-- MAIN -->
  <main class="main">
    <div class="topbar professional-topbar">
      <div>
        <div class="topbar-badge">Operations Center</div>
        <h1 class="page-title">All Records</h1>
        <p class="page-sub">View all customer and complaint records</p>
      </div>
    </div>

    <!-- CUSTOMERS TABLE -->
    <section class="section-block">
      <div class="table-header">
        <h2 class="section-title">Customer Records</h2>
        <a href="register.php" class="btn btn-primary btn-sm">+ Add Customer</a>
      </div>

      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Customer ID</th>
              <th>Name</th>
              <th>Phone</th>
              <th>Address</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $customersFile = 'data/customers.json';
              if (file_exists($customersFile)) {
                $customers = json_decode(file_get_contents($customersFile), true) ?? [];
                if (count($customers) > 0) {
                  foreach ($customers as $c) {
                    echo "<tr>";
                    echo "<td><span class='id-badge'>" . htmlspecialchars($c['id']) . "</span></td>";
                    echo "<td>" . htmlspecialchars($c['name']) . "</td>";
                    echo "<td>" . htmlspecialchars($c['phone']) . "</td>";
                    echo "<td>" . htmlspecialchars($c['address']) . "</td>";
                    echo "<td><span class='badge active'>" . htmlspecialchars($c['status']) . "</span></td>";
                    echo "<td><a href='records.php?delete_customer=" . (int)$c['id'] . "' class='btn btn-danger btn-sm' onclick='return confirm(\"Delete this customer record?\")'>Delete</a></td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='6' style='text-align:center;padding:20px;color:#999;'>No customer records yet</td></tr>";
                }
              } else {
                echo "<tr><td colspan='5' style='text-align:center;padding:20px;color:#999;'>No records</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <!-- COMPLAINTS TABLE -->
    <section class="section-block">
      <div class="table-header">
        <h2 class="section-title">Complaints & Reviews</h2>
        <a href="complaint.php" class="btn btn-primary btn-sm">+ Add Complaint</a>
      </div>

      <div class="table-wrapper">
        <table class="data-table">
          <thead>
            <tr>
              <th>Complaint ID</th>
              <th>Customer</th>
              <th>Type</th>
              <th>Priority</th>
              <th>Status</th>
              <th>Action</th>
            </tr>
          </thead>
          <tbody>
            <?php
              $complaintsFile = 'data/complaints.json';
              if (file_exists($complaintsFile)) {
                $complaints = json_decode(file_get_contents($complaintsFile), true) ?? [];
                if (count($complaints) > 0) {
                  foreach ($complaints as $index => $c) {
                    $priorityClass = $c['priority'] === 'High' ? 'high' : ($c['priority'] === 'Medium' ? 'medium' : 'low');
                    $icon = $c['priority'] === 'High' ? '🔴' : ($c['priority'] === 'Medium' ? '🟡' : '🟢');
                    $actionButton = '';
                    if ($c['status'] === 'Pending') {
                      $actionButton = "<a href='resolve.php?id=" . $index . "' class='btn btn-primary btn-sm' onclick='return confirm(\"Resolve this complaint?\")'>Resolve</a>";
                    }
                    echo "<tr>";
                    echo "<td><span class='id-badge'>" . htmlspecialchars($c['ticket']) . "</span></td>";
                    echo "<td>" . htmlspecialchars($c['cname']) . " (" . htmlspecialchars($c['cid']) . ")</td>";
                    echo "<td>" . htmlspecialchars($c['type']) . "</td>";
                    echo "<td><span class='badge " . $priorityClass . "'>" . $icon . " " . htmlspecialchars($c['priority']) . "</span></td>";
                    echo "<td><span class='badge pending'>" . htmlspecialchars($c['status']) . "</span></td>";
                    echo "<td>" . $actionButton . "</td>";
                    echo "</tr>";
                  }
                } else {
                  echo "<tr><td colspan='6' style='text-align:center;padding:20px;color:#999;'>No complaint records yet</td></tr>";
                }
              } else {
                echo "<tr><td colspan='5' style='text-align:center;padding:20px;color:#999;'>No records</td></tr>";
              }
            ?>
          </tbody>
        </table>
      </div>
    </section>

    <section class="section-block">
      <h2 class="section-title">Resolved Complaints</h2>
      <div class="stack-list">
        <?php
          $resolvedComplaints = array_filter($complaints, function($c) {
            return $c['status'] === 'Resolved';
          });
          $resolvedComplaints = array_reverse($resolvedComplaints); // Stack is LIFO, so reverse for display

          if (count($resolvedComplaints) > 0) {
            foreach ($resolvedComplaints as $index => $c) {
              $priorityClass = $c['priority'] === 'High' ? 'high' : ($c['priority'] === 'Medium' ? 'medium' : 'low');
              $icon = $c['priority'] === 'High' ? '🔴' : ($c['priority'] === 'Medium' ? '🟡' : '🟢');
              $stackPos = count($resolvedComplaints) - $index; // Stack position (top is highest)
              echo "<div class='stack-item'>";
              echo "<div class='stack-pos'>{$stackPos}</div>";
              echo "<div class='stack-info'>";
              echo "<strong>" . htmlspecialchars($c['ticket']) . "</strong> · " . htmlspecialchars($c['cname']) . " (" . htmlspecialchars($c['cid']) . ")";
              echo "<p>" . htmlspecialchars($c['type']) . " - " . htmlspecialchars($c['description']) . "</p>";
              echo "</div>";
              echo "<span class='badge " . $priorityClass . "'>" . $icon . " " . htmlspecialchars($c['priority']) . "</span>";
              echo "</div>";
            }
          } else {
            echo "<div style='text-align:center;padding:20px;color:#999;'>No resolved complaints yet</div>";
          }
        ?>
      </div>
    </section>

  </main>
</body>
</html>
