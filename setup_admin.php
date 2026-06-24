<?php
/**
 * setup_admin.php
 * RUN THIS ONCE in your browser to create your admin account, then DELETE
 * this file immediately. It exists only so the password hash is generated
 * correctly by PHP itself (never paste a hardcoded hash from elsewhere).
 *
 * URL example: http://localhost/engineer-portfolio/setup_admin.php
 */

require_once __DIR__ . '/includes/db.php';

$message = '';
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || strlen($password) < 8) {
        $message = 'Username is required and password must be at least 8 characters.';
    } else {
        $existing = $pdo->prepare('SELECT id FROM admins WHERE username = :u');
        $existing->execute([':u' => $username]);

        if ($existing->fetch()) {
            $message = 'That username already exists. Choose another or delete it from the database first.';
        } else {
            $hash = password_hash($password, PASSWORD_BCRYPT);
            $stmt = $pdo->prepare('INSERT INTO admins (username, password_hash) VALUES (:u, :p)');
            $stmt->execute([':u' => $username, ':p' => $hash]);
            $success = true;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Setup Admin Account</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5" style="max-width: 480px;">
  <div class="card p-4 shadow-sm">
    <h4 class="mb-3">Create Admin Account</h4>

    <?php if ($success): ?>
      <div class="alert alert-success">
        Admin account created successfully! You can now log in at
        <a href="admin/login.php">admin/login.php</a>.
      </div>
      <div class="alert alert-warning mb-0">
        <strong>Important:</strong> Delete this file (<code>setup_admin.php</code>) from your server now.
      </div>
    <?php else: ?>
      <?php if ($message): ?>
        <div class="alert alert-danger"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <form method="POST">
        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required>
        </div>
        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" minlength="8" required>
          <small class="text-muted">Minimum 8 characters.</small>
        </div>
        <button type="submit" class="btn btn-primary w-100">Create Admin Account</button>
      </form>
    <?php endif; ?>
  </div>
</div>
</body>
</html>
