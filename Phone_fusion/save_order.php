<?php
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['pf_customer_logged_in'])) { http_response_code(401); echo json_encode(['success'=>false,'message'=>'Please log in before placing an order.']); exit; }
require_once __DIR__ . '/connectdatabase.php';
$db = $conn ?? ($con ?? null);
if (!$db instanceof mysqli) { http_response_code(500); echo json_encode(['success'=>false,'message'=>'connectdatabase.php must expose mysqli connection as $conn or $con.']); exit; }
$payload=json_decode(file_get_contents('php://input'), true);
$items=$payload['items'] ?? []; $payment=trim((string)($payload['payment'] ?? '')); $status=trim((string)($payload['status'] ?? 'Confirmed'));
if (!is_array($items) || count($items)===0 || !in_array($payment,['UPI','BANK','CARD','EMI'],true)) { http_response_code(400); echo json_encode(['success'=>false,'message'=>'Invalid order or payment details.']); exit; }
$stmt=$db->prepare("INSERT INTO `order` (product, price, qty, payment, status) VALUES (?, ?, ?, ?, ?)");
if (!$stmt) { http_response_code(500); echo json_encode(['success'=>false,'message'=>'Check that the `order` table and columns exist.']); exit; }
$db->begin_transaction();
try {
 foreach ($items as $item) {
  $product=trim((string)($item['product'] ?? '')); $price=(float)($item['price'] ?? 0); $qty=(int)($item['qty'] ?? 0);
  if ($product==='' || $price<0 || $qty<1) throw new RuntimeException('Invalid product details.');
  $stmt->bind_param('sdiss',$product,$price,$qty,$payment,$status); $stmt->execute();
 }
 $db->commit(); echo json_encode(['success'=>true]);
} catch (Throwable $e) { $db->rollback(); http_response_code(500); echo json_encode(['success'=>false,'message'=>'Order could not be saved to the database.']); }
finally { $stmt->close(); }
?>