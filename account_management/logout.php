<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();
$wasAdmin = strtolower((string)($_SESSION['role'] ?? '')) === 'admin';
$_SESSION = [];
if (ini_get('session.use_cookies')) {
    $params = session_get_cookie_params();
    setcookie(session_name(), '', time() - 42000, $params['path'], $params['domain'], $params['secure'], $params['httponly']);
}
session_destroy();
header('Location: ' . ($wasAdmin ? 'admin-login.php' : 'login.php'));
exit;
