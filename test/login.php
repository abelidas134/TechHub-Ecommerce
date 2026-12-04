<?php
session_start(); // for testing only. delete this file after..
require '../database/db.php';

$id = (int)($_GET['id'] ?? 2);
$query = $pdo->prepare("SELECT user_id, role FROM users WHERE user_id = ?");
$query->execute([$id]);
$user = $query->fetch(PDO::FETCH_ASSOC);

if (!$user) {
    die("User not found");
}

$_SESSION['user_id'] = $user['user_id'];
$_SESSION['role'] = $user['role'];
echo "Logged in as user " . $user['user_id'] . " (" . $user['role'] . ")";
