<?php require_once __DIR__ . '/../config/db.php'; ?>
<?php include __DIR__ . '/partials/header.php'; ?>
<?php include __DIR__ . '/partials/nav.php'; ?>

<?php
$success = false;
$err = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');
    if ($name && $email && $subject && $message) {
        $stmt = $pdo->prepare("INSERT INTO contact_messages(name, email, subject, message) VALUES (?, ?, ?, ?)");
        $stmt->execute([$name, $email, $subject, $message]);
        $success = true;
    } else {
        $err = "Please fill all fields.";
    }
}
?>

<section class="container my-5">
  <h2 class="fw-bold">Contact Us</h2>
  <p class="text-muted">Have a question? Send us a message and we'll get back to you.</p>
  <?php if ($success): ?>
    <div class="alert alert-success">Message sent successfully!</div>
  <?php elseif ($err): ?>
    <div class="alert alert-danger"><?php echo htmlspecialchars($err); ?></div>
  <?php endif; ?>
  <form id="contactForm" method="post" class="row g-3 card card-soft p-4">
    <div class="col-md-6">
      <label class="form-label">Name</label>
      <input type="text" name="name" class="form-control" required>
    </div>
    <div class="col-md-6">
      <label class="form-label">Email</label>
      <input type="email" name="email" class="form-control" required>
    </div>
    <div class="col-md-12">
      <label class="form-label">Subject</label>
      <input type="text" name="subject" class="form-control" required>
    </div>
    <div class="col-md-12">
      <label class="form-label">Message</label>
      <textarea name="message" class="form-control" rows="5" required></textarea>
    </div>
    <div class="col-12">
      <button class="btn btn-primary">Send Message</button>
    </div>
  </form>
</section>
<?php include __DIR__ . '/partials/footer.php'; ?>
