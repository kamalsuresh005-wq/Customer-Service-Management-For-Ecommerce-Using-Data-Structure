<?php
require_once 'auth.php';
requireLogin();

/*
 * ================================================================
 *  process.php — ShopEase Admin Panel
 *  Handles form submissions from:
 *    - register.html  (Customer Registration)
 *    - complaint.html (Complaint / Review Logging)
 *
 *  No database used. Submitted data is displayed back on screen.
 *  All output is styled to match the admin panel look.
 * ================================================================
 */

/* ---------- Helper: Sanitize user input ---------- */
function clean($val) {
    return htmlspecialchars(trim($val));
}

/* ---------- Helper: Generate a ticket/ref number ---------- */
function genRef($prefix = "TKT") {
    return $prefix . "-" . strtoupper(substr(md5(uniqid()), 0, 6));
}

/* ---------- Helper: Save customer data ---------- */
function saveCustomer($custId, $name, $phone, $address, $ref) {
    $file = 'data/customers.json';
    if (!is_dir('data')) {
        mkdir('data', 0777, true);
    }
    
    $customers = [];
    if (file_exists($file)) {
        $customers = json_decode(file_get_contents($file), true) ?? [];
    }
    
    $customers[] = [
        'id' => $custId,
        'ref' => $ref,
        'name' => $name,
        'phone' => $phone,
        'address' => $address,
        'status' => 'Active',
        'date' => date('Y-m-d H:i:s')
    ];
    
    file_put_contents($file, json_encode($customers, JSON_PRETTY_PRINT));
}

/* ---------- Helper: Save complaint data ---------- */
function saveComplaint($custId, $cname, $type, $priority, $desc, $ticket, $queuePos) {
    $file = 'data/complaints.json';
    if (!is_dir('data')) {
        mkdir('data', 0777, true);
    }
    
    $complaints = [];
    if (file_exists($file)) {
        $complaints = json_decode(file_get_contents($file), true) ?? [];
    }
    
    $complaints[] = [
        'ticket' => $ticket,
        'cid' => $custId,
        'cname' => $cname,
        'type' => $type,
        'priority' => $priority,
        'description' => $desc,
        'status' => 'Pending',
        'queue' => $queuePos,
        'date' => date('Y-m-d H:i:s')
    ];
    
    file_put_contents($file, json_encode($complaints, JSON_PRETTY_PRINT));
}

/* ---------- Helper: Priority badge HTML ---------- */
function priorityBadge($p) {
    $map = [
        'High'   => ['class' => 'high',   'icon' => '🔴'],
        'Medium' => ['class' => 'medium', 'icon' => '🟡'],
        'Low'    => ['class' => 'low',    'icon' => '🟢'],
    ];
    $v = $map[$p] ?? ['class' => 'low', 'icon' => '⚪'];
    return "<span class='badge {$v['class']}'>{$v['icon']} {$p}</span>";
}

/* ---------- Redirect if accessed directly ---------- */
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: index.php");
    exit();
}

