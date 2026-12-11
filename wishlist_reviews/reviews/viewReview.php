<?php
session_start();
header('Content-Type: application/json');

require_once __DIR__ . '/../../database/connection.php';
if (!$conn) {
    echo json_encode(['error' => 'Database connection failed']);
    exit;
}
header('Content-Type: application/json');

$product_id = (int)($_GET['product_id'] ?? 0);
$current_user = $_SESSION['user_id'] ?? 0;

if ($product_id <= 0) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid product']);
    exit;
}

$query = $conn->prepare(
    "SELECT r.review_id, u.fullname AS username, r.rating, r.title, r.review_text, r.created_at,
            (r.user_id = ?) AS is_mine
     FROM reviews r
     JOIN users u ON r.user_id = u.id
     WHERE r.product_id = ? AND r.status = 'approved'
     ORDER BY r.created_at DESC"
);
$query->bind_param("ii", $current_user, $product_id);
$query->execute();
$reviews = $query->get_result()->fetch_all(MYSQLI_ASSOC);

foreach ($reviews as &$review) {
    $review['is_mine'] = (bool)$review['is_mine'];
}
unset($review);

$query = $conn->prepare(
    "SELECT AVG(rating) AS average_rating, COUNT(*) AS total_reviews
     FROM reviews
     WHERE product_id = ? AND status = 'approved'"
);
$query->bind_param("i", $product_id);
$query->execute();
$summary = $query->get_result()->fetch_assoc();

$breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$query = $conn->prepare(
    "SELECT rating, COUNT(*) AS total
     FROM reviews
     WHERE product_id = ? AND status = 'approved'
     GROUP BY rating"
);
$query->bind_param("i", $product_id);
$query->execute();
$res = $query->get_result();
while ($row = $res->fetch_assoc()) {
    $breakdown[(int)$row['rating']] = (int)$row['total'];
}

echo json_encode([
    'average_rating' => $summary['average_rating'] ? round($summary['average_rating'], 1) : 0,
    'total_reviews' => (int)$summary['total_reviews'],
    'breakdown' => $breakdown,
    'reviews' => $reviews
]);