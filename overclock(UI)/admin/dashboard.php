<?php
if (session_status() !== PHP_SESSION_ACTIVE) session_start();

if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
    header('Location: ../../account_management/admin-login.php');
    exit;
}

require_once __DIR__ . '/../../database/connection.php';

function esc($value) {
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES, 'UTF-8');
}
function peso($value) {
    return '₱' . number_format((float)$value, 2);
}
function scalar(mysqli $conn, string $sql): float {
    $result = $conn->query($sql);
    $row = $result->fetch_row();
    return (float)($row[0] ?? 0);
}
function orderStatusClass($status): string {
    $status = strtolower(trim((string)$status));
    if (in_array($status, ['paid','delivered','completed'], true)) return 'b-green';
    if (in_array($status, ['cancelled','canceled','failed','refunded'], true)) return 'b-red';
    if (in_array($status, ['processing','shipped'], true)) return 'b-blue';
    return 'b-amber';
}

$adminName = $_SESSION['fullname'] ?? 'Administrator';
$totalCustomers = (int) scalar($conn, "SELECT COUNT(*) FROM users WHERE LOWER(role) <> 'admin'");
$totalProducts = (int) scalar($conn, "SELECT COUNT(*) FROM products");
$visibleProducts = (int) scalar($conn, "SELECT COUNT(*) FROM products WHERE visible = 1");
$totalOrders = (int) scalar($conn, "SELECT COUNT(*) FROM orders");
$totalSales = scalar($conn, "SELECT COALESCE(SUM(total),0) FROM orders WHERE LOWER(COALESCE(status,'')) NOT IN ('cancelled','canceled','failed','refunded')");
$pendingOrders = (int) scalar($conn, "SELECT COUNT(*) FROM orders WHERE LOWER(COALESCE(status,'')) = 'pending'");
$lowStock = (int) scalar($conn, "SELECT COUNT(*) FROM products WHERE stock > 0 AND stock <= 5");
$outOfStock = (int) scalar($conn, "SELECT COUNT(*) FROM products WHERE stock <= 0");

