<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$sql = "SELECT c.*, d.name AS dept_name FROM courses c LEFT JOIN departments d ON c.department_id = d.id ORDER BY c.title";
$items = $pdo->query($sql)->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Courses - Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Courses</h3>
    <div class="d-flex gap-2">
      <a href="/university_website/admin/dashboard.php" class="btn btn-secondary">Dashboard</a>
      <a href="create.php" class="btn btn-primary">Add Course</a>
    </div>
  </div>
  <div class="card table-responsive">
    <table class="table table-striped mb-0">
      <thead><tr><th>Title</th><th>Department</th><th>Credits</th><th style="width:140px">Action</th></tr></thead>
      <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?php echo htmlspecialchars($it['title']); ?></td>
          <td><?php echo htmlspecialchars($it['dept_name'] ?? ''); ?></td>
          <td><?php echo (int)$it['credits']; ?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $it['id']; ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?php echo $it['id']; ?>" onclick="return confirm('Delete this course?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></body></html>
