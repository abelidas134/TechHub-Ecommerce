<?php
session_start();
require '../database/db.php';
require '../database/auth.php';
header('Content-Type: application/json');

requireAdmin();

$stats = $pdo->query(
    "SELECT COUNT(*) AS total,
            COALESCE(SUM(status = 'pending'), 0) AS pending,
            COALESCE(SUM(status = 'approved'), 0) AS approved,
            COALESCE(SUM(status = 'hidden'), 0) AS hidden,
            AVG(CASE WHEN status = 'approved' THEN rating END) AS average_rating
     FROM reviews"
)->fetch(PDO::FETCH_ASSOC);

$wishlist_saves = $pdo->query("SELECT COUNT(*) FROM wishlist")->fetchColumn();

$breakdown = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
$rows = $pdo->query(
    "SELECT rating, COUNT(*) AS total FROM reviews WHERE status = 'approved' GROUP BY rating"
)->fetchAll(PDO::FETCH_ASSOC);
foreach ($rows as $row) {
    $breakdown[(int)$row['rating']] = (int)$row['total'];
}

$top_products = $pdo->query(
    "SELECT p.name, COUNT(*) AS total_reviews, AVG(r.rating) AS average_rating
     FROM reviews r
     JOIN products p ON r.product_id = p.product_id
     WHERE r.status = 'approved'
     GROUP BY p.product_id, p.name
     ORDER BY average_rating DESC, total_reviews DESC
     LIMIT 3"
)->fetchAll(PDO::FETCH_ASSOC);

$reviews = $pdo->query(
    "SELECT r.review_id, p.name AS product_name, u.username, r.rating,
            r.title, r.review_text, r.status, r.created_at
     FROM reviews r
     JOIN products p ON r.product_id = p.product_id
     JOIN users u ON r.user_id = u.user_id
     ORDER BY r.created_at DESC"
)->fetchAll(PDO::FETCH_ASSOC);

echo json_encode([
    'stats' => [
        'total' => (int)$stats['total'],
        'pending' => (int)$stats['pending'],
        'approved' => (int)$stats['approved'],
        'hidden' => (int)$stats['hidden'],
        'average_rating' => $stats['average_rating'] ? round($stats['average_rating'], 1) : 0,
        'wishlist_saves' => (int)$wishlist_saves
    ],
    'breakdown' => $breakdown,
    'top_products' => $top_products,
    'reviews' => $reviews
]);
