<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../database/connection.php';
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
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
$rating = (int)($_POST['rating'] ?? 0);
$title = trim($_POST['title'] ?? '');
$review_text = trim($_POST['review_text'] ?? '');

if ($product_id <= 0 || $rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product or rating']);
    exit;
}

$check = $conn->prepare("SELECT id FROM products WHERE id = ?");
$check->bind_param("i", $product_id);
$check->execute();
if (!$check->get_result()->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
}

$query = $conn->prepare(
    "INSERT INTO reviews (user_id, product_id, rating, title, review_text, status)
     VALUES (?, ?, ?, ?, ?, 'pending')
     ON DUPLICATE KEY UPDATE rating = VALUES(rating), title = VALUES(title),
                             review_text = VALUES(review_text), status = 'pending'"
);
$query->bind_param("iiiss", $user_id, $product_id, $rating, $title, $review_text);
$query->execute();

echo json_encode(['success' => true, 'message' => 'Review submitted. It will show once approved.']);