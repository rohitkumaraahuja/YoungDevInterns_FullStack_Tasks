<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$departments = $pdo->query("SELECT * FROM departments ORDER BY name")->fetchAll();
$error=null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $department_id = (int)($_POST['department_id'] ?? 0);
    $designation = trim($_POST['designation'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $bio = trim($_POST['bio'] ?? '');
    $imageName = null;
    if (!empty($_FILES['image']['name'])) {
        $allowed = ['image/jpeg'=>'jpg','image/png'=>'png'];
        if (isset($allowed[$_FILES['image']['type']]) && $_FILES['image']['size'] <= 2*1024*1024) {
            $ext = $allowed[$_FILES['image']['type']];
            $imageName = 'faculty_' . time() . '_' . rand(100,999) . '.' . $ext;
            move_uploaded_file($_FILES['image']['tmp_name'], __DIR__ . '/../uploads/' . $imageName);
        } else { $error = "Image must be JPG/PNG and <= 2MB."; }
    }
    if (!$error && $name && $department_id) {
        $stmt = $pdo->prepare("INSERT INTO faculty(name, department_id, designation, email, bio, image_path) VALUES(?,?,?,?,?,?)");
        $stmt->execute([$name, $department_id, $designation, $email, $bio, $imageName]);
        header("Location: /university_website/admin/faculty/index.php"); exit;
    } elseif (!$error) { $error = "Name and Department are required."; }
}
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
<title>Add Faculty</title><link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet"></head>
<body class="bg-light"><div class="container py-4">
  <h3 class="fw-bold mb-3">Add Faculty</h3>
  <?php if ($error): ?><div class="alert alert-danger"><?php echo htmlspecialchars($error); ?></div><?php endif; ?>
  <form method="post" enctype="multipart/form-data" class="card p-4">
    <div class="mb-3"><label class="form-label">Name</label><input class="form-control" name="name" required></div>
    <div class="mb-3">
      <label class="form-label">Department</label>
      <select class="form-select" name="department_id" required>
        <option value="">Select Department</option>
        <?php foreach($departments as $d): ?>
          <option value="<?php echo $d['id']; ?>"><?php echo htmlspecialchars($d['name']); ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div class="mb-3"><label class="form-label">Designation</label><input class="form-control" name="designation" placeholder="Professor / Lecturer"></div>
    <div class="mb-3"><label class="form-label">Email</label><input type="email" class="form-control" name="email"></div>
    <div class="mb-3"><label class="form-label">Bio</label><textarea class="form-control" name="bio" rows="4"></textarea></div>
    <div class="mb-3"><label class="form-label">Photo (JPG/PNG, <=2MB)</label><input type="file" name="image" class="form-control"></div>
    <button class="btn btn-primary">Save</button>
    <a href="index.php" class="btn btn-secondary">Cancel</a>
  </form>
</div></body></html>
