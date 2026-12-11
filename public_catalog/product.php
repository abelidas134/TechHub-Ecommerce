<?php
session_start();
require_once __DIR__ . "/db.php";

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) { header("Location: products.php"); exit(); }

$stmt = $conn->prepare("
  SELECT p.*, c.name AS category, 4.8 AS avg_rating
  FROM products p JOIN categories c ON c.id=p.category_id
  WHERE p.id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$p = $stmt->get_result()->fetch_assoc();
if (!$p) { header("Location: products.php"); exit(); }

$related = $conn->prepare("
  SELECT p.*, c.name AS category, 4.7 AS avg_rating
  FROM products p JOIN categories c ON c.id=p.category_id
  WHERE p.category_id=? AND p.id<>?
  ORDER BY p.id DESC LIMIT 4");
$related->bind_param("ii", $p['category_id'], $id);
$related->execute();
$relatedRows = $related->get_result()->fetch_all(MYSQLI_ASSOC);

$pageTitle = $p['name'] . " — Overclock";
$discount  = (!empty($p['old_price']) && $p['old_price'] > $p['price'])
           ? round(100 - ($p['price'] / $p['old_price'] * 100)) : 0;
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
<body data-page="product">
    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="../../public_catalog/index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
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

  <main class="container py-4">
    <nav class="crumbs mb-3">
      <a href="../../public_catalog/index.php">Home</a>
      <i class="bi bi-chevron-right"></i>
      <a href="products.php?category=<?= urlencode($p['category']) ?>"><?= htmlspecialchars($p['category']) ?></a>
      <i class="bi bi-chevron-right"></i>
      <span><?= htmlspecialchars($p['name']) ?></span>
    </nav>

    <section class="row g-4">
      <div class="col-lg-6">
        <div class="ph-img ph-4x3"></div>
        <div class="d-flex gap-2 mt-2">
          <div class="ph-img" style="width:88px;height:66px;border:2px solid var(--oc-blue)"></div>
          <div class="ph-img" style="width:88px;height:66px"></div>
          <div class="ph-img" style="width:88px;height:66px"></div>
          <div class="ph-img" style="width:88px;height:66px"></div>
        </div>
      </div>

      <div class="col-lg-6">
        <?php
          $__img = $p['image'] ?? '';
          if ($__img !== '' && !preg_match('#^https?://#i', $__img)) {
              $__img = '../' . ltrim($__img, '/');
          }
          ?>
          <div class="col-lg-6">
            <?php if ($__img !== ''): ?>
              <img src="<?= htmlspecialchars($__img) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                  style="width:100%;aspect-ratio:4/3;object-fit:cover;border-radius:12px;display:block">
            <?php else: ?>
              <div class="ph-img ph-4x3"></div>
            <?php endif; ?>
            <div class="d-flex gap-2 mt-2">
              <?php if ($__img !== ''): ?>
                <img src="<?= htmlspecialchars($__img) ?>" alt="<?= htmlspecialchars($p['name']) ?>"
                    style="width:88px;height:66px;object-fit:cover;border-radius:6px;border:2px solid var(--oc-blue)">
              <?php else: ?>
                <div class="ph-img" style="width:88px;height:66px;border:2px solid var(--oc-blue)"></div>
              <?php endif; ?>
              <div class="ph-img" style="width:88px;height:66px"></div>
              <div class="ph-img" style="width:88px;height:66px"></div>
              <div class="ph-img" style="width:88px;height:66px"></div>
            </div>
          </div>
        <span class="product-cat"><?= htmlspecialchars($p['category']) ?></span>
        <h1 class="h3 fw-bold mt-1"><?= htmlspecialchars($p['name']) ?></h1>
        <div class="stars">★★★★★ <span>4.8 · 128 reviews · <?= (int)$p['sold'] ?> sold</span></div>

        <div class="product-price fs-4 mt-2">
          ₱<?= number_format($p['price']) ?>
          <?php if (!empty($p['old_price'])): ?><s>₱<?= number_format($p['old_price']) ?></s><?php endif; ?>
          <?php if ($discount): ?><span class="tag tag-sale">Save <?= $discount ?>%</span><?php endif; ?>
        </div>

        <?php if ((int)$p['stock'] <= 0): ?>
          <div class="stock stock-out mt-1">Out of stock</div>
        <?php elseif ((int)$p['stock'] <= 5): ?>
          <div class="stock stock-low mt-1">Low stock — only <?= (int)$p['stock'] ?> left</div>
        <?php else: ?>
          <div class="stock stock-in mt-1">In stock</div>
        <?php endif; ?>

        <p class="mt-3" style="color:#475569;font-size:.92rem">
          <?= nl2br(htmlspecialchars($p['description'])) ?>
        </p>

        <?php if ((int)$p['stock'] > 0): ?>
          <form action="../shopping/cart_handler.php" method="POST" class="mt-3">
            <input type="hidden" name="action" value="add">
            <input type="hidden" name="product_id" value="<?= (int)$p['id'] ?>">

            <div class="d-flex align-items-center gap-3 mb-3">
              <span class="form-label mb-0">Quantity</span>
              <div class="qty-stepper">
                <button type="button" onclick="stepQty(-1)">−</button>
                <input type="number" name="qty" id="qty" value="1" min="1"
                       max="<?= (int)$p['stock'] ?>">
                <button type="button" onclick="stepQty(1)">+</button>
              </div>
            </div>

            <div class="d-flex gap-2 flex-wrap">
              <button type="submit" class="btn btn-primary btn-lg">
                <i class="bi bi-cart2 me-1"></i>Add to Cart
              </button>
            </div>
          </form>

         <a href="../wishlist_reviews/wishlist.php" class="btn btn-outline-secondary btn-lg mt-2">
    <i class="bi bi-heart me-1"></i>Wishlist
</a>
   
        <?php endif; ?>

        <div class="mt-4" style="font-size:.84rem;color:#475569">
          <div class="mb-2"><i class="bi bi-truck text-primary me-2"></i>Free shipping on orders ₱5,000+ · Delivery in 3–5 days</div>
          <div class="mb-2"><i class="bi bi-shield-check text-primary me-2"></i>2-year limited warranty</div>
          <div><i class="bi bi-arrow-repeat text-primary me-2"></i>7-day hassle-free returns</div>
        </div>
      </div>
    </section>

    <section class="card-oc mt-5">
      <ul class="nav nav-tabs mb-3" role="tablist">
        <li class="nav-item"><button class="nav-link active" data-bs-toggle="tab" data-bs-target="#tab-desc" type="button">Description</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-specs" type="button">Specifications</button></li>
        <li class="nav-item"><button class="nav-link" data-bs-toggle="tab" data-bs-target="#tab-reviews" type="button">Reviews</button></li>
      </ul>
      <div class="tab-content">
        <div class="tab-pane fade show active" id="tab-desc">
          <p style="color:#475569"><?= nl2br(htmlspecialchars($p['description'])) ?></p>
        </div>
        <div class="tab-pane fade" id="tab-specs">
          <table class="table">
            <tbody>
              <?php if (!empty($p['specs'])): ?>
                <?php foreach (explode('|', $p['specs']) as $line): ?>
                  <?php $kv = array_map('trim', explode(':', $line, 2)); ?>
                  <tr>
                    <th style="width:35%"><?= htmlspecialchars($kv[0] ?? '') ?></th>
                    <td><?= htmlspecialchars($kv[1] ?? '') ?></td>
                  </tr>
                <?php endforeach; ?>
              <?php endif; ?>
              <tr><th>Product ID</th><td>P<?= str_pad($p['id'], 3, '0', STR_PAD_LEFT) ?></td></tr>
            </tbody>
          </table>
        </div>
        <div class="tab-pane fade" id="tab-reviews">
          <p class="text-muted">Reviews are managed by Frances (admin moderation). Approved reviews appear here.</p>
        </div>
      </div>
    </section>

    <?php if (!empty($relatedRows)): ?>
      <section class="section pb-0">
        <h2 class="section-title mb-4">You May Also Like</h2>
        <div class="row g-3">
          <?php foreach ($relatedRows as $p): ?>
            <div class="col-6 col-md-4 col-lg-3 d-flex">
              <?php include __DIR__ . "/_product_card.php"; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </section>
    <?php endif; ?>
  </main>

  <footer id="site-footer"></footer>

  <script>
    function stepQty(d) {
      const i = document.getElementById('qty');
      if (!i) return;
      i.value = Math.max(1, Math.min(parseInt(i.max,10) || 1, (parseInt(i.value,10) || 1) + d));
    }
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
  <script src="../wishlist_reviews/assets/js/helpers.js"></script>
<script src="../wishlist_reviews/assets/js/hearts.js"></script>
<script src="../wishlist_reviews/assets/js/product-reviews.js"></script>
  <script src="../overclock(UI)/assets/js/layout.js"></script>
</body>
</html>