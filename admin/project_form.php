<?php
/**
 * admin/project_form.php
 * Shared form for both creating and editing a project.
 * If ?id=N is present and valid, the form is pre-filled and acts as an edit.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$activePage = 'projects';

$projectId = isset($_GET['id']) ? (int) $_GET['id'] : null;
$isEdit    = false;
$project   = ['title' => '', 'description' => '', 'image' => ''];
$errors    = [];

if ($projectId) {
    $stmt = $pdo->prepare('SELECT * FROM projects WHERE id = :id');
    $stmt->execute([':id' => $projectId]);
    $found = $stmt->fetch();

    if ($found) {
        $isEdit  = true;
        $project = $found;
    } else {
        flash_set('danger', 'Project not found.');
        redirect('projects.php');
    }
}

// ---------------------------------------------------------
// Handle form submission (create or update)
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid form submission. Please try again.';
    }

    $title       = trim($_POST['title'] ?? '');
    $description = trim($_POST['description'] ?? '');

    if ($title === '' || mb_strlen($title) > 150) {
        $errors[] = 'Title is required (max 150 characters).';
    }
    if ($description === '' || mb_strlen($description) > 2000) {
        $errors[] = 'Description is required (max 2000 characters).';
    }

    $newImage = null;
    if (!empty($_FILES['image']['name'])) {
        $newImage = handle_image_upload($_FILES['image'], $errors);
    } elseif (!$isEdit) {
        $errors[] = 'Please upload an image for this project.';
    }

    if (empty($errors)) {
        if ($isEdit) {
            $imageToSave = $newImage ?? $project['image'];

            $stmt = $pdo->prepare(
                'UPDATE projects SET title = :title, description = :description, image = :image WHERE id = :id'
            );
            $stmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':image'       => $imageToSave,
                ':id'          => $projectId,
            ]);

            // Remove old image file if a new one replaced it.
            if ($newImage && $project['image'] && $project['image'] !== $newImage) {
                $oldPath = __DIR__ . '/../uploads/' . $project['image'];
                if (is_file($oldPath)) {
                    unlink($oldPath);
                }
            }

            flash_set('success', 'Project updated successfully.');
        } else {
            $stmt = $pdo->prepare(
                'INSERT INTO projects (title, description, image) VALUES (:title, :description, :image)'
            );
            $stmt->execute([
                ':title'       => $title,
                ':description' => $description,
                ':image'       => $newImage,
            ]);

            flash_set('success', 'Project added successfully.');
        }

        redirect('projects.php');
    }

    // Keep submitted values on validation failure.
    $project['title']       = $title;
    $project['description'] = $description;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= $isEdit ? 'Edit Project' : 'Add Project' ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<div class="container-fluid">
  <div class="row">
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <main class="col-md-9 col-lg-10 p-4">
      <h2 class="mb-4"><?= $isEdit ? 'Edit Project' : 'Add New Project' ?></h2>

      <?php if (!empty($errors)): ?>
        <div class="alert alert-danger">
          <ul class="mb-0">
            <?php foreach ($errors as $error): ?>
              <li><?= h($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <div class="card admin-card p-4" style="max-width: 600px;">
        <form method="POST" enctype="multipart/form-data" novalidate>
          <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

          <div class="mb-3">
            <label class="form-label">Project Title</label>
            <input type="text" name="title" class="form-control" maxlength="150"
                   value="<?= h($project['title']) ?>" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4" maxlength="2000" required><?= h($project['description']) ?></textarea>
          </div>

          <div class="mb-3">
            <label class="form-label">Project Image <?= $isEdit ? '(leave empty to keep current image)' : '' ?></label>
            <input type="file" name="image" class="form-control" accept=".jpg,.jpeg,.png,.webp">
            <small class="text-muted">JPG, PNG or WEBP. Max 3MB.</small>
          </div>

          <?php if ($isEdit && $project['image']): ?>
            <div class="mb-3">
              <p class="form-label mb-1">Current image:</p>
              <img src="../uploads/<?= h($project['image']) ?>" class="thumb-preview" style="width:120px;height:120px;" alt="">
            </div>
          <?php endif; ?>

          <div class="d-flex gap-2">
            <button type="submit" class="btn btn-primary">
              <?= $isEdit ? 'Save Changes' : 'Add Project' ?>
            </button>
            <a href="projects.php" class="btn btn-outline-secondary">Cancel</a>
          </div>
        </form>
      </div>
    </main>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
