<?php
/**
 * admin/login.php
 * Admin authentication. Passwords are verified with password_verify()
 * against bcrypt hashes — never stored or compared in plain text.
 */

require_once __DIR__ . '/../includes/session.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

// Already logged in? Go straight to dashboard.
if (!empty($_SESSION['admin_id'])) {
    redirect('dashboard.php');
}

$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($username === '' || $password === '') {
        $errors[] = 'Please enter both username and password.';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare('SELECT id, username, password_hash FROM admins WHERE username = :username LIMIT 1');
        $stmt->execute([':username' => $username]);
        $admin = $stmt->fetch();

        // Always run password_verify even if the user isn't found,
        // using a dummy hash, to avoid timing differences that reveal
        // whether a username exists.
        $hashToCheck = $admin['password_hash'] ?? '$2y$10$invalidinvalidinvalidinvalidinvalidinva';
        $isValid     = password_verify($password, $hashToCheck);

        if ($admin && $isValid) {
            session_regenerate_id(true);
            $_SESSION['admin_id']           = $admin['id'];
            $_SESSION['admin_username']     = $admin['username'];
            $_SESSION['last_regeneration']  = time();
            redirect('dashboard.php');
        } else {
            $errors[] = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body>

<div class="login-wrapper">
  <div class="card login-card shadow p-4">
    <div class="card-body">
      <h3 class="text-center mb-4"><i class="fa-solid fa-lock"></i> Admin Login</h3>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
              <li><?= h($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form method="POST" novalidate>
        <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

        <div class="mb-3">
          <label class="form-label">Username</label>
          <input type="text" name="username" class="form-control" required autofocus>
        </div>

        <div class="mb-3">
          <label class="form-label">Password</label>
          <input type="password" name="password" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-primary w-100">Login</button>
      </form>

      <p class="text-center text-muted mt-3 mb-0" style="font-size: 0.85rem;">
        <a href="../index.php">&larr; Back to portfolio</a>
      </p>
    </div>
  </div>
</div>

</body>
</html>