$formType = clean($_POST["form_type"] ?? "");
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>ShopEase Admin | Confirmation</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="standalone">

  <!-- Slim header (no sidebar on result pages) -->
  <div class="standalone-header">
    <span style="font-size:1.6rem;">🛒</span>
    <div>
      <div class="brand-name" style="font-weight:bold;font-size:1rem;color:#ffffff;">ShopEase</div>
      <div class="brand-sub" style="font-size:0.7rem;color:#cccccc;margin-top:3px;">System</div>
    </div>
  </div>

  <div class="standalone-body">

  <?php
  /* ============================================================
     FORM TYPE 1: CUSTOMER REGISTRATION
  ============================================================ */
  if ($formType === "register"):
      $name    = clean($_POST["name"]    ?? "");
      $phone   = clean($_POST["phone"]   ?? "");
      $address = clean($_POST["address"] ?? "");
      $custId  = rand(1001, 9999);
      $ref     = genRef("CST");
      
      // Save the customer
      saveCustomer($custId, $name, $phone, $address, $ref);
  ?>

  <div class="result-wrap">
    <div class="result-card">
      <div class="result-icon">✅</div>
      <h2>Customer Registered</h2>
      <p class="sub">The customer record has been created successfully.</p>

      <table class="result-table">
        <tr>
          <td>Reference No.</td>
          <td><strong><?= $ref ?></strong></td>
        </tr>
        <tr>
          <td>Customer ID</td>
          <td>
            <span class="id-badge"><?= $custId ?></span>
          </td>
        </tr>
        <tr>
          <td>Full Name</td>
          <td><?= $name ?></td>
        </tr>
        <tr>
          <td>Phone Number</td>
          <td><?= $phone ?></td>
        </tr>
        <tr>
          <td>Address</td>
          <td><?= $address ?></td>
        </tr>
        <tr>
          <td>Status</td>
          <td><span class="badge active">Active</span></td>
        </tr>
      </table>

      <div class="tip-box" style="margin-bottom:24px;">
        <span class="tip-icon">💡</span>
        <div>
          <strong>Success!</strong> Customer registered successfully with ID <strong><?= $custId ?></strong>.
        </div>
      </div>

      <div class="result-actions">
        <a href="index.php"      class="btn btn-ghost">← Dashboard</a>
        <a href="register.php"   class="btn btn-primary">+ Add Another</a>
        <a href="complaint.php?customer_id=<?= $custId ?>&customer_name=<?= urlencode($name) ?>"  class="btn btn-ghost">Log Complaint</a>
      </div>
    </div>
  </div>

  <?php
  /* ============================================================
     FORM TYPE 2: COMPLAINT / REVIEW
  ============================================================ */
  elseif ($formType === "complaint"):
      $custId   = clean($_POST["customer_id"]   ?? "");
      $cname    = clean($_POST["customer_name"] ?? "");
      $type     = clean($_POST["type"]          ?? "");
      $priority = clean($_POST["priority"]      ?? "Low");
      $desc     = clean($_POST["description"]   ?? "");
      $ticket   = genRef("TKT");
      $queuePos = rand(1, 8);
      
      // Save the complaint
      saveComplaint($custId, $cname, $type, $priority, $desc, $ticket, $queuePos);
  ?>

  <div class="result-wrap">
    <div class="result-card">
      <div class="result-icon">📋</div>
      <h2>Complaint Logged</h2>
      <p class="sub">The complaint has been recorded. Ticket created.</p>

      <table class="result-table">
        <tr>
          <td>Ticket No.</td>
          <td><strong><?= $ticket ?></strong></td>
        </tr>
        <tr>
          <td>Customer ID</td>
          <td><span class="id-badge"><?= $custId ?></span></td>
        </tr>
        <tr>
          <td>Customer Name</td>
          <td><?= $cname ?></td>
        </tr>
        <tr>
          <td>Type</td>
          <td><?= $type ?></td>
        </tr>
        <tr>
          <td>Priority</td>
          <td><?= priorityBadge($priority) ?></td>
        </tr>
        <tr>
          <td>Description</td>
          <td><?= $desc ?></td>
        </tr>
        <tr>
          <td>Status</td>
          <td><span class="badge pending">Pending</span></td>
        </tr>
        <tr>
          <td>Queue Position</td>
          <td><strong>#<?= $queuePos ?></strong> in service queue</td>
        </tr>
      </table>

      <div class="tip-box" style="margin-bottom:24px;">
        <span class="tip-icon">💡</span>
        <div>
          <strong>Success!</strong> Complaint logged with ticket <strong><?= $ticket ?></strong> and queue position <strong>#<?= $queuePos ?></strong>.
        </div>
      </div>

      <div class="result-actions">
        <a href="index.php"     class="btn btn-ghost">← Dashboard</a>
        <a href="complaint.php" class="btn btn-primary">+ Log Another</a>
        <a href="records.php"    class="btn btn-ghost">View Records</a>
      </div>
    </div>
  </div>

  <?php
  /* ============================================================
     FALLBACK: Unknown form type
  ============================================================ */
  else: ?>

  <div class="result-wrap">
    <div class="result-card">
      <div class="result-icon">❌</div>
      <h2>Invalid Submission</h2>
      <p class="sub">Something went wrong. Please go back and try again.</p>
      <div class="result-actions">
        <a href="index.php" class="btn btn-primary">← Back to Dashboard</a>
      </div>
    </div>
  </div>

  <?php endif; ?>

  </div><!-- end standalone-body -->

</body>
</html>
