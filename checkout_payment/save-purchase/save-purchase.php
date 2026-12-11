<?php
header('Content-Type: application/json; charset=utf-8');
session_start();

require_once __DIR__ . "/../../database/connection.php";

function respond($status, $payload) {
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $result = $conn->query("SELECT * FROM orders ORDER BY id DESC");
    $orders = [];
    while ($row = $result->fetch_assoc()) {
        $order_id = $row['id'];
        $itemRes = $conn->query("SELECT oi.*, p.name FROM order_items oi JOIN products p ON p.id = oi.product_id WHERE oi.order_id = $order_id");
        $items = [];
        while ($item = $itemRes->fetch_assoc()) {
            $items[] = [
                'id' => $item['product_id'],
                'name' => $item['name'],
                'price' => $item['price'],
                'quantity' => $item['quantity']
            ];
        }
        $row['items'] = $items;
        $row['customer'] = "Customer #" . $row['user_id']; 
        $row['paymentStatus'] = $row['status'];
		$row['paymentMethod'] = $row['payment_method']; 
		$row['date'] = $row['created_at'];
        $orders[] = $row;
    }
    respond(200, ['purchases' => $orders]);
}

$request = json_decode(file_get_contents('php://input'), true);
if (!$request) respond(400, ['error' => 'Invalid JSON']);

$user_id = $_SESSION['user_id'] ?? 1; 
$total = 0;
$items = $request['items'] ?? [];

if (empty($items)) respond(422, ['error' => 'Cart is empty']);

foreach ($items as $i => $item) {
    $pid = (int)$item['id'];
    $res = $conn->query("SELECT price FROM products WHERE id = $pid");
    if ($prod = $res->fetch_assoc()) {
        $items[$i]['price'] = $prod['price'];
        $total += $prod['price'] * $item['quantity'];
    }
}

$payment = $request['paymentMethod'] === 'gcash' ? 'GCash' : 'COD';
$status = $payment === 'GCash' ? 'Paid' : 'Pending';

$stmt = $conn->prepare("INSERT INTO orders (user_id, total, payment_method, status) VALUES (?, ?, ?, ?)");
$stmt->bind_param("idss", $user_id, $total, $payment, $status);
$stmt->execute();
$order_id = $conn->insert_id;

foreach ($items as $item) {
    $stmt2 = $conn->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");
    $stmt2->bind_param("iiid", $order_id, $item['id'], $item['quantity'], $item['price']);
    $stmt2->execute();
}

if (isset($_SESSION['cart_token'])) {
    $token = $_SESSION['cart_token'];
    $conn->query("DELETE FROM cart_items WHERE cart_token = '$token'");
}

$purchase = [
    'id' => 'ORD-' . $order_id,
    'customer' => "Customer #$user_id",
    'total' => $total,
    'paymentStatus' => $status,
    'date' => date('Y-m-d H:i:s'),
    'items' => $items
];

respond(201, ['purchase' => $purchase]);
?>