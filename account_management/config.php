<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

$config = require __DIR__ . '/../database/config.php';

try {
    if (!is_file($config['ca_file'])) {
        throw new RuntimeException('TiDB CA certificate not found.');
    }

    $dsn = sprintf(
        'mysql:host=%s;port=%d;dbname=%s;charset=utf8mb4',
        $config['host'],
        (int)$config['port'],
        $config['database']
    );

    $options = [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::MYSQL_ATTR_SSL_CA => $config['ca_file'],
        PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT => true,
    ];

    $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
} catch (Throwable $e) {
    error_log('TiDB PDO connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check database/config.php and the CA certificate.');
}
