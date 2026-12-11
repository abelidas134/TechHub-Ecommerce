<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$config = require __DIR__ . '/../database/config.php';

try {
    $useSsl = $config['ssl'] ?? true;
    if ($useSsl && empty($config['ca_file'])) {
        throw new RuntimeException('TiDB CA certificate is not configured.');
    }
    if ($useSsl && !is_file($config['ca_file'])) {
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
    ];
    if ($useSsl) {
        $options[PDO::MYSQL_ATTR_SSL_CA] = $config['ca_file'];
        $options[PDO::MYSQL_ATTR_SSL_VERIFY_SERVER_CERT] = true;
    }

    $pdo = new PDO($dsn, $config['username'], $config['password'], $options);
} catch (Throwable $e) {
    error_log('TiDB PDO connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Check database/config.php and the CA certificate.');
}
