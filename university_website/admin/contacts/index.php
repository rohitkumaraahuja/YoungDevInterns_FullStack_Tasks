<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$items = $pdo->query("SELECT * FROM contact_messages ORDER BY created_at DESC")->fetchAll();
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Contact Messages - Admin</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
  <div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="fw-bold">Contact Messages</h3>
    <a href="/university_website/admin/dashboard.php" class="btn btn-secondary">Dashboard</a>
  </div>
  <div class="card table-responsive">
    <table class="table table-striped mb-0">
      <thead><tr><th>Name</th><th>Email</th><th>Subject</th><th>Message</th><th>Date</th></tr></thead>
      <tbody>
      <?php foreach($items as $it): ?>
        <tr>
          <td><?php echo htmlspecialchars($it['name']); ?></td>
          <td><?php echo htmlspecialchars($it['email']); ?></td>
          <td><?php echo htmlspecialchars($it['subject']); ?></td>
          <td><?php echo nl2br(htmlspecialchars($it['message'])); ?></td>
          <td><?php echo htmlspecialchars($it['created_at']); ?></td>
        </tr>
      <?php endforeach; ?>
      </tbody>
    </table>
  </div>
</div></body></html>
