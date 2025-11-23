<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';
session_start();

$input = json_decode(file_get_contents('php://input'), true);
if (!$input) {
    echo json_encode(['success' => false, 'message' => 'Invalid JSON']);
    exit;
}

try {
    $pdo->beginTransaction();

    $userId = $_SESSION['user']['id'] ?? null;
    $stmt = $pdo->prepare('INSERT INTO orders (user_id, total, payment_method, address, city, province, zip) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->execute([
        $userId,
        $input['total'] ?? 0,
        $input['payment_method'] ?? null,
        $input['address'] ?? null,
        $input['city'] ?? null,
        $input['province'] ?? null,
        $input['zip'] ?? null
    ]);
    $orderId = $pdo->lastInsertId();

    $itemStmt = $pdo->prepare('INSERT INTO order_items (order_id, product_id, name, quantity, price) VALUES (?, ?, ?, ?, ?)');
    foreach ($input['items'] as $item) {
        $itemStmt->execute([
            $orderId,
            $item['id'] ?? null,
            $item['name'] ?? null,
            $item['quantity'] ?? 0,
            $item['price'] ?? 0
        ]);
    }

    $pdo->commit();
    echo json_encode(['success' => true, 'order_id' => $orderId]);
} catch (Exception $e) {
    if ($pdo->inTransaction()) $pdo->rollBack();
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
