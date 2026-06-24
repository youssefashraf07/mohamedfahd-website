<?php
/**
 * index.php
 * Public portfolio homepage.
 * - Loads real projects from the database (no more hardcoded placeholders)
 * - Handles the contact form submission (validated + stored in MySQL)
 */

require_once __DIR__ . '/includes/session.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/functions.php';

$errors  = [];
$success = false;

// ---------------------------------------------------------
// Handle contact form submission
// ---------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['contact_submit'])) {

    if (!csrf_verify($_POST['csrf_token'] ?? null)) {
        $errors[] = 'Invalid form submission. Please refresh the page and try again.';
    }

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if ($name === '' || mb_strlen($name) > 100) {
        $errors[] = 'Please enter a valid name.';
    }
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Please enter a valid email address.';
    }
    if ($message === '' || mb_strlen($message) > 2000) {
        $errors[] = 'Please enter a message (max 2000 characters).';
    }

    if (empty($errors)) {
        $stmt = $pdo->prepare(
            'INSERT INTO messages (name, email, message) VALUES (:name, :email, :message)'
        );
        $stmt->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':message' => $message,
        ]);

        $success = true;
        // Clear posted values after success so the form resets.
        $name = $email = $message = '';
    }
}

// ---------------------------------------------------------
// Load projects for the Projects section
// ---------------------------------------------------------
$projects = $pdo->query('SELECT id, title, description, image FROM projects ORDER BY created_at DESC')->fetchAll();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Portfolio</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Space+Grotesk:wght@500;600;700&family=Inter:wght@400;500;600&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>

<?php require __DIR__ . '/includes/navbar.php'; ?>

<!-- Hero -->
<section id="home" class="hero d-flex align-items-center">
  <div class="blueprint-grid" aria-hidden="true"></div>
  <div class="hero-corner hero-corner--tl" aria-hidden="true"></div>
  <div class="hero-corner hero-corner--br" aria-hidden="true"></div>

  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 hero-copy">
        <span class="hero-eyebrow">Structural &amp; Civil Engineering</span>
        <h1>Hi, I'm <span class="text-accent">Mohammed&nbsp;Fahd</span></h1>
        <p class="hero-lead">I design structures that hold their ground — from concept sketch to as-built drawing.</p>
        <a href="#projects" class="btn btn-cta mt-3">View Projects <i class="fa-solid fa-arrow-right ms-2"></i></a>
      </div>

      <div class="col-lg-6 text-center hero-figure-wrap">
        <img src="assets/img/fahd photo.jpeg" class="hero-figure" alt="Portrait of Engineer Name">
      </div>
    </div>
  </div>
</section>

<!-- About -->
<section id="about" class="section">
  <div class="container">
    <p class="section-eyebrow text-center">Who I Am</p>
    <h2 class="text-center mb-5">About Me</h2>
    <div class="row align-items-center g-4">
      <div class="col-md-5">
        <div class="about-photo-frame">
          <img src="assets/img/fahd photo.jpeg" class="img-fluid rounded" alt="Profile photo">
        </div>
      </div>
      <div class="col-md-7">
        <p class="lead-text">
          I am a passionate engineer specialized in modern design and development.
          I focus on delivering high quality engineering solutions.
        </p>
      </div>
    </div>
  </div>
</section>

<!-- Skills -->
<section id="skills" class="section section-dark">
  <div class="container">
    <p class="section-eyebrow text-center">Toolset</p>
    <h2 class="text-center mb-5">Skills</h2>

    <div class="row g-3">
      <div class="col-6 col-md-4">
        <div class="skill-card">
          <p class="skill-name">AutoCAD</p>
          <div class="progress"><div class="progress-bar" role="progressbar" style="width:90%" aria-valuenow="90" aria-valuemin="0" aria-valuemax="100">90%</div></div>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="skill-card">
          <p class="skill-name">Revit</p>
          <div class="progress"><div class="progress-bar" role="progressbar" style="width:80%" aria-valuenow="80" aria-valuemin="0" aria-valuemax="100">80%</div></div>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="skill-card">
          <p class="skill-name">ETABS</p>
          <div class="progress"><div class="progress-bar" role="progressbar" style="width:75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">75%</div></div>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="skill-card">
          <p class="skill-name">SAP</p>
          <div class="progress"><div class="progress-bar" role="progressbar" style="width:75%" aria-valuenow="75" aria-valuemin="0" aria-valuemax="100">75%</div></div>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="skill-card">
          <p class="skill-name">Primavera</p>
          <div class="progress"><div class="progress-bar" role="progressbar" style="width:70%" aria-valuenow="70" aria-valuemin="0" aria-valuemax="100">70%</div></div>
        </div>
      </div>
      <div class="col-6 col-md-4">
        <div class="skill-card">
          <p class="skill-name">3ds Max</p>
          <div class="progress"><div class="progress-bar" role="progressbar" style="width:65%" aria-valuenow="65" aria-valuemin="0" aria-valuemax="100">65%</div></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Projects -->
<section id="projects" class="section">
  <div class="container">
    <p class="section-eyebrow text-center">Selected Work</p>
    <h2 class="text-center mb-5">Projects</h2>

    <?php if (empty($projects)): ?>
      <p class="text-center text-muted">No projects added yet. Check back soon!</p>
    <?php else: ?>
      <div class="row g-4">
        <?php foreach ($projects as $project): ?>
          <div class="col-md-4">
            <div class="card project-card h-100">
              <img src="uploads/<?= h($project['image']) ?>" class="card-img-top" alt="<?= h($project['title']) ?>">
              <div class="card-body">
                <h5><?= h($project['title']) ?></h5>
                <p><?= h($project['description']) ?></p>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php endif; ?>
  </div>
</section>

<!-- Contact -->
<section id="contact" class="section section-dark">
  <div class="container">
    <p class="section-eyebrow text-center">Let's Talk</p>
    <h2 class="text-center mb-5">Contact Me</h2>

    <?php if ($success): ?>
      <div class="alert alert-success">Thanks! Your message has been sent successfully.</div>
    <?php endif; ?>

    <?php if (!empty($errors)): ?>
      <div class="alert alert-danger">
        <ul class="mb-0">
          <?php foreach ($errors as $error): ?>
            <li><?= h($error) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <form method="POST" action="index.php#contact" class="contact-form" novalidate>
      <input type="hidden" name="csrf_token" value="<?= h(csrf_token()) ?>">

      <input type="text" name="name" class="form-control mb-3" placeholder="Your Name"
             value="<?= h($name ?? '') ?>" maxlength="100" required>

      <input type="email" name="email" class="form-control mb-3" placeholder="Email"
             value="<?= h($email ?? '') ?>" maxlength="150" required>

      <textarea name="message" class="form-control mb-3" rows="5" placeholder="Message"
                maxlength="2000" required><?= h($message ?? '') ?></textarea>

      <button type="submit" name="contact_submit" class="btn btn-cta w-100">Send Message</button>
    </form>
  </div>
</section>

<?php require __DIR__ . '/includes/footer.php'; ?>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="assets/js/script.js"></script>
</body>
</html>