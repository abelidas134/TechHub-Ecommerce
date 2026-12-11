<?php
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store, no-cache, must-revalidate');

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    http_response_code(403);
    echo json_encode([
        'success' => false,
        'message' => 'Unauthorized access.'
    ]);
    exit;
}

require_once __DIR__ . '/../../database/connection.php';

try {
    $notifications = [];

    
    $pendingCountResult = $conn->query("
        SELECT COUNT(*) AS total
        FROM orders
        WHERE LOWER(COALESCE(status, '')) = 'pending'
    ");

    $pendingCount = (int) $pendingCountResult->fetch_assoc()['total'];

    
    $pendingOrders = $conn->query("
        SELECT id, total, created_at
        FROM orders
        WHERE LOWER(COALESCE(status, '')) = 'pending'
        ORDER BY created_at DESC, id DESC
        LIMIT 10
    ");

    while ($order = $pendingOrders->fetch_assoc()) {
        $notifications[] = [
            'type' => 'order',
            'title' => 'Pending Order',
            'message' => 'Order #ORD-' . (int) $order['id'] .
                ' is awaiting processing.',
            'href' => 'orders.php',
            'date' => $order['created_at']
        ];
    }

    
    $lowStockCountResult = $conn->query("
        SELECT COUNT(*) AS total
        FROM products
        WHERE stock > 0 AND stock <= 5
    ");

    $lowStockCount = (int) $lowStockCountResult->fetch_assoc()['total'];

    
    $lowStockProducts = $conn->query("
        SELECT id, name, stock
        FROM products
        WHERE stock > 0 AND stock <= 5
        ORDER BY stock ASC, name ASC
        LIMIT 10
    ");

    while ($product = $lowStockProducts->fetch_assoc()) {
        $notifications[] = [
            'type' => 'low_stock',
            'title' => 'Low Stock Alert',
            'message' => $product['name'] .
                ' has only ' . (int) $product['stock'] . ' unit(s) left.',
            'href' => 'inventory.php',
            'date' => null
        ];
    }

    
    $outStockCountResult = $conn->query("
        SELECT COUNT(*) AS total
        FROM products
        WHERE stock <= 0
    ");

    $outStockCount = (int) $outStockCountResult->fetch_assoc()['total'];

    
    $outStockProducts = $conn->query("
        SELECT id, name, stock
        FROM products
        WHERE stock <= 0
        ORDER BY name ASC
        LIMIT 10
    ");

    while ($product = $outStockProducts->fetch_assoc()) {
        $notifications[] = [
            'type' => 'out_of_stock',
            'title' => 'Out of Stock',
            'message' => $product['name'] . ' is currently out of stock.',
            'href' => 'inventory.php',
            'date' => null
        ];
    }

    echo json_encode([
        'success' => true,
        'count' => $pendingCount + $lowStockCount + $outStockCount,
        'summary' => [
            'pending_orders' => $pendingCount,
            'low_stock' => $lowStockCount,
            'out_of_stock' => $outStockCount
        ],
        'notifications' => $notifications
    ], JSON_UNESCAPED_UNICODE);

} catch (Throwable $e) {
    error_log('Notification API error: ' . $e->getMessage());

    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => 'Unable to load notifications.'
    ]);
}
