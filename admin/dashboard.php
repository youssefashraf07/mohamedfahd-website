<?php
/**
 * admin/dashboard.php
 * Overview screen: quick stats for projects and messages.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$activePage = 'dashboard';

$projectCount = $pdo->query('SELECT COUNT(*) FROM projects')->fetchColumn();
$messageCount = $pdo->query('SELECT COUNT(*) FROM messages')->fetchColumn();
$unreadCount  = $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();

$recentMessages = $pdo->query(
    'SELECT id, name, email, message, created_at FROM messages ORDER BY created_at DESC LIMIT 5'
)->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<div class="container-fluid">
  <div class="row">
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <main class="col-md-9 col-lg-10 p-4">
      <h2 class="mb-4">Welcome back, <?= h($_SESSION['admin_username']) ?> 👋</h2>

      <div class="row g-4 mb-4">
        <div class="col-md-4">
          <div class="card admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1">Total Projects</p>
                <h3 class="mb-0"><?= (int) $projectCount ?></h3>
              </div>
              <i class="fa-solid fa-diagram-project fa-2x text-primary"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1">Total Messages</p>
                <h3 class="mb-0"><?= (int) $messageCount ?></h3>
              </div>
              <i class="fa-solid fa-envelope fa-2x text-success"></i>
            </div>
          </div>
        </div>

        <div class="col-md-4">
          <div class="card admin-card p-4">
            <div class="d-flex justify-content-between align-items-center">
              <div>
                <p class="text-muted mb-1">Unread Messages</p>
                <h3 class="mb-0"><?= (int) $unreadCount ?></h3>
              </div>
              <i class="fa-solid fa-envelope-open-text fa-2x text-danger"></i>
            </div>
          </div>
        </div>
      </div>

      <div class="card admin-card p-4">
        <h5 class="mb-3">Recent Messages</h5>

        <?php if (empty($recentMessages)): ?>
          <p class="text-muted mb-0">No messages yet.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>Name</th>
                  <th>Email</th>
                  <th>Message</th>
                  <th>Date</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recentMessages as $msg): ?>
                  <tr>
                    <td><?= h($msg['name']) ?></td>
                    <td><?= h($msg['email']) ?></td>
                    <td><?= h(mb_strimwidth($msg['message'], 0, 60, '…')) ?></td>
                    <td><?= h($msg['created_at']) ?></td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
          <a href="messages.php" class="btn btn-sm btn-outline-primary">View all messages</a>
        <?php endif; ?>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
