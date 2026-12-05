<?php
session_start();
require '../database/db.php';
header('Content-Type: application/json');

if (!isset($_SESSION['user_id'])) {
    http_response_code(401);
    echo json_encode(['error' => 'Please log in first']);
    exit;
}

$query = $pdo->prepare(
    "SELECT r.review_id, r.product_id, p.name AS product_name, r.rating,
            r.title, r.review_text, r.status, r.created_at
     FROM reviews r
     JOIN products p ON r.product_id = p.product_id
     WHERE r.user_id = ?
     ORDER BY r.created_at DESC"
);
$query->execute([$_SESSION['user_id']]);

echo json_encode(['reviews' => $query->fetchAll(PDO::FETCH_ASSOC)]);
