<?php require_once __DIR__ . '/../../config/db.php'; require_once __DIR__ . '/../../config/auth.php'; require_login();
$id = (int)($_GET['id'] ?? 0);
$pdo->prepare("DELETE FROM departments WHERE id=?")->execute([$id]);
header("Location: /university_website/admin/departments/index.php");
exit;
?>
