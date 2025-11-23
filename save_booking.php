<?php
header('Content-Type: application/json');
require_once __DIR__ . '/db.php';
session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['success' => false, 'message' => 'Invalid method']);
    exit;
}

$service = $_POST['service'] ?? '';
$date = $_POST['date'] ?? '';
$time = $_POST['time'] ?? '';
$location = $_POST['location'] ?? '';
$notes = $_POST['notes'] ?? '';

if (!$service || !$date || !$time || !$location) {
    echo json_encode(['success' => false, 'message' => 'Missing required fields']);
    exit;
}

try {
    $user_id = $_SESSION['user']['id'] ?? null;
    $stmt = $pdo->prepare('INSERT INTO bookings (user_id, service, booking_date, booking_time, location, notes) VALUES (?, ?, ?, ?, ?, ?)');
    $stmt->execute([$user_id, $service, $date, $time, $location, $notes]);
    echo json_encode(['success' => true, 'booking_id' => $pdo->lastInsertId()]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => $e->getMessage()]);
}
