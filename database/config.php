<?php
// Configure TiDB credentials in database/config.local.php or environment variables.
// Do not commit real database credentials to source control.
$localConfig = __DIR__ . '/config.local.php';
if (is_file($localConfig)) {
    return require $localConfig;
}
return [
    'host' => getenv('TIDB_HOST') ?: 'gateway01.ap-northeast-1.prod.aws.tidbcloud.com',
    'port' => (int)(getenv('TIDB_PORT') ?: 4000),
    'database' => getenv('TIDB_DATABASE') ?: 'ecommerce_db',
    'username' => getenv('TIDB_USERNAME') ?: '23J949WnJ27g7NQ.root',
    'password' => getenv('TIDB_PASSWORD') ?: 'z0ATXAR6EhZUEK0t',
    'ca_file' => getenv('TIDB_CA_FILE') ?: 'C:/xampp/mysql/bin/isrgrootx1.pem',
];
