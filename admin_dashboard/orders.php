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

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_status'])) {
    $order_id = (int)$_POST['order_id'];
    $new_status = $conn->real_escape_string($_POST['status']);
    $conn->query("UPDATE orders SET status = '$new_status' WHERE id = $order_id");
    header("Location: orders.php");
    exit;
}

$orders = $conn->query("SELECT o.*, u.fullname FROM orders o LEFT JOIN users u ON o.user_id = u.id ORDER BY o.id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Orders | TechHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Admin</a>
            <div>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="users.php" class="btn btn-outline-light btn-sm me-2">Manage Users</a>
                <a href="../inventory_admin/inventory/inventory_admin.php" class="btn btn-warning btn-sm me-2">Inventory</a>
                <a href="../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </header>

    <div class="container pb-5">
        <h2 class="mb-4 fw-bold">All Customer Orders</h2>
        <div class="card-oc p-4">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>Order ID</th><th>Customer</th><th>Total</th><th>Date</th><th>Status</th><th>Action</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $orders->fetch_assoc()): ?>
                    <tr>
                        <td>#ORD-<?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['fullname'] ?? 'Guest') ?></td>
                        <td>₱<?= number_format($row['total'], 2) ?></td>
                        <td><?= date('M d, Y', strtotime($row['created_at'])) ?></td>
                        <td><span class="badge bg-secondary"><?= $row['status'] ?></span></td>
                        <td>
                            <form method="POST" class="d-flex gap-2">
                                <input type="hidden" name="order_id" value="<?= $row['id'] ?>">
                                <select name="status" class="form-select form-select-sm" style="width:120px;">
                                    <option <?= $row['status'] === 'Pending' ? 'selected' : '' ?>>Pending</option>
                                    <option <?= $row['status'] === 'Processing' ? 'selected' : '' ?>>Processing</option>
                                    <option <?= $row['status'] === 'Shipped' ? 'selected' : '' ?>>Shipped</option>
                                    <option <?= $row['status'] === 'Delivered' ? 'selected' : '' ?>>Delivered</option>
                                    <option <?= $row['status'] === 'Cancelled' ? 'selected' : '' ?>>Cancelled</option>
                                </select>
                                <button type="submit" name="update_status" class="btn btn-sm btn-primary">Save</button>
                            </form>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>