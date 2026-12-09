<?php
require_once __DIR__.'/admin_config.php';
$_SESSION=[]; session_destroy(); header('Location: admin_login.php'); exit;
?>