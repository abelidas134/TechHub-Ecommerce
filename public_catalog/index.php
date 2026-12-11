<?php
session_start(); 
require_once __DIR__ . "/db.php";

$pageTitle = "Overclock — Gaming Gear & PC Components";

$featured = $conn->query("
  SELECT p.*, c.name AS category, 4.8 AS avg_rating
  FROM products p JOIN categories c ON c.id=p.category_id
  WHERE p.visible=1 AND p.is_featured=1 ORDER BY p.id LIMIT 4
")->fetch_all(MYSQLI_ASSOC);

$bestSellers = $conn->query("
  SELECT p.*, c.name AS category, 4.7 AS avg_rating
  FROM products p JOIN categories c ON c.id=p.category_id
  WHERE p.visible=1 AND p.is_best_seller=1 ORDER BY p.sold DESC LIMIT 4
")->fetch_all(MYSQLI_ASSOC);

$newArrivals = $conn->query("
  SELECT p.*, c.name AS category, 4.7 AS avg_rating
  FROM products p JOIN categories c ON c.id=p.category_id
  WHERE p.visible=1 AND p.is_new_arrival=1 ORDER BY p.id DESC LIMIT 4
")->fetch_all(MYSQLI_ASSOC);

$categories = $conn->query("SELECT id,name FROM categories ORDER BY id LIMIT 8")
                  ->fetch_all(MYSQLI_ASSOC);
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
	<body data-page="home">
	    <header class="bg-dark text-white p-3 mb-4 shadow-sm">
    <div class="container d-flex justify-content-between align-items-center">
      <a href="index.php" class="text-white text-decoration-none fs-4 fw-bold">TechHub / Overclock</a>
      
      <div>
        <?php if (isset($_SESSION['user_id'])): ?>
          <span class="me-3 text-light">Hello, <?= htmlspecialchars($_SESSION['fullname']) ?>!</span>
          
          <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
            <a href="../inventory_admin/inventory/inventory_admin.php" class="btn btn-warning btn-sm me-2 fw-bold text-dark">Admin Panel</a>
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

  <main>
  
    <section class="hero">
      <div class="container">
        <div class="row align-items-center g-5">
          <div class="col-lg-6">
            <span class="eyebrow">New Season Drop</span>
            <h1 class="mt-2">Built for the <span>Win.</span></h1>
            <p class="lead mt-3">High-performance keyboards, mice, headsets and PC components designed for gamers, streamers and creators.</p>
            <div class="d-flex gap-2 flex-wrap mt-4">
              <a href="products.php" class="btn btn-primary btn-lg">Shop Now</a>
              <a href="products.php?on_sale=1" class="btn btn-outline-light btn-lg">View Deals</a>
            </div>
            <div class="hero-stats">
              <div><strong>24+</strong><span>Products</span></div>
              <div><strong>2-Year</strong><span>Warranty</span></div>
              <div><strong>4.7★</strong><span>Avg. rating</span></div>
            </div>
          </div>
          <div class="col-lg-6"><div class="ph-img ph-lg"></div></div>
        </div>
      </div>
    </section>

    <section class="section">
      <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
          <div>
            <h2 class="section-title">Shop by Category</h2>
            <p class="section-sub">Find the right gear for your setup.</p>
          </div>
          <a href="products.php" class="btn btn-outline-secondary btn-sm">View All</a>
        </div>
        <div class="row g-3">
          <?php foreach ($categories as $c): ?>
            <div class="col-6 col-md-4 col-lg-3">
              <a class="category-tile" href="products.php?category=<?= urlencode($c['name']) ?>">
                <div class="ph-img ph-4x3"></div>
                <span><?= htmlspecialchars($c['name']) ?></span>
              </a>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

   
    <section class="section pt-0">
      <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
          <div>
            <span class="eyebrow">Hand-picked</span>
            <h2 class="section-title mt-1">Featured Products</h2>
          </div>
          <a href="products.php" class="btn btn-outline-secondary btn-sm">See More</a>
        </div>
        <div class="row g-3">
          <?php foreach ($featured as $p): ?>
            <div class="col-6 col-md-4 col-lg-3 d-flex">
              <?php include __DIR__ .  "/_product_card.php"; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

   
    <section class="section pt-0">
      <div class="container">
        <div class="row g-3">
          <div class="col-lg-6">
            <div class="promo-banner style-blue">
              <div>
                <span class="eyebrow" style="color:#D9E9FF">Limited Time</span>
                <h3>Holiday Gear Sale</h3>
                <p>Up to 25% off selected keyboards, mice, headsets and monitors.</p>
                <a href="products.php?on_sale=1" class="btn btn-light btn-sm">Shop the Sale</a>
              </div>
              <div class="ph-img ph-4x3"></div>
            </div>
          </div>
          <div class="col-lg-6">
            <div class="promo-banner style-dark">
              <div>
                <span class="eyebrow">Creators</span>
                <h3>Build Your Stream Setup</h3>
                <p>Microphones, boom arms and headsets made for creators.</p>
                <a href="products.php?category=Streaming" class="btn btn-light btn-sm">Explore Streaming</a>
              </div>
              <div class="ph-img ph-4x3"></div>
            </div>
          </div>
        </div>
      </div>
    </section>

    
    <section class="section pt-0">
      <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
          <div>
            <span class="eyebrow">Top Picks</span>
            <h2 class="section-title mt-1">Best Sellers</h2>
          </div>
          <a href="products.php?sort=best" class="btn btn-outline-secondary btn-sm">See More</a>
        </div>
        <div class="row g-3">
          <?php foreach ($bestSellers as $p): ?>
            <div class="col-6 col-md-4 col-lg-3 d-flex">
              <?php include __DIR__ .  "/_product_card.php"; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    
    <section class="section pt-0">
      <div class="container">
        <div class="d-flex justify-content-between align-items-end mb-4">
          <div>
            <span class="eyebrow">Just Landed</span>
            <h2 class="section-title mt-1">New Arrivals</h2>
          </div>
          <a href="products.php?sort=newest" class="btn btn-outline-secondary btn-sm">See More</a>
        </div>
        <div class="row g-3">
          <?php foreach ($newArrivals as $p): ?>
            <div class="col-6 col-md-4 col-lg-3 d-flex">
              <?php include __DIR__ .  "/_product_card.php"; ?>
            </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>

    
    <section class="container mb-5">
      <div class="newsletter-band">
        <div>
          <h2>Get ₱300 off your first order</h2>
          <p>Join the Overclock list for exclusive drops and early access to sales.</p>
        </div>
        <form onsubmit="return false">
          <input class="form-control" type="email" placeholder="Enter your email" aria-label="Email">
          <button class="btn btn-primary" type="submit">Subscribe</button>
        </form>
      </div>
    </section>
  </main>

  <footer id="site-footer"></footer>

  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<!-- Wishlist functionality -->
<script src="../wishlist_reviews/assets/js/hearts.js"></script>

<script src="../overclock(UI)/assets/js/layout.js"></script>
</body>
</html>