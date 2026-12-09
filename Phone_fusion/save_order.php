<?php
header('Content-Type: application/json; charset=utf-8');
if (session_status() === PHP_SESSION_NONE) session_start();
if (empty($_SESSION['pf_customer_logged_in'])) {
    http_response_code(401);
    echo json_encode(['success'=>false,'message'=>'Please log in before placing an order.']);
    exit;
}
require_once __DIR__ . '/connectdatabase.php';
$db = $conn ?? ($con ?? null);
if (!$db instanceof mysqli) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Database connection is not available.']);
    exit;
}
$db->set_charset('utf8mb4');
$payload = json_decode(file_get_contents('php://input'), true) ?: [];
$items = $payload['items'] ?? [];
$payment = trim((string)($payload['payment'] ?? ''));
$status = 'Confirmed';
$name = trim((string)($payload['customer_name'] ?? ''));
$mobile = trim((string)($payload['customer_mobile'] ?? ''));
$address = trim((string)($payload['customer_address'] ?? ''));

if ($name === '' || mb_strlen($name) > 120 ||
    !preg_match('/^[6-9][0-9]{9}$/', $mobile) ||
    $address === '' || mb_strlen($address) > 500) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Enter a valid name, 10 digit mobile number and full address.']);
    exit;
}
if (!is_array($items) || count($items) === 0 ||
    !in_array($payment, ['UPI','BANK','CARD','EMI'], true)) {
    http_response_code(400);
    echo json_encode(['success'=>false,'message'=>'Invalid order or payment details.']);
    exit;
}
$stmt = $db->prepare("INSERT INTO `order`
    (product, price, qty, payment, status, customer_name, customer_mobile, customer_address)
    VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
if (!$stmt) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Order table update is required. Run the supplied SQL migration first.']);
    exit;
}
$db->begin_transaction();
try {
    foreach ($items as $item) {
        $product = trim((string)($item['product'] ?? ''));
        $price = (float)($item['price'] ?? 0);
        $qty = (int)($item['qty'] ?? 0);
        if ($product === '' || $price < 0 || $qty < 1) {
            throw new RuntimeException('Invalid product details.');
        }
        $stmt->bind_param('sdisssss', $product, $price, $qty, $payment, $status, $name, $mobile, $address);
        $stmt->execute();
    }
    $db->commit();
    echo json_encode(['success'=>true]);
} catch (Throwable $e) {
    $db->rollback();
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Order could not be saved to the database.']);
} finally {
    $stmt->close();
}
?>
