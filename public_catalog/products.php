<?php
session_start();
require_once __DIR__ . "/db.php";

$productColumns = array_column(
    $conn->query("SHOW COLUMNS FROM products")->fetch_all(MYSQLI_ASSOC),
    "Field"
);
$hasVisible = in_array("visible", $productColumns, true);
$hasOldPrice = in_array("old_price", $productColumns, true);
$hasFeatured = in_array("is_featured", $productColumns, true);
$hasSold = in_array("sold", $productColumns, true);

$q        = trim($_GET['q']        ?? '');
$category = trim($_GET['category'] ?? '');
$minPrice = trim($_GET['min']      ?? '');
$maxPrice = trim($_GET['max']      ?? '');
$onSaleRequested = isset($_GET['on_sale']);
$onSale   = $onSaleRequested && $hasOldPrice;
$saleFilterUnavailable = $onSaleRequested && !$hasOldPrice;
$inStock  = isset($_GET['in_stock']);
$sort     = $_GET['sort'] ?? ($hasFeatured ? 'featured' : 'newest');
$page     = max(1, (int)($_GET['page'] ?? 1));
$perPage  = 9;
$offset   = ($page - 1) * $perPage;


$visibleCondition = $hasVisible ? " AND p.visible=1" : "";
$catList = $conn->query("
  SELECT c.id, c.name, COUNT(p.id) AS cnt
  FROM categories c LEFT JOIN products p ON p.category_id=c.id$visibleCondition
  GROUP BY c.id ORDER BY c.id
")->fetch_all(MYSQLI_ASSOC);


$where  = [];
$where[] = $hasVisible ? "p.visible = 1" : "1 = 1";
$params = []; $types = "";

if ($q !== '') {
    $where[]  = "(p.name LIKE ? OR p.description LIKE ?)";
    $params[] = "%$q%"; $params[] = "%$q%"; $types .= "ss";
}
if ($category !== '') {
    $where[]  = "c.name = ?";
    $params[] = $category; $types .= "s";
}
if ($minPrice !== '' && is_numeric($minPrice)) {
    $where[]  = "p.price >= ?";
    $params[] = (float)$minPrice; $types .= "d";
}
if ($maxPrice !== '' && is_numeric($maxPrice)) {
    $where[]  = "p.price <= ?";
    $params[] = (float)$maxPrice; $types .= "d";
}
if ($onSale) $where[] = "p.old_price IS NOT NULL AND p.old_price > p.price";
if ($inStock) $where[] = "p.stock > 0";

$whereSQL = "WHERE " . implode(" AND ", $where);

$orderMap = [
  'newest'     => "p.id DESC",
  'price_asc'  => "p.price ASC",
  'price_desc' => "p.price DESC",
  'name'       => "p.name ASC",
];
if ($hasFeatured) $orderMap['featured'] = "p.is_featured DESC, p.id";
if ($hasSold) $orderMap['best'] = "p.sold DESC, p.id DESC";
$orderSQL = $orderMap[$sort] ?? $orderMap['newest'];
if (!isset($orderMap[$sort])) $sort = 'newest';
$sortOptions = [];
if ($hasFeatured) $sortOptions['featured'] = 'Featured';
if ($hasSold) $sortOptions['best'] = 'Best Selling';
$sortOptions += [
  'newest'     => 'Newest',
  'price_asc'  => 'Price: Low to High',
  'price_desc' => 'Price: High to Low',
  'name'       => 'Name: A to Z',
];


$cntSql  = "SELECT COUNT(*) FROM products p JOIN categories c ON c.id=p.category_id $whereSQL";
$cntStmt = $conn->prepare($cntSql);
if ($types) $cntStmt->bind_param($types, ...$params);
$cntStmt->execute();
$total = (int)$cntStmt->get_result()->fetch_row()[0];
$totalPages = max(1, (int)ceil($total / $perPage));


$sql = "SELECT p.*, c.name AS category, 4.8 AS avg_rating
        FROM products p JOIN categories c ON c.id=p.category_id
        $whereSQL ORDER BY $orderSQL LIMIT $perPage OFFSET $offset";
$stmt = $conn->prepare($sql);
if ($types) $stmt->bind_param($types, ...$params);
$stmt->execute();
$products = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = "Shop All Products — Overclock";
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= htmlspecialchars($pageTitle) ?></title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="../overclock(UI)/assets/css/theme.css" rel="stylesheet">
</head>
<body data-page="shop">
    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      <div>
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="me-3 text-light">Hello, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>
          <a href="../account_management/dashboard.php" class="btn btn-outline-light btn-sm me-2">Dashboard</a>
          <a href="../account_management/logout.php" class="btn btn-danger btn-sm">Logout</a>
        <?php else: ?>
          <a href="../account_management/login.php" class="btn btn-primary btn-sm me-2">Login</a>
          <a href="../account_management/register.php" class="btn btn-outline-light btn-sm">Register</a>
        <?php endif; ?>
      </div>
    </div>
	</header>

  <div class="page-banner">
    <div class="container">
      <nav class="crumbs"><a href="index.php">Home</a><span>/</span><a href="products.php">Shop</a></nav>
      <h1>All Products</h1>
      <p>Browse our full range of gaming gear and PC components.</p>
    </div>
  </div>

  <main class="container pb-5">
    <?php if ($saleFilterUnavailable): ?>
      <div class="alert alert-warning">
        Sale filtering is unavailable because this database has no sale-price field.
      </div>
    <?php endif; ?>
    <div class="row g-4">

      
      <aside class="col-lg-3">
        <form method="GET" action="products.php" class="card-oc">
          <div class="filter-group">
            <h4>Search</h4>
            <input class="form-control" type="search" name="q" value="<?= htmlspecialchars($q) ?>" placeholder="Product name...">
          </div>

          <div class="filter-group">
            <h4>Category</h4>
            <?php foreach ($catList as $c): ?>
              <?php
                $checked = in_array($category, [$c['name']], true) ? 'checked' : '';
              ?>
              <div class="form-check">
                <input class="form-check-input" type="radio" name="category"
                       id="cat-<?= (int)$c['id'] ?>" value="<?= htmlspecialchars($c['name']) ?>"
                       <?= $checked ?>>
                <label class="form-check-label" for="cat-<?= (int)$c['id'] ?>">
                  <?= htmlspecialchars($c['name']) ?>
                  <span class="text-muted">(<?= (int)$c['cnt'] ?>)</span>
                </label>
              </div>
            <?php endforeach; ?>
            <div class="form-check mt-1">
              <input class="form-check-input" type="radio" name="category" id="cat-all" value=""
                     <?= $category === '' ? 'checked' : '' ?>>
              <label class="form-check-label" for="cat-all">All categories</label>
            </div>
          </div>

          <div class="filter-group">
            <h4>Price (₱)</h4>
            <div class="price-inputs">
              <input class="form-control" type="number" name="min" min="0" value="<?= htmlspecialchars($minPrice) ?>" placeholder="Min">
              <span class="text-muted">–</span>
              <input class="form-control" type="number" name="max" min="0" value="<?= htmlspecialchars($maxPrice) ?>" placeholder="Max">
            </div>
          </div>

          <div class="filter-group">
            <h4>Availability</h4>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="a1" name="in_stock" value="1" <?= $inStock ? 'checked' : '' ?>>
              <label class="form-check-label" for="a1">In stock only</label>
            </div>
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="a2" name="on_sale" value="1"
                     <?= $onSale ? 'checked' : '' ?> <?= !$hasOldPrice ? 'disabled' : '' ?>>
              <label class="form-check-label" for="a2">
                On sale<?= !$hasOldPrice ? ' (unavailable)' : '' ?>
              </label>
            </div>
          </div>

          <input type="hidden" name="sort" value="<?= htmlspecialchars($sort) ?>">
          <button class="btn btn-primary w-100 mb-2" type="submit">Apply Filters</button>
          <a class="btn btn-outline-secondary w-100" href="products.php">Clear All Filters</a>
        </form>
      </aside>

      
      <section class="col-lg-9">
        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-3">
          <div class="text-muted small">
            <i class="bi bi-funnel me-1"></i>Showing <strong><?= count($products) ?></strong>
            of <?= $total ?> products
          </div>
          <form method="GET" action="products.php" class="d-flex align-items-center gap-2">
            <?php foreach (['q','category','min','max'] as $keep): ?>
              <?php if (!empty($$keep)): ?>
                <input type="hidden" name="<?= $keep ?>" value="<?= htmlspecialchars($$keep) ?>">
              <?php endif; ?>
            <?php endforeach; ?>
            <?php if ($inStock): ?><input type="hidden" name="in_stock" value="1"><?php endif; ?>
            <?php if ($onSale):  ?><input type="hidden" name="on_sale"  value="1"><?php endif; ?>

            <label class="form-label mb-0" for="sort">Sort by</label>
            <select class="form-select form-select-sm" name="sort" id="sort" style="width:auto" onchange="this.form.submit()">
              <?php foreach ($sortOptions as $k=>$v): ?>
                <option value="<?= $k ?>" <?= $sort===$k?'selected':'' ?>><?= $v ?></option>
              <?php endforeach; ?>
            </select>
          </form>
        </div>

        <?php if (!empty($q) || !empty($category) || $onSale || $inStock): ?>
          <div class="d-flex gap-2 mb-3 flex-wrap">
            <?php if ($category): ?><span class="badge-status b-blue no-dot"><?= htmlspecialchars($category) ?></span><?php endif; ?>
            <?php if ($q):        ?><span class="badge-status b-blue no-dot">Search: <?= htmlspecialchars($q) ?></span><?php endif; ?>
            <?php if ($onSale):   ?><span class="badge-status b-blue no-dot">On sale</span><?php endif; ?>
            <?php if ($inStock):  ?><span class="badge-status b-blue no-dot">In stock</span><?php endif; ?>
          </div>
        <?php endif; ?>

        <div class="row g-3">
          <?php if (empty($products)): ?>
            <div class="col-12">
              <div class="card-oc text-center py-5">
                <p class="text-muted mb-0">No products match your filters.</p>
              </div>
            </div>
          <?php endif; ?>

          <?php foreach ($products as $p): ?>
            <div class="col-6 col-md-4 d-flex">
              <?php include __DIR__ . "/_product_card.php"; ?>
            </div>
          <?php endforeach; ?>
        </div>

        <?php if ($totalPages > 1): ?>
          <?php
            $qs = $_GET;
            $buildPage = function ($n) use ($qs) { $qs['page']=$n; return 'products.php?' . http_build_query($qs); };
          ?>
          <nav class="mt-4">
            <ul class="pagination justify-content-center">
              <li class="page-item <?= $page<=1?'disabled':'' ?>">
                <a class="page-link" href="<?= $page<=1?'#':htmlspecialchars($buildPage($page-1)) ?>">Prev</a>
              </li>
              <?php for ($n=1; $n<=$totalPages; $n++): ?>
                <li class="page-item <?= $n===$page?'active':'' ?>">
                  <a class="page-link" href="<?= htmlspecialchars($buildPage($n)) ?>"><?= $n ?></a>
                </li>
              <?php endfor; ?>
              <li class="page-item <?= $page>=$totalPages?'disabled':'' ?>">
                <a class="page-link" href="<?= $page>=$totalPages?'#':htmlspecialchars($buildPage($page+1)) ?>">Next</a>
              </li>
            </ul>
          </nav>
        <?php endif; ?>
      </section>
    </div>
  </main>

  <footer id="site-footer"></footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../overclock(UI)/assets/js/layout.js"></script>
  <script src="../wishlist_reviews/assets/js/helpers.js"></script>
<script src="../wishlist_reviews/assets/js/hearts.js"></script>
</body>
</html>