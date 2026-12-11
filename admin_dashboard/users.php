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
$users = $conn->query("SELECT * FROM users ORDER BY id DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Manage Users | TechHub</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body class="bg-light">
    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
        <div class="container d-flex justify-content-between align-items-center">
            <a href="index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Admin</a>
            <div>
                <a href="index.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
                <a href="orders.php" class="btn btn-outline-light btn-sm me-2">Manage Orders</a>
                <a href="../inventory_admin/inventory/inventory_admin.php" class="btn btn-warning btn-sm me-2">Inventory</a>
                <a href="../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
            </div>
        </div>
    </header>

    <div class="container pb-5">
        <h2 class="mb-4 fw-bold">Manage Accounts</h2>
        <div class="card-oc p-4">
            <table class="table table-hover align-middle">
                <thead>
                    <tr><th>ID</th><th>Full Name</th><th>Username</th><th>Email</th><th>Role</th></tr>
                </thead>
                <tbody>
                    <?php while($row = $users->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['id'] ?></td>
                        <td><?= htmlspecialchars($row['fullname']) ?></td>
                        <td><?= htmlspecialchars($row['username']) ?></td>
                        <td><?= htmlspecialchars($row['email']) ?></td>
                        <td>
                            <span class="badge <?= ($row['role'] ?? '') === 'admin' ? 'bg-danger' : 'bg-primary' ?>">
                                <?= ucfirst($row['role'] ?? 'customer') ?>
                            </span>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>