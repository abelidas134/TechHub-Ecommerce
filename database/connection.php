<?php
$config = require __DIR__ . '/config.php';
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
try {
    foreach (['host','username','database'] as $key) {
        if (empty($config[$key])) throw new RuntimeException('Missing database setting: ' . $key);
    }
    $conn = mysqli_init();
    $useSsl = $config['ssl'] ?? true;
    if ($useSsl) {
        if (empty($config['ca_file'])) throw new RuntimeException('Missing database setting: ca_file');
        mysqli_options($conn, MYSQLI_OPT_SSL_VERIFY_SERVER_CERT, true);
        mysqli_ssl_set($conn, null, null, $config['ca_file'], null, null);
    }
    mysqli_real_connect(
        $conn,
        $config['host'],
        $config['username'],
        $config['password'],
        $config['database'],
        (int)$config['port'],
        null,
        $useSsl ? MYSQLI_CLIENT_SSL : 0
    );
    mysqli_set_charset($conn, 'utf8mb4');
} catch (Throwable $e) {
    error_log('TiDB connection error: ' . $e->getMessage());
    http_response_code(500);
    exit('Database connection failed. Configure database/config.local.php and verify your TiDB CA certificate.');
}
