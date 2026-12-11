<?php
$config = require __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
error_log(
    'TiDB CA diagnostic: ' .
    'path=' . $config['ca_file'] .
    ' exists=' . (is_file($config['ca_file']) ? 'yes' : 'no') .
    ' readable=' . (is_readable($config['ca_file']) ? 'yes' : 'no') .
    ' size=' . (is_file($config['ca_file']) ? filesize($config['ca_file']) : 0)
);
try {
    foreach (['host','username','password','database','ca_file'] as $key) {
        if (empty($config[$key])) throw new RuntimeException('Missing database setting: ' . $key);
    }
    $conn = mysqli_init();
    mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
    mysqli_ssl_set($conn, null, null, $config['ca_file'], null, null);
    mysqli_real_connect($conn, $config['host'], $config['username'], $config['password'], $config['database'], (int)$config['port'], null, MYSQLI_CLIENT_SSL);
    mysqli_set_charset($conn, 'utf8mb4');
} catch (Throwable $e) {
    error_log('TiDB connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Configure database/config.local.php and verify your TiDB CA certificate.');
}
