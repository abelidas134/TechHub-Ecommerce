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

// only the approved reviews are going to be shown to the customers
$query = $pdo->prepare(
    "SELECT r.review_id, u.username, r.rating, r.title, r.review_text, r.created_at,
            (r.user_id = ?) AS is_mine
     FROM reviews r
     JOIN users u ON r.user_id = u.user_id
     WHERE r.product_id = ? AND r.status = 'approved'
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
     WHERE product_id = ? AND status = 'approved'"
);
$query->execute([$product_id]);
$summary = $query->fetch(PDO::FETCH_ASSOC);

// how many reviews for each star, used by the rating bars
$breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$query = $pdo->prepare(
    "SELECT rating, COUNT(*) AS total
     FROM reviews
     WHERE product_id = ? AND status = 'approved'
     GROUP BY rating"
);
$query->execute([$product_id]);
foreach ($query->fetchAll(PDO::FETCH_ASSOC) as $row) {
    $breakdown[(int)$row['rating']] = (int)$row['total'];
}

echo json_encode([
    'average_rating' => $summary['average_rating'] ? round($summary['average_rating'], 1) : 0,
    'total_reviews' => (int)$summary['total_reviews'],
    'breakdown' => $breakdown,
    'reviews' => $reviews
]);