<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$items = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
?>
<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Departments - Admin</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light">
<div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Departments</h3>
    <div class="d-flex gap-2">
      <a href="/university_website/admin/dashboard.php" class="btn btn-secondary">Dashboard</a>
      <a href="create.php" class="btn btn-primary">Add Department</a>
    </div>
  </div>
  <div class="card">
    <div class="table-responsive">
      <table class="table table-striped mb-0">
        <thead><tr><th>Name</th><th>Description</th><th style="width:140px">Action</th></tr></thead>
        <tbody>
        <?php foreach($items as $it): ?>
          <tr>
            <td><?php echo htmlspecialchars($it['name']); ?></td>
            <td><?php echo nl2br(htmlspecialchars($it['description'])); ?></td>
            <td>
              <a class="btn btn-sm btn-outline-primary" href="edit.php?id=<?php echo $it['id']; ?>">Edit</a>
              <a class="btn btn-sm btn-outline-danger" href="delete.php?id=<?php echo $it['id']; ?>" onclick="return confirm('Delete this department?')">Delete</a>
            </td>
          </tr>
        <?php endforeach; ?>
        </tbody>
      </table>
    </div>
  </div>
</div>
</body></html>
