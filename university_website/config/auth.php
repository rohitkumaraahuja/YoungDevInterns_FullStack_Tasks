<?php
// config/auth.php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
function require_login() {
    if (!isset($_SESSION['admin_id'])) {
        header("Location: /university_website/admin/index.php");
        exit;
    }
}
?>
