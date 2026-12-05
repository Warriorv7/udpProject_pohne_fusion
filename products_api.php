<?php
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
require_once __DIR__ . '/connectdatabase.php';
if (!isset($conn) || !($conn instanceof mysqli)) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Database connection variable $conn is missing.']);
    exit;
}
$conn->set_charset('utf8mb4');
try {
    $result = $conn->query('SELECT product_id,name,brand,type,price,original_price,is_special_sale,specs,image FROM products ORDER BY product_id ASC');
    $items = [];
    while ($row = $result->fetch_assoc()) {
        $specs = [];
        foreach (preg_split('/\r\n|\r|\n/', (string)$row['specs']) as $line) {
            if (strpos($line, ':') !== false) {
                [$key, $value] = explode(':', $line, 2);
                $key = trim($key); $value = trim($value);
                if ($key !== '') $specs[$key] = $value;
            } elseif (trim($line) !== '') {
                $specs['Details'] = trim($line);
            }
        }
        if (!$specs) $specs = ['Specifications' => (string)$row['specs']];
        $name = (string)$row['name'];
        $brand = (string)$row['brand'];
        $slug = static function($value) { $value = strtolower($value); $value = preg_replace('/[^a-z0-9]+/', '-', $value); return trim($value, '-'); };
        $id = $row['type'] === 'accessory' ? 'acc-' . $slug($name) : $slug($brand . '-' . $name);
        $image = trim((string)($row['image'] ?? ''));
        $items[] = [
            'id' => $id, 'name' => $name, 'brand' => $brand, 'model' => $name,
            'type' => $row['type'], 'price' => (float)$row['price'],
            'original_price' => (float)($row['original_price'] ?? 0),
            'is_special_sale' => (int)($row['is_special_sale'] ?? 0),
            'img' => $image !== '' ? $image : ('https://placehold.co/600x750/png?text=' . rawurlencode($name)),
            'category' => $specs['Category'] ?? ($row['type'] === 'accessory' ? 'Accessory' : 'Mobile'),
            'specs' => $specs
        ];
    }
    echo json_encode(['success'=>true,'products'=>$items], JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
} catch (Throwable $e) {
    http_response_code(500);
    echo json_encode(['success'=>false,'message'=>'Products table not found or database query failed. Import adp/products_table.sql, adp/products_special_sale_upgrade.sql, and products_seed.sql.']);
}
?>
