<?php require_once __DIR__ . '/../config/db.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>
<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Faculty</h2>
    <a href="/university_website/admin/faculty/index.php" class="btn btn-outline-primary btn-sm">Manage</a>
  </div>
  <div class="row g-4">
    <?php
      $sql = "SELECT f.*, d.name AS dept_name FROM faculty f LEFT JOIN departments d ON f.department_id = d.id ORDER BY f.name";
      $stmt = $pdo->query($sql);
      foreach ($stmt as $p):
    ?>
    <div class="col-md-4">
      <div class="card card-soft h-100 p-4">
        <div class="d-flex align-items-center gap-3 mb-3">
          <?php if (!empty($p['image_path'])): ?>
            <img class="img-avatar" src="/university_website/admin/uploads/<?php echo htmlspecialchars($p['image_path']); ?>" alt="avatar">
          <?php else: ?>
            <div class="img-avatar bg-secondary"></div>
          <?php endif; ?>
          <div>
            <h6 class="mb-0"><?php echo htmlspecialchars($p['name']); ?></h6>
            <small class="text-muted"><?php echo htmlspecialchars($p['designation']); ?> • <?php echo htmlspecialchars($p['dept_name'] ?? ''); ?></small>
          </div>
        </div>
        <p class="small text-muted mb-0"><?php echo nl2br(htmlspecialchars($p['bio'])); ?></p>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
