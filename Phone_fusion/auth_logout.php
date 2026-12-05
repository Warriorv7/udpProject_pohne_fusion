<?php
if (session_status() === PHP_SESSION_NONE) session_start();
unset($_SESSION['pf_customer_logged_in'], $_SESSION['pf_customer_username']);
header('Content-Type: application/json; charset=utf-8');
echo json_encode(['success'=>true]);
?>