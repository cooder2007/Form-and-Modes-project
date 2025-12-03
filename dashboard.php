<?php
/**
 * dashboard.php
 * Admin dashboard to display submitted form entries.
 * Requires prior login via login.php (session check).
 *
 * This page also includes the same theme toggle (client-side).
 */

session_start();

// If not logged in, redirect to login.html
if (empty($_SESSION['is_admin'])) {
    header('Location: login.html');
    exit;
}

require_once 'config.php';

try {
    $pdo = getPDO();

    // Fetch all submissions, newest first
    $stmt = $pdo->query("SELECT * FROM submissions ORDER BY created_at DESC");
    $rows = $stmt->fetchAll();
} catch (Exception $e) {
    $rows = [];
    error_log("DB Fetch Error: " . $e->getMessage());
}

?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Admin Dashboard — Submissions</title>
  <link rel="stylesheet" href="style.css" />
</head>
<body class="dark">
  <header>
    <h2>Admin Dashboard</h2>

    <!-- Toggle -->
    <div class="theme-toggle" id="themeToggle">
      <div class="toggle-circle">
        <img id="toggleIcon" src="dark.png" alt="mode icon" />
      </div>
      <span id="modeText">Dark</span>
    </div>
  </header>

  <main class="form-container">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:12px;">
      <h3>All Submissions</h3>
      <div>
        <!-- Simple logout link -->
        <a href="logout.php" style="color:inherit;">Logout</a>
      </div>
    </div>

    <?php if (empty($rows)): ?>
      <p>No submissions yet.</p>
    <?php else: ?>

      <!-- Table-like listing -->
      <div class="data-list">
        <!-- Header row -->
        <div class="data-row header">
          <div>ID</div>
          <div>Username</div>
          <div>Email</div>
          <div>Vanity URL</div>
          <div>Amount</div>
          <div>Server</div>
          <div>Description</div>
          <div>Created At</div>
        </div>

        <?php foreach ($rows as $r): ?>
          <div class="data-row">
            <div><?php echo htmlspecialchars($r['id']); ?></div>
            <div><?php echo htmlspecialchars($r['username']); ?></div>
            <div><?php echo htmlspecialchars($r['email']); ?></div>
            <div><?php echo htmlspecialchars($r['vanity_url']); ?></div>
            <div><?php echo htmlspecialchars($r['amount']); ?></div>
            <div><?php echo htmlspecialchars($r['server_user'] . '@' . $r['server_host']); ?></div>
            <div><?php echo nl2br(htmlspecialchars($r['description'])); ?></div>
            <div><?php echo htmlspecialchars($r['created_at']); ?></div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </main>

  <script src="script.js"></script>
</body>
</html>

<style>
/* Small table styles specific to dashboard (added inline so CSS file still central) */
.data-list { margin-top: 8px; border-radius:8px; overflow:hidden; }
.data-row {
  display: grid;
  grid-template-columns: 40px 110px 180px 150px 80px 120px 1fr 160px;
  gap:8px;
  padding:10px;
  align-items:start;
  border-bottom:1px solid rgba(0,0,0,0.06);
  font-size:13px;
}
.data-row.header {
  font-weight:bold;
  background: rgba(0,0,0,0.08);
}
body.light .data-row.header { background: rgba(0,0,0,0.03); }
.data-row div { overflow: hidden; text-overflow: ellipsis; white-space: nowrap; }
</style>
