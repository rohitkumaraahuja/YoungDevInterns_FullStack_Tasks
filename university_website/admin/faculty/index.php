<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$sql = "SELECT f.*, d.name AS dept_name FROM faculty f LEFT JOIN departments d ON f.department_id = d.id ORDER BY f.name";
$items = $pdo->query($sql)->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Faculty - Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Faculty</h3>
    <div class="d-flex gap-2">
      <a href="/university_website/admin/dashboard.php" class="btn btn-secondary">Dashboard</a>
      <a href="create.php" class="btn btn-primary">Add Faculty</a>
    </div>
  </div>
  <div class="card table-responsive">
    <table class="table table-striped mb-0">
      <thead><tr><th>Name</th><th>Department</th><th>Designation</th><th>Email</th><th style="width:140px">Action</th></tr></thead>
      <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?php echo htmlspecialchars($it['name']); ?></td>
          <td><?php echo htmlspecialchars($it['dept_name'] ?? ''); ?></td>
          <td><?php echo htmlspecialchars($it['designation']); ?></td>
          <td><?php echo htmlspecialchars($it['email']); ?></td>
          <td>
            <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $it['id']; ?>">Edit</a>
            <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?php echo $it['id']; ?>" onclick="return confirm('Delete this faculty member?')">Delete</a>
          </td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></body></html>
