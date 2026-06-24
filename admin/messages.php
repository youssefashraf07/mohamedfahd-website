<?php
/**
 * admin/messages.php
 * View contact form submissions stored in the database.
 * Supports marking as read and deleting individual messages.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$activePage = 'messages';

// ---------------------------------------------------------
// Handle actions (mark as read / delete)
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request. Please try again.');
        redirect('messages.php');
    }

    if (isset($_POST['delete_all'])) {
        $pdo->prepare('DELETE FROM messages')->execute();
        flash_set('success', 'All messages deleted.');
    } elseif (isset($_POST['mark_all_read'])) {
        $pdo->prepare('UPDATE messages SET is_read = 1 WHERE is_read = 0')->execute();
        flash_set('success', 'All messages marked as read.');
    } elseif (isset($_POST['delete_id'])) {
        $id = (int) $_POST['delete_id'];
        $stmt = $pdo->prepare('DELETE FROM messages WHERE id = :id');
        $stmt->execute([':id' => $id]);
        flash_set('success', 'Message deleted.');
    } elseif (isset($_POST['mark_read_id'])) {
        $id = (int) $_POST['mark_read_id'];
        $stmt = $pdo->prepare('UPDATE messages SET is_read = 1 WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }

    redirect('messages.php');
}

$messages = $pdo->query('SELECT * FROM messages ORDER BY created_at DESC')->fetchAll();
$flash    = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Messages</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<div class="container-fluid">
  <div class="row">
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <main class="col-md-9 col-lg-10 p-4">
      <h2 class="mb-4">Messages</h2>

      <?php if (!empty($messages)): ?>
        <div class="mb-3 d-flex flex-wrap gap-2">
          <form method="POST" class="m-0">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <button type="submit" name="mark_all_read" class="btn btn-sm btn-outline-success">
              <i class="fa-solid fa-check-double"></i> Mark All as Read
            </button>
          </form>
          <form method="POST" class="m-0" onsubmit="return confirm('Delete all messages? This cannot be undone.');">
            <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
            <button type="submit" name="delete_all" class="btn btn-sm btn-outline-danger">
              <i class="fa-solid fa-trash"></i> Delete All
            </button>
          </form>
        </div>
      <?php endif; ?>

      <?php if ($flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
      <?php endif; ?>

      <?php if (empty($messages)): ?>
        <div class="card admin-card p-4">
          <p class="text-muted mb-0">No messages received yet.</p>
        </div>
      <?php else: ?>
        <div class="row g-3">
          <?php foreach ($messages as $msg): ?>
            <div class="col-12">
              <div class="card admin-card p-3 <?= $msg['is_read'] ? '' : 'border-start border-4 border-primary' ?>">
                <div class="d-flex justify-content-between align-items-start flex-wrap gap-2">
                  <div>
                    <h6 class="mb-1">
                      <?= h($msg['name']) ?>
                      <?php if (!$msg['is_read']): ?>
                        <span class="badge badge-unread rounded-pill">New</span>
                      <?php endif; ?>
                    </h6>
                    <p class="text-muted mb-2" style="font-size: 0.85rem;">
                      <?= h($msg['email']) ?> &middot; <?= h($msg['created_at']) ?>
                    </p>
                    <p class="mb-0"><?= nl2br(h($msg['message'])) ?></p>
                  </div>

                  <div class="d-flex gap-2">
                    <?php if (!$msg['is_read']): ?>
                      <form method="POST">
                        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                        <input type="hidden" name="mark_read_id" value="<?= (int) $msg['id'] ?>">
                        <button type="submit" class="btn btn-sm btn-outline-success">
                          <i class="fa-solid fa-check"></i> Mark as Read
                        </button>
                      </form>
                    <?php endif; ?>

                    <form method="POST" onsubmit="return confirm('Delete this message?');">
                      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
                      <input type="hidden" name="delete_id" value="<?= (int) $msg['id'] ?>">
                      <button type="submit" class="btn btn-sm btn-outline-danger">
                        <i class="fa-solid fa-trash"></i>
                      </button>
                    </form>
                  </div>
                </div>
              </div>
            </div>
          <?php endforeach; ?>
        </div>
      <?php endif; ?>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
