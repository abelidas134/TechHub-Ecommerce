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

$review_id = (int)($_POST['review_id'] ?? 0);

$query = $conn->prepare("SELECT user_id FROM reviews WHERE review_id = ?");
$query->bind_param("i", $review_id);
$query->execute();
$review = $query->get_result()->fetch_assoc();

if (!$review) {
    http_response_code(404);
    echo json_encode(['error' => 'Review not found']);
    exit;
}

if ($review['user_id'] != $_SESSION['user_id']) {
    http_response_code(403);
    echo json_encode(['error' => 'You cannot delete this review']);
    exit;
}

$query = $conn->prepare("DELETE FROM reviews WHERE review_id = ?");
$query->bind_param("i", $review_id);
$query->execute();

echo json_encode(['success' => true, 'message' => 'Review deleted']);