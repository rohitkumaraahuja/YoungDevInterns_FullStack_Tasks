<?php require_once __DIR__ . '/../config/db.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>
<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Departments</h2>
    <a href="/university_website/admin/departments/index.php" class="btn btn-outline-primary btn-sm">Manage</a>
  </div>
  <div class="row g-4">
    <?php
      $stmt = $pdo->query("SELECT * FROM departments ORDER BY name");
      foreach ($stmt as $dept):
    ?>
      <div class="col-md-4">
        <div class="card card-soft h-100 p-4">
          <h5 class="fw-semibold"><?php echo htmlspecialchars($dept['name']); ?></h5>
          <p class="text-muted small"><?php echo nl2br(htmlspecialchars($dept['description'])); ?></p>
        </div>
      </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