$recentOrders = $conn->query("
    SELECT o.id, o.total, o.payment_method, o.status, o.created_at,
           COALESCE(u.fullname, u.username, 'Guest') AS customer_name
    FROM orders o
    LEFT JOIN users u ON u.id = o.user_id
    ORDER BY o.created_at DESC, o.id DESC
    LIMIT 7
");

$recentUsers = $conn->query("
    SELECT fullname, username, email, id
    FROM users
    WHERE LOWER(role) <> 'admin'
    ORDER BY id DESC
    LIMIT 5
");

$stockProducts = $conn->query("
    SELECT id, name, stock
    FROM products
    WHERE stock <= 5
    ORDER BY stock ASC, name ASC
    LIMIT 6
");

$monthLabels = [];
$monthSales = [];
$monthMax = 1;
for ($i = 5; $i >= 0; $i--) {
    $monthStart = new DateTime('first day of this month');
    $monthStart->modify("-{$i} months");
    $key = $monthStart->format('Y-m');
    $monthLabels[] = $monthStart->format('M');
    $stmt = $conn->prepare("
        SELECT COALESCE(SUM(total),0)
        FROM orders
        WHERE DATE_FORMAT(created_at, '%Y-%m') = ?
          AND LOWER(COALESCE(status,'')) NOT IN ('cancelled','canceled','failed','refunded')
    ");
    $stmt->bind_param('s', $key);
    $stmt->execute();
    $monthSales[] = (float)$stmt->get_result()->fetch_row()[0];
    $stmt->close();
    $monthMax = max($monthMax, end($monthSales));
}
$monthMax = max($monthMax, 1);

$orderStats = [];
$statsResult = $conn->query("SELECT COALESCE(NULLIF(status,''),'Pending') AS status_name, COUNT(*) AS total FROM orders GROUP BY status_name");
while ($row = $statsResult->fetch_assoc()) $orderStats[$row['status_name']] = (int)$row['total'];

$initials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $adminName), 0, 2));
if ($initials === '') $initials = 'AD';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Dashboard | Overclock Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/theme.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
  <link href="dashboard.css" rel="stylesheet">
  <link href="style.css" rel="stylesheet">
</head>
<body class="admin-body" data-admin-page="dashboard" data-admin-name="<?= esc($adminName) ?>">
  <aside id="admin-sidebar"></aside>
  <div class="admin-main">
    <header id="admin-topbar"></header>
    <main class="admin-content">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
          <span class="admin-eyebrow">OVERCLOCK STORE MANAGEMENT</span>
          <h1 class="h3 fw-bold mb-1">Welcome back, <?= esc($adminName) ?>!</h1>
          <p class="text-muted small mb-0">Here's what's happening in your store.</p>
        </div>
        <div class="d-flex flex-wrap gap-2">
          <a href="inventory.php" class="btn btn-outline-secondary"><i class="bi bi-plus-lg me-1"></i> Add Product</a>
          <a href="orders.php" class="btn btn-primary"><i class="bi bi-clipboard-check me-1"></i> Manage Orders</a>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon"><i class="bi bi-people"></i></div><div><div class="stat-value"><?= number_format($totalCustomers) ?></div><div class="stat-label">Customers</div><div class="stat-note">Registered accounts</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon dark"><i class="bi bi-box-seam"></i></div><div><div class="stat-value"><?= number_format($totalProducts) ?></div><div class="stat-label">Products</div><div class="stat-note"><?= number_format($visibleProducts) ?> visible in store</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon"><i class="bi bi-clipboard-check"></i></div><div><div class="stat-value"><?= number_format($totalOrders) ?></div><div class="stat-label">Orders</div><div class="stat-note">All order records</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon green"><i class="bi bi-currency-exchange"></i></div><div><div class="stat-value stat-money"><?= peso($totalSales) ?></div><div class="stat-label">Total Sales</div><div class="stat-note">Excludes cancelled</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon amber"><i class="bi bi-exclamation-triangle"></i></div><div><div class="stat-value"><?= number_format($pendingOrders) ?></div><div class="stat-label">Pending Orders</div><div class="stat-note">Awaiting processing</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon red"><i class="bi bi-layers"></i></div><div><div class="stat-value"><?= number_format($lowStock + $outOfStock) ?></div><div class="stat-label">Low Stock</div><div class="stat-note"><?= $outOfStock ?> out of stock</div></div></div></div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-8">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
              <div><h2 class="mb-0">Sales Overview</h2><span class="text-muted small">Last six months · actual order data</span></div>
              <span class="badge-status b-green no-dot">Live database</span>
            </div>
            <div class="admin-sales-chart">
              <?php foreach ($monthSales as $index => $amount): ?>
                <div class="admin-bar-col">
                  <span class="admin-bar-value"><?= $amount >= 1000 ? '₱'.number_format($amount/1000,1).'k' : peso($amount) ?></span>
                  <div class="admin-bar-track"><div class="admin-bar-fill <?= $index === 5 ? 'current' : '' ?>" style="height:<?= max(3, ($amount / $monthMax) * 100) ?>%"></div></div>
                  <span class="admin-bar-label"><?= esc($monthLabels[$index]) ?></span>
                </div>
              <?php endforeach; ?>
            </div>
          </section>
        </div>
        <div class="col-lg-4">
          <section class="card-oc h-100">
            <h2 class="mb-3">Order Statistics</h2>
            <?php $statusColors = ['pending'=>'#F59E0B','processing'=>'#2563EB','shipped'=>'#60A5FA','delivered'=>'#15803D','cancelled'=>'#DC2626','canceled'=>'#DC2626']; ?>
            <?php $statsTotal = array_sum($orderStats); ?>
            <div class="order-summary-number"><strong><?= number_format($statsTotal) ?></strong><span>total orders</span></div>
            <div class="admin-status-list">
              <?php if ($orderStats): foreach ($orderStats as $status => $count): ?>
                <div class="admin-status-row"><span><i style="background:<?= $statusColors[strtolower($status)] ?? '#94A3B8' ?>"></i><?= esc(ucfirst($status)) ?></span><strong><?= number_format($count) ?></strong></div>
              <?php endforeach; else: ?>
                <p class="text-muted small mb-0">No order records yet.</p>
              <?php endif; ?>
            </div>
          </section>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-xl-8">
          <section class="card-oc p-0 h-100">
            <div class="d-flex justify-content-between align-items-center p-3 pb-0">
              <div><h2 class="mb-0">Recent Orders</h2><span class="text-muted small">Latest customer transactions</span></div>
              <a href="orders.php" class="btn btn-outline-secondary btn-sm">View All</a>
            </div>
            <div class="table-responsive mt-2">
              <table class="table admin-live-table mb-0">
                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
                <tbody>
                <?php if ($recentOrders->num_rows): while ($order = $recentOrders->fetch_assoc()): ?>
                  <tr>
                    <td><strong>#ORD-<?= (int)$order['id'] ?></strong></td>
                    <td><?= esc($order['customer_name']) ?></td>
                    <td><?= $order['created_at'] ? esc(date('M d, Y', strtotime($order['created_at']))) : '—' ?></td>
                    <td class="fw-semibold"><?= peso($order['total']) ?></td>
                    <td><?= esc($order['payment_method'] ?: '—') ?></td>
                    <td><span class="badge-status <?= esc(orderStatusClass($order['status'])) ?>"><?= esc($order['status'] ?: 'Pending') ?></span></td>
                  </tr>
                <?php endwhile; else: ?>
                  <tr><td colspan="6" class="text-center text-muted py-4">No orders found.</td></tr>
                <?php endif; ?>
                </tbody>
              </table>
            </div>
          </section>
        </div>
        <div class="col-xl-4">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="mb-0">New Customers</h2><a href="users.php" class="btn btn-outline-secondary btn-sm">View All</a></div>
            <?php if ($recentUsers->num_rows): while ($customer = $recentUsers->fetch_assoc()):
              $customerName = $customer['fullname'] ?: $customer['username'] ?: 'Customer';
              $customerInitials = strtoupper(substr(preg_replace('/[^A-Za-z]/', '', $customerName), 0, 2));
            ?>
              <div class="list-item"><span class="avatar"><?= esc($customerInitials ?: 'CU') ?></span><div class="list-main"><strong><?= esc($customerName) ?></strong><span><?= esc($customer['email']) ?></span></div></div>
            <?php endwhile; else: ?>
              <p class="text-muted small mb-0">No customer accounts found.</p>
            <?php endif; ?>
          </section>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-lg-6">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-center mb-3"><h2 class="mb-0">Inventory Summary</h2><a href="inventory.php" class="btn btn-outline-secondary btn-sm">Manage</a></div>
            <div class="row g-2">
              <div class="col-4"><div class="inventory-mini"><strong class="text-success"><?= number_format(max(0, $totalProducts - $lowStock - $outOfStock)) ?></strong><span>In stock</span></div></div>
              <div class="col-4"><div class="inventory-mini"><strong class="text-warning"><?= number_format($lowStock) ?></strong><span>Low stock</span></div></div>
              <div class="col-4"><div class="inventory-mini"><strong class="text-danger"><?= number_format($outOfStock) ?></strong><span>Out of stock</span></div></div>
            </div>
            <p class="text-muted small mt-3 mb-0">Low stock is defined as 1–5 units. Out of stock means zero or fewer units.</p>
          </section>
        </div>
        <div class="col-lg-6">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-center mb-2"><h2 class="mb-0">Low-Stock Products</h2><a href="inventory.php" class="btn btn-outline-secondary btn-sm">Restock</a></div>
            <?php if ($stockProducts->num_rows): while ($product = $stockProducts->fetch_assoc()): ?>
              <div class="stock-row"><div><strong><?= esc($product['name']) ?></strong><span>Product #<?= (int)$product['id'] ?></span></div><span class="stock-count <?= (int)$product['stock'] <= 0 ? 'empty' : '' ?>"><?= (int)$product['stock'] ?> left</span></div>
            <?php endwhile; else: ?>
              <p class="text-muted small mb-0">All products currently have more than 5 units in stock.</p>
            <?php endif; ?>
          </section>
        </div>
      </div>
      <p class="admin-footnote mt-4 mb-0">Dashboard figures are calculated from the current TechHub database.</p>
    </main>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/layout.js?v=<?=filemtime(__DIR__.'/../assets/js/layout.js')?>"></script>
</body>
</html>
