<?php
session_start();
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in first']);
    exit;
}

$query = $pdo->prepare(
    "SELECT p.product_id, p.name, p.price, p.image, p.stock
     FROM wishlist w
     JOIN products p ON w.product_id = p.product_id
     WHERE w.user_id = ?
     ORDER BY w.added_at DESC"
);
$query->execute([$_SESSION['user_id']]);
$items = $query->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['wishlist' => $items]);