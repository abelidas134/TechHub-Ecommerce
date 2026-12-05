<?php
session_start();
require '../database/db.php';
require '../database/auth.php';
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['error' => 'POST requests only']);
    exit;
}

requireAdmin();

$review_id = (int)($_POST['review_id'] ?? 0);
$status = $_POST['status'] ?? '';

if ($review_id <= 0 || !in_array($status, ['pending', 'approved', 'hidden'])) {
    http_response_code(400);
    echo json_encode(['error' => 'Invalid review or status']);
    exit;
}

$query = $pdo->prepare("UPDATE reviews SET status = ? WHERE review_id = ?");
$query->execute([$status, $review_id]);

echo json_encode(['success' => true, 'message' => 'Review marked as ' . $status]);
