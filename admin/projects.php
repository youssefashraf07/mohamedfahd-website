<?php
/**
 * admin/projects.php
 * Lists all projects with Edit / Delete actions.
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/functions.php';

$activePage = 'projects';

// ---------------------------------------------------------
// Handle delete
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_id'])) {
    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        flash_set('danger', 'Invalid request. Please try again.');
        redirect('projects.php');
    }

    $id = (int) $_POST['delete_id'];

    $stmt = $pdo->prepare('SELECT image FROM projects WHERE id = :id');
    $stmt->execute([':id' => $id]);
    $project = $stmt->fetch();

    if ($project) {
        $deleteStmt = $pdo->prepare('DELETE FROM projects WHERE id = :id');
        $deleteStmt->execute([':id' => $id]);

        $imagePath = __DIR__ . '/../uploads/' . $project['image'];
        if (is_file($imagePath)) {
            unlink($imagePath);
        }

        flash_set('success', 'Project deleted successfully.');
    } else {
        flash_set('danger', 'Project not found.');
    }

    redirect('projects.php');
}

$projects = $pdo->query('SELECT id, title, description, image, created_at FROM projects ORDER BY created_at DESC')->fetchAll();
$flash    = flash_get();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Projects</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="stylesheet" href="../assets/css/style.css">
</head>
<body class="admin-body">

<div class="container-fluid">
  <div class="row">
    <?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>

    <main class="col-md-9 col-lg-10 p-4">
      <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">Projects</h2>
        <a href="project_form.php" class="btn btn-primary">
          <i class="fa-solid fa-plus me-1"></i> Add Project
        </a>
      </div>

      <?php if ($flash): ?>
        <div class="alert alert-<?= h($flash['type']) ?>"><?= h($flash['message']) ?></div>
      <?php endif; ?>

      <div class="card admin-card p-4">
        <?php if (empty($projects)): ?>
          <p class="text-muted mb-0">No projects yet. Click "Add Project" to create your first one.</p>
        <?php else: ?>
          <div class="table-responsive">
            <table class="table align-middle">
              <thead>
                <tr>
                  <th>Image</th>
                  <th>Title</th>
                  <th>Description</th>
                  <th>Added</th>
                  <th class="text-end">Actions</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($projects as $project): ?>
                  <tr>
                    <td><img src="../uploads/<?= h($project['image']) ?>" class="thumb-preview" alt=""></td>
                    <td><?= h($project['title']) ?></td>
                    <td><?= h(mb_strimwidth($project['description'], 0, 60, '…')) ?></td>
                    <td><?= h($project['created_at']) ?></td>
                    <td class="text-end">
                      <a href="project_form.php?id=<?= (int) $project['id'] ?>" class="btn btn-sm btn-outline-secondary">
                        <i class="fa-solid fa-pen"></i> Edit
                      </a>
                      <button type="button" class="btn btn-sm btn-outline-danger"
                              data-bs-toggle="modal"
                              data-bs-target="#deleteModal"
                              data-id="<?= (int) $project['id'] ?>"
                              data-title="<?= h($project['title']) ?>">
                        <i class="fa-solid fa-trash"></i> Delete
                      </button>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        <?php endif; ?>
      </div>
    </main>
  </div>
</div>

<!-- Delete confirmation modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-hidden="true">
  <div class="modal-dialog">
    <form method="POST" class="modal-content">
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">
      <input type="hidden" name="delete_id" id="deleteId" value="">

      <div class="modal-header">
        <h5 class="modal-title">Delete Project</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        Are you sure you want to delete "<strong id="deleteTitle"></strong>"? This cannot be undone.
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <button type="submit" class="btn btn-danger">Delete</button>
      </div>
    </form>
  </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
  document.getElementById('deleteModal').addEventListener('show.bs.modal', function (event) {
    const button = event.relatedTarget;
    document.getElementById('deleteId').value = button.getAttribute('data-id');
    document.getElementById('deleteTitle').textContent = button.getAttribute('data-title');
  });
</script>
</body>
</html>
