<?php
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();
$payload = json_decode(file_get_contents('php://input'), true) ?: [];
$username = trim((string)($payload['username'] ?? ''));
$password = (string)($payload['password'] ?? '');
if ($username === '' || $password === '') { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Username and password are required.']); exit; }
// Demo-project login: accepts any non-empty username/password, matching the previous frontend demo behavior.
session_regenerate_id(true);
$_SESSION['pf_customer_logged_in'] = true;
$_SESSION['pf_customer_username'] = $username;
echo json_encode(['success'=>true]);
?>