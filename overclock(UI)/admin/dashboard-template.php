<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dashboard — Overclock Admin</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../assets/css/theme.css" rel="stylesheet">
</head>
<body class="admin-body" data-admin-page="dashboard">
  <aside class="admin-sidebar" id="admin-sidebar"></aside>
  <div class="admin-main">
    <header class="admin-topbar" id="admin-topbar"></header>

    <main class="admin-content">
      <div class="d-flex flex-wrap justify-content-between align-items-start gap-3 mb-4">
        <div>
          <h1 class="h4 fw-bold mb-1">Welcome back, Alex!</h1>
          <p class="text-muted small mb-0">Here's what's happening in your store today.</p>
        </div>
        <div class="d-flex gap-2">
          <a href="inventory.php" class="btn btn-outline-secondary"><i class="bi bi-plus me-1"></i>Add Product</a>
          <a href="orders.php" class="btn btn-primary"><i class="bi bi-clipboard-check me-1"></i>Manage Orders</a>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon"><i class="bi bi-people"></i></div><div><div class="stat-value">10</div><div class="stat-label">Customers</div><div class="stat-note">+1 since Nov 1</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon dark"><i class="bi bi-box-seam"></i></div><div><div class="stat-value">25</div><div class="stat-label">Products</div><div class="stat-note">24 visible in store</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon"><i class="bi bi-clipboard-check"></i></div><div><div class="stat-value">14</div><div class="stat-label">Orders</div><div class="stat-note">11 active / completed</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon green"><i class="bi bi-currency-exchange"></i></div><div><div class="stat-value">₱186k</div><div class="stat-label">Total Sales</div><div class="stat-note">Excludes cancelled</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon amber"><i class="bi bi-exclamation-triangle"></i></div><div><div class="stat-value">2</div><div class="stat-label">Pending Orders</div><div class="stat-note">Need processing</div></div></div></div>
        <div class="col-6 col-md-4 col-xl-2"><div class="stat-card"><div class="stat-icon red"><i class="bi bi-layers"></i></div><div><div class="stat-value">5</div><div class="stat-label">Low-Stock</div><div class="stat-note">At or below 5 units</div></div></div></div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-8">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-start">
              <div>
                <h2 class="mb-0">Sales Overview</h2>
                <span class="text-muted small">Monthly sales, Jul–Dec 2026 (sample data)</span>
              </div>
              <span class="badge-status b-green no-dot">▲ 18% Nov vs Oct</span>
            </div>
            <div class="bar-chart">
              <div class="bar-col"><span class="bar-value">₱248k</span><div class="bar" style="height:55%"></div></div>
              <div class="bar-col"><span class="bar-value">₱312k</span><div class="bar" style="height:70%"></div></div>
              <div class="bar-col"><span class="bar-value">₱290k</span><div class="bar" style="height:64%"></div></div>
              <div class="bar-col"><span class="bar-value">₱357k</span><div class="bar" style="height:79%"></div></div>
              <div class="bar-col"><span class="bar-value">₱421k</span><div class="bar highlight" style="height:94%"></div></div>
              <div class="bar-col"><span class="bar-value">₱98k</span><div class="bar" style="height:22%"></div></div>
            </div>
            <div class="bar-labels"><span>Jul</span><span>Aug</span><span>Sep</span><span>Oct</span><span>Nov</span><span>Dec</span></div>
          </section>
        </div>
        <div class="col-lg-4">
          <section class="card-oc h-100">
            <h2 class="mb-3">Order Statistics</h2>
            <div class="donut"><div class="donut-center"><strong>14</strong><span>orders</span></div></div>
            <div class="legend">
              <div class="legend-item"><span class="swatch" style="background:#F59E0B"></span>Pending<strong>2</strong></div>
              <div class="legend-item"><span class="swatch" style="background:#0066FF"></span>Processing<strong>2</strong></div>
              <div class="legend-item"><span class="swatch" style="background:#60A5FA"></span>Shipped<strong>3</strong></div>
              <div class="legend-item"><span class="swatch" style="background:#15803D"></span>Delivered<strong>4</strong></div>
              <div class="legend-item"><span class="swatch" style="background:#DC2626"></span>Cancelled<strong>3</strong></div>
            </div>
          </section>
        </div>
      </div>

      <div class="row g-3 mb-4">
        <div class="col-lg-8">
          <section class="card-oc p-0 h-100">
            <div class="d-flex justify-content-between align-items-center p-3 pb-0">
              <h2 class="mb-0">Recent Orders</h2>
              <a href="orders.php" class="btn btn-outline-secondary btn-sm">View All</a>
            </div>
            <div class="table-responsive mt-2">
              <table class="table">
                <thead><tr><th>Order</th><th>Customer</th><th>Date</th><th>Total</th><th>Payment</th><th>Status</th></tr></thead>
                <tbody>
                  <tr><td><a href="orders.php"><strong>ORD-1014</strong></a></td><td>Juan Dela Cruz</td><td>Dec 1, 2026</td><td>₱7,798</td><td><span class="badge-status b-green">Paid</span></td><td><span class="badge-status b-amber">Pending</span></td></tr>
                  <tr><td><a href="orders.php"><strong>ORD-1013</strong></a></td><td>Sofia Navarro</td><td>Nov 30, 2026</td><td>₱5,149</td><td><span class="badge-status b-amber">Unpaid</span></td><td><span class="badge-status b-amber">Pending</span></td></tr>
                  <tr><td><a href="orders.php"><strong>ORD-1012</strong></a></td><td>Kim Villanueva</td><td>Nov 29, 2026</td><td>₱21,998</td><td><span class="badge-status b-green">Paid</span></td><td><span class="badge-status b-blue">Processing</span></td></tr>
                  <tr><td><a href="orders.php"><strong>ORD-1011</strong></a></td><td>Juan Dela Cruz</td><td>Nov 28, 2026</td><td>₱6,499</td><td><span class="badge-status b-green">Paid</span></td><td><span class="badge-status b-blue">Processing</span></td></tr>
                  <tr><td><a href="orders.php"><strong>ORD-1010</strong></a></td><td>Miguel Torres</td><td>Nov 26, 2026</td><td>₱14,598</td><td><span class="badge-status b-green">Paid</span></td><td><span class="badge-status b-blue">Shipped</span></td></tr>
                  <tr><td><a href="orders.php"><strong>ORD-1009</strong></a></td><td>Carlo Reyes</td><td>Nov 24, 2026</td><td>₱13,498</td><td><span class="badge-status b-amber">Unpaid</span></td><td><span class="badge-status b-blue">Shipped</span></td></tr>
                </tbody>
              </table>
            </div>
          </section>
        </div>
        <div class="col-lg-4">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h2 class="mb-0">Recent Registrations</h2>
              <a href="accounts.php" class="btn btn-outline-secondary btn-sm">View All</a>
            </div>
            <div class="list-item"><span class="avatar">SN</span><div class="list-main"><strong>Sofia Navarro</strong><span>sofia.navarro@email.com</span></div><span class="text-muted small">Nov 29</span></div>
            <div class="list-item"><span class="avatar">RC</span><div class="list-main"><strong>Rafael Cruz</strong><span>rafael.cruz@email.com</span></div><span class="text-muted small">Nov 8</span></div>
            <div class="list-item"><span class="avatar">KV</span><div class="list-main"><strong>Kim Villanueva</strong><span>kim.villanueva@email.com</span></div><span class="text-muted small">Oct 16</span></div>
            <div class="list-item"><span class="avatar">MT</span><div class="list-main"><strong>Miguel Torres</strong><span>miguel.torres@email.com</span></div><span class="text-muted small">Sep 4</span></div>
            <div class="list-item"><span class="avatar">BM</span><div class="list-main"><strong>Bea Mendoza</strong><span>bea.mendoza@email.com</span></div><span class="text-muted small">Aug 11</span></div>
          </section>
        </div>
      </div>

      <div class="row g-3">
        <div class="col-lg-6">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
              <h2 class="mb-0">Inventory Summary</h2>
              <a href="inventory.php" class="btn btn-outline-secondary btn-sm">Manage</a>
            </div>
            <div class="row g-2 mb-3">
              <div class="col-4"><div class="stat-card" style="padding:.75rem"><div><div class="stat-value" style="color:var(--oc-green);font-size:1.2rem">15</div><div class="stat-label">In stock</div></div></div></div>
              <div class="col-4"><div class="stat-card" style="padding:.75rem"><div><div class="stat-value" style="color:var(--oc-amber);font-size:1.2rem">5</div><div class="stat-label">Low stock</div></div></div></div>
              <div class="col-4"><div class="stat-card" style="padding:.75rem"><div><div class="stat-value" style="color:var(--oc-red);font-size:1.2rem">5</div><div class="stat-label">Out of stock</div></div></div></div>
            </div>
            <h3 class="text-muted" style="font-size:.7rem;text-transform:uppercase;letter-spacing:.06em">Units in stock by category</h3>
            <div class="progress-row"><div class="d-flex justify-content-between small"><span>Keyboards</span><strong>46 units</strong></div><div class="bar-track"><div class="bar-fill" style="width:44%"></div></div></div>
            <div class="progress-row"><div class="d-flex justify-content-between small"><span>Mouse</span><strong>86 units</strong></div><div class="bar-track"><div class="bar-fill" style="width:82%"></div></div></div>
            <div class="progress-row"><div class="d-flex justify-content-between small"><span>Headsets</span><strong>105 units</strong></div><div class="bar-track"><div class="bar-fill" style="width:100%"></div></div></div>
            <div class="progress-row"><div class="d-flex justify-content-between small"><span>Monitors</span><strong>44 units</strong></div><div class="bar-track"><div class="bar-fill" style="width:42%"></div></div></div>
            <div class="progress-row mb-0"><div class="d-flex justify-content-between small"><span>Memory</span><strong>87 units</strong></div><div class="bar-track"><div class="bar-fill" style="width:83%"></div></div></div>
          </section>
        </div>
        <div class="col-lg-6">
          <section class="card-oc h-100">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <h2 class="mb-0">Low-Stock Products</h2>
              <a href="inventory.php" class="btn btn-outline-secondary btn-sm">Restock</a>
            </div>
            <div class="list-item"><div class="ph-img" style="width:44px"></div><div class="list-main"><strong>VX-K90 Wireless Keyboard</strong><span>Keyboards · P003</span></div><span class="badge-status b-red">Out of Stock</span><strong>0</strong></div>
            <div class="list-item"><div class="ph-img" style="width:44px"></div><div class="list-main"><strong>Echo H9 Studio Headset</strong><span>Headsets · P009</span></div><span class="badge-status b-red">Out of Stock</span><strong>0</strong></div>
            <div class="list-item"><div class="ph-img" style="width:44px"></div><div class="list-main"><strong>Vista 34" Ultrawide Monitor</strong><span>Monitors · P012</span></div><span class="badge-status b-amber">Low Stock</span><strong>2</strong></div>
            <div class="list-item"><div class="ph-img" style="width:44px"></div><div class="list-main"><strong>Glide M1 Ergonomic Mouse</strong><span>Mouse · P006</span></div><span class="badge-status b-amber">Low Stock</span><strong>3</strong></div>
            <div class="list-item"><div class="ph-img" style="width:44px"></div><div class="list-main"><strong>VX-K60 Compact TKL Keyboard</strong><span>Keyboards · P002</span></div><span class="badge-status b-amber">Low Stock</span><strong>4</strong></div>
          </section>
        </div>
      </div>
    </main>
  </div>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../assets/js/layout.js?v=<?=filemtime(__DIR__.'/../assets/js/layout.js')?>"></script>
</body>
</html>