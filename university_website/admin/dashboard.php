<?php require_once __DIR__ . '/../config/db.php'; require_once __DIR__ . '/../config/auth.php'; require_login(); ?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Admin Dashboard - Questor</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand" href="#">Questor Admin</a>
    <div class="d-flex align-items-center gap-3 text-white">
      <span class="small">Hi, <?php echo htmlspecialchars($_SESSION['admin_username']); ?></span>
      <a href="/university_website/admin/logout.php" class="btn btn-outline-light btn-sm">Logout</a>
    </div>
  </div>
</nav>
<div class="container my-4">
  <div class="row g-3">
    <div class="col-md-3"><a class="btn btn-primary w-100" href="/university_website/admin/departments/index.php">Manage Departments</a></div>
    <div class="col-md-3"><a class="btn btn-primary w-100" href="/university_website/admin/courses/index.php">Manage Courses</a></div>
    <div class="col-md-3"><a class="btn btn-primary w-100" href="/university_website/admin/faculty/index.php">Manage Faculty</a></div>
    <div class="col-md-3"><a class="btn btn-secondary w-100" href="/university_website/admin/contacts/index.php">Contact Messages</a></div>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
