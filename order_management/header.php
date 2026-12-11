<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>TechHub | Orders</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body>
  <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      <div>
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="me-3 text-light">Hello, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>
          <?php if (($_SESSION['role'] ?? '') === 'admin'): ?>
            <a href="../inventory_admin/inventory/inventory_admin.php" class="btn btn-warning btn-sm me-2 fw-bold">Admin Panel</a>
          <?php endif; ?>
          <a href="../account_management/dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
          <a href="../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="../account_management/login.php" class="btn btn-primary btn-sm me-2">Login</a>
          <a href="../account_management/register.php" class="btn btn-outline-light btn-sm">Register</a>
        <?php endif; ?>
      </div>
    </div>
  </header>
  <div class="container pb-5">