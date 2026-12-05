<?php
define('ADMIN_USERNAME','admin');
define('ADMIN_PASSWORD','Admin@123'); // Change before use.
require_once __DIR__.'/../connectdatabase.php';
if (!isset($conn) || !($conn instanceof mysqli)) die('connectdatabase.php must define mysqli connection $conn.');
$conn->set_charset('utf8mb4');
if (session_status()===PHP_SESSION_NONE) session_start();
?>