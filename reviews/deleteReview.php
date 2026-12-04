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

$review_id = (int)($_POST['review_id'] ?? 0);

$query = $pdo->prepare("SELECT user_id FROM reviews WHERE review_id = ?");
$query->execute([$review_id]);
$review = $query->fetch(PDO::FETCH_ASSOC);

if (!$review) {
    http_response_code(404);
    echo json_encode(['error' => 'Review not found']);
    exit;
}

// only the owner or an admin can delete a review
$is_owner = $review['user_id'] == $_SESSION['user_id'];
$is_admin = ($_SESSION['role'] ?? '') === 'admin';

if (!$is_owner && !$is_admin) {
    http_response_code(403);
    echo json_encode(['error' => 'You cannot delete this review']);
    exit;
}

$query = $pdo->prepare("DELETE FROM reviews WHERE review_id = ?");
$query->execute([$review_id]);

echo json_encode(['success' => true, 'message' => 'Review deleted']);
