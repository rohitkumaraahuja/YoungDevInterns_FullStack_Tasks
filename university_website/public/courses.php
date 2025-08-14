<?php require_once __DIR__ . '/../config/db.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>
<section class="container my-5">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h2 class="fw-bold">Courses</h2>
    <a href="/university_website/admin/courses/index.php" class="btn btn-outline-primary btn-sm">Manage</a>
  </div>
  <div class="row g-4">
    <?php
      $sql = "SELECT c.*, d.name AS dept_name FROM courses c LEFT JOIN departments d ON c.department_id = d.id ORDER BY c.title";
      $stmt = $pdo->query($sql);
      foreach ($stmt as $course):
    ?>
    <div class="col-md-4">
      <div class="card card-soft h-100">
        <?php if (!empty($course['image_path'])): ?>
          <img src="/university_website/admin/uploads/<?php echo htmlspecialchars($course['image_path']); ?>" class="card-img-top" alt="course">
        <?php endif; ?>
        <div class="card-body">
          <span class="badge badge-soft mb-2"><?php echo htmlspecialchars($course['dept_name'] ?? ''); ?></span>
          <h5 class="card-title"><?php echo htmlspecialchars($course['title']); ?></h5>
          <p class="card-text small text-muted"><?php echo nl2br(htmlspecialchars($course['description'])); ?></p>
          <span class="small text-secondary">Credits: <?php echo (int)$course['credits']; ?></span>
        </div>
      </div>
    </div>
    <?php endforeach; ?>
  </div>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
