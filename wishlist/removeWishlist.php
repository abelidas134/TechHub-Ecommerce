<?php
session_start();
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST requests only']);
    exit;
}

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in first']);
    exit;
}

$user_id = $_SESSION['user_id'];
$product_id = (int)($_POST['product_id'] ?? 0);

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

$query = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
$query->execute([$user_id, $product_id]);

echo json_encode(['success' => true, 'message' => 'Removed from wishlist']);