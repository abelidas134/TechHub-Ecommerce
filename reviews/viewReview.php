<?php
session_start();
require '../database/db.php'; //temporary database
header('Content-Type: application/json');

$product_id = (int)($_GET['product_id'] ?? 0);
$current_user = $_SESSION['user_id'] ?? 0;

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

$query = $pdo->prepare(
    "SELECT r.review_id, u.username, r.rating, r.review_text, r.created_at,
            (r.user_id = ?) AS is_mine
     FROM reviews r
     JOIN users u ON r.user_id = u.user_id
     WHERE r.product_id = ?
     ORDER BY r.created_at DESC"
);
$query->execute([$current_user, $product_id]);
$reviews = $query->fetchAll(PDO::FETCH_ASSOC);

foreach ($reviews as &$review) {
    $review['is_mine'] = (bool)$review['is_mine'];
}
unset($review);

$query = $pdo->prepare(
    "SELECT AVG(rating) AS average_rating, COUNT(*) AS total_reviews
     FROM reviews
     WHERE product_id = ?"
);
$query->execute([$product_id]);
$summary = $query->fetch(PDO::FETCH_ASSOC);

echo json_encode([
    'average_rating' => $summary['average_rating'] ? round($summary['average_rating'], 1) : 0,
    'total_reviews' => (int)$summary['total_reviews'],
    'reviews' => $reviews
]);
