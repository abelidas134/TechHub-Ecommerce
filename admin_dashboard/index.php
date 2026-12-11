<?php
session_start();
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: ../account_management/admin-login.php");
    exit;
}

header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');

require_once __DIR__ . "/../database/connection.php";

$total_users = $conn->query("SELECT COUNT(*) FROM users")->fetch_row()[0];
$total_products = $conn->query("SELECT COUNT(*) FROM products")->fetch_row()[0];
$total_sales = $conn->query("SELECT SUM(total) FROM orders WHERE status != 'Cancelled'")->fetch_row()[0] ?? 0;
$total_orders = $conn->query("SELECT COUNT(*) FROM orders")->fetch_row()[0];

$recent_orders = $conn->query("SELECT o.*, u.fullname FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC LIMIT 5");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Dashboard | TechHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Admin</a>
            <div>
                <a href="users.php" class="btn btn-outline-light btn-sm me-2">Manage Users</a>
                <a href="orders.php" class="btn btn-outline-light btn-sm me-2">Manage Orders</a>
               <a href="../inventory_admin/inventory/inventory_admin.php" class="btn btn-warning btn-sm me-2">Inventory</a>
                <a href="../public_catalog/index.php" class="btn btn-outline-light btn-sm me-2">View Store</a>
                <a href="../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </header>

    <div class="container pb-5">
        <h2 class="mb-4 fw-bold">Dashboard Overview</h2>
        
        <div class="row g-4 mb-4">
            <div class="col-md-3">
                <div class="card-oc p-4 bg-primary text-white">
                    <h5>Total Sales</h5>
                    <h2>₱<?= number_format($total_sales, 2) ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-oc p-4 bg-success text-white">
                    <h5>Total Orders</h5>
                    <h2><?= $total_orders ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-oc p-4 bg-info text-white">
                    <h5>Total Products</h5>
                    <h2><?= $total_products ?></h2>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card-oc p-4 bg-warning text-dark">
                    <h5>Registered Users</h5>
                    <h2><?= $total_users ?></h2>
                </div>
            </div>
        </div>

        <div class="card-oc p-4">
            <h4 class="mb-3">Recent Transactions</h4>
            <table class="table table-hover">
                <thead>
                    <tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Status</th><th>Date</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $recent_orders->fetch_assoc()): ?>
                    <tr>
                        <td>#ORD-<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['fullname'] ?? 'Guest') ?></td>
                        <td>₱<?= number_format($row['total'], 2) ?></td>
                        <td><span class="badge bg-secondary"><?= $row['status'] ?></span></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
    <script src="admin_dashboard.js"></script>
</body>
</html>