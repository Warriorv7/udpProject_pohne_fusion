<?php
require_once __DIR__ . '/admin_config.php';
if (empty($_SESSION['pf_admin_logged_in'])) {
    header('Location: admin_login.php');
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: admin.php?view=orders');
    exit;
}
$token = (string)($_POST['csrf_token'] ?? '');
if (!hash_equals((string)($_SESSION['pf_admin_csrf'] ?? ''), $token)) {
    http_response_code(403);
    exit('Invalid request token. Go back, refresh the admin page, and try again.');
}
$orderId = filter_var($_POST['order_id'] ?? null, FILTER_VALIDATE_INT);
$status = trim((string)($_POST['status'] ?? ''));
$allowed = ['Pending', 'Confirmed', 'Processing', 'Shipped', 'Delivered', 'Cancelled'];
if (!$orderId || !in_array($status, $allowed, true)) {
    header('Location: admin.php?view=orders&notice=' . rawurlencode('Invalid order or status.'));
    exit;
}
$stmt = $conn->prepare("UPDATE `order` SET status=? WHERE order_id=?");
if (!$stmt) {
    header('Location: admin.php?view=orders&notice=' . rawurlencode('Could not prepare status update. Check the order table.'));
    exit;
}
$stmt->bind_param('si', $status, $orderId);
$ok = $stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();
$msg = $ok ? ($affected >= 0 ? 'Order #' . $orderId . ' status saved as ' . $status . '.' : 'Status update failed.') : 'Status update failed.';
header('Location: admin.php?view=orders&notice=' . rawurlencode($msg));
exit;
?>
