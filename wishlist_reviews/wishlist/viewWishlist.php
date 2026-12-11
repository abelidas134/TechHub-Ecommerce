<?php
error_reporting(0);
ini_set('display_errors', 0);
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../database/connection.php';
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    echo json_encode(['error' => 'Please log in first']);
    exit;
}

$user_id = (int)$_SESSION['user_id'];

$query = $conn->prepare("
    SELECT p.id AS product_id, p.name, p.price, p.image, p.stock
    FROM wishlist w
    JOIN products p ON w.product_id = p.id
    WHERE w.user_id = ?
    ORDER BY w.added_at DESC
");
$query->bind_param("i", $user_id);
$query->execute();
$result = $query->get_result();
$items = [];
while ($row = $result->fetch_assoc()) {
    $items[] = $row;
}

echo json_encode(['wishlist' => $items]);
?>