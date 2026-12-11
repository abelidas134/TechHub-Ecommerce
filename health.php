<?php
// Render health check: verifies PHP and the configured TiDB connection.
header('Content-Type: application/json; charset=utf-8');
require __DIR__ . '/database/connection.php';
echo json_encode(['status' => 'ok']);
