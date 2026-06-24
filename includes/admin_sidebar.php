<?php
/** includes/admin_sidebar.php — expects $activePage to be set by the parent page */
$activePage = $activePage ?? '';

// Count unread messages for the sidebar badge.
$unreadCount = $pdo->query('SELECT COUNT(*) FROM messages WHERE is_read = 0')->fetchColumn();
?>
<div class="col-md-3 col-lg-2 admin-sidebar p-3">
  <h5 class="text-white mb-4"><i class="fa-solid fa-screwdriver-wrench"></i> Admin Panel</h5>

  <a href="dashboard.php" class="<?= $activePage === 'dashboard' ? 'active' : '' ?>">
    <i class="fa-solid fa-gauge me-2"></i> Dashboard
  </a>
  <a href="projects.php" class="<?= $activePage === 'projects' ? 'active' : '' ?>">
    <i class="fa-solid fa-diagram-project me-2"></i> Projects
  </a>
  <a href="messages.php" class="<?= $activePage === 'messages' ? 'active' : '' ?>">
    <i class="fa-solid fa-envelope me-2"></i> Messages
    <?php if ($unreadCount > 0): ?>
      <span class="badge badge-unread rounded-pill ms-1"><?= (int) $unreadCount ?></span>
    <?php endif; ?>
  </a>
  <a href="../index.php" target="_blank">
    <i class="fa-solid fa-arrow-up-right-from-square me-2"></i> View Site
  </a>
  <a href="logout.php" class="text-danger">
    <i class="fa-solid fa-right-from-bracket me-2"></i> Logout
  </a>
</div>
