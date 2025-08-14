<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
$stmt = $pdo->prepare("SELECT * FROM courses WHERE id = ?");
$stmt->execute([$id]); $item = $stmt->fetch();
if (!$item) { die("Not found"); }
$error=null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title = trim($_POST['title'] ?? '');
    $department_id = (int)($_POST['department_id'] ?? 0);
    $credits = (int)($_POST['credits'] ?? 0);
    $description = trim($_POST['description'] ?? '');
    $imageName = $item['image_path'];
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png'];
        if (isset($allowed[$_FILES['image']['type']]) && $_FILES['image']['size'] <= 2*1024*1024) {
            $ext = $allowed[$_FILES['image']['type']];
            $imageName = 'course_' . time() . '_' . rand(100,999) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $imageName);
        } else { $error = "Image must be JPG/PNG and <= 2MB."; }
    }
    if (!$error && $title && $department_id) {
        $upd = $pdo->prepare("UPDATE courses SET title=?, department_id=?, credits=?, description=?, image_path=? WHERE id=?");
        $upd->execute([$title, $department_id, $credits, $description, $imageName, $id]);
        header("Location: /university_website/admin/courses/index.php"); exit;
    } elseif (!$error) { $error = "Title and Department are required."; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Edit Course</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
  <h3 class="fw-bold mb-3">Edit Course</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="card p-4">
    <div class="mb-3"><label class="form-label">Title</label><input class="form-control" name="title" value="<?php echo htmlspecialchars($item['title']); ?>" required></div>
    <div class="mb-3">
      <label class="form-label">Department</label>
      <select class="form-select" name="department_id" required>
        <?php foreach($departments as $d): ?>
          <option value="<?php echo $d['id']; ?>" <?php if ($d['id']==$item['department_id']) echo 'selected'; ?>>
            <?php echo htmlspecialchars($d['name']); ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Credits</label><input type="number" min="0" max="30" class="form-control" name="credits" value="<?php echo (int)$item['credits']; ?>"></div>
    <div class="mb-3"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4"><?php echo htmlspecialchars($item['description']); ?></textarea></div>
    <div class="mb-3"><label class="form-label">Image (JPG/PNG, <=2MB)</label><input type="file" name="image" class="form-control"></div>
    <button class="btn btn-primary">Update</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div></body></html>
