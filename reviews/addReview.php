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
$rating = (int)($_POST['rating'] ?? 0);
$title = trim($_POST['title'] ?? '');
$review_text = trim($_POST['review_text'] ?? '');

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

if ($rating < 1 || $rating > 5) {
    http_response_code(400);
    echo json_encode(['error' => 'Rating must be between 1 and 5']);
    exit;
}

if (mb_strlen($title) > 100) {
    http_response_code(400);
    echo json_encode(['error' => 'The title is too long']);
    exit;
}

if (mb_strlen($review_text) > 1000) {
    http_response_code(400);
    echo json_encode(['error' => 'The review is too long']);
    exit;
}

$check = $pdo->prepare("SELECT product_id FROM products WHERE product_id = ?");
$check->execute([$product_id]);
if (!$check->fetch()) {
    http_response_code(404);
    echo json_encode(['error' => 'Product not found']);
    exit;
}

// a new or edited review goes back to pending until an admin approves it
$query = $pdo->prepare(
    "INSERT INTO reviews (user_id, product_id, rating, title, review_text)
     VALUES (?, ?, ?, ?, ?)
     ON DUPLICATE KEY UPDATE rating = VALUES(rating), title = VALUES(title),
                             review_text = VALUES(review_text), status = 'pending'"
);
$query->execute([$user_id, $product_id, $rating, $title, $review_text]);

echo json_encode(['success' => true, 'message' => 'Review submitted. It will show once an admin approves it.']);
