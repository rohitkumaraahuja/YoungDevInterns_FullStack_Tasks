<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
$stmt = $pdo->prepare("SELECT * FROM departments WHERE id = ?");
$stmt->execute([$id]);
$item = $stmt->fetch();
if (!$item) { die("Not found"); }
$error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $description = trim($_POST['description'] ?? '');
    if ($name) {
        $upd = $pdo->prepare("UPDATE departments SET name=?, description=? WHERE id=?");
        $upd->execute([$name, $description, $id]);
        header("Location: /university_website/admin/departments/index.php"); exit;
    } else { $error = "Name is required."; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Department</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
  <h3 class="fw-bold mb-3">Edit Department</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post" class="card p-4">
    <div class="mb-3"><label class="form-label">Name</label>
      <input class="form-control" name="name" value="<?php echo htmlspecialchars($item['name']); ?>" required></div>
    <div class="mb-3"><label class="form-label">Description</label>
      <textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($item['description']); ?></textarea></div>
    <button class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div></body></html>
