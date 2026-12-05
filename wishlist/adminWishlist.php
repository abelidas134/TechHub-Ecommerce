<?php
session_start();
require '../database/db.php'; //temporary database
require '../database/auth.php';
header('Content-Type: application/json');

requireAdmin();

$most_wishlisted = $pdo->query(
    "SELECT p.name, COUNT(*) AS saves
     FROM wishlist w
     JOIN products p ON w.product_id = p.product_id
     GROUP BY p.product_id, p.name
     ORDER BY saves DESC
     LIMIT 5"
)->fetchAll(PDO::FETCH_ASSOC);

$recent = $pdo->query(
    "SELECT u.username, p.name AS product_name, p.stock, w.added_at
     FROM wishlist w
     JOIN users u ON w.user_id = u.user_id
     JOIN products p ON w.product_id = p.product_id
     ORDER BY w.added_at DESC
     LIMIT 6"
)->fetchAll(PDO::FETCH_ASSOC);

echo json_encode(['most_wishlisted' => $most_wishlisted, 'recent' => $recent]);
