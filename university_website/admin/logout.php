<?php
session_start();
session_unset();
session_destroy();
header("Location: /university_website/admin/index.php");
exit;
?>
