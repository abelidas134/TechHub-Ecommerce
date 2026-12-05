/* =========================================================
   layout.js — shared UI markup only.
   No data, no auth, no cart logic. Just injects the header,
   footer, admin sidebar and admin top bar so the pages stay
   short. Purely presentational.
   ========================================================= */
(function () {
  const body = document.body;
  const isAdmin = body.classList.contains("admin-body");
  const root = isAdmin ? "../" : "";

  const logo = `<svg width="30" height="30" viewBox="0 0 34 34" aria-hidden="true">
      <path d="M17 2 30 9.5v15L17 32 4 24.5v-15z" fill="#0066FF"/>
      <path d="M10.5 11h4l2.5 7 2.5-7h4L18.8 23h-3.6z" fill="#fff"/>
    </svg><span class="logo-text">OVERCLOCK</span>`;

  /* ---------------- Store header ---------------- */
  function storeHeader(page) {
    const nav = [
      ["products.html", "Shop All", "shop"],
      ["products.html", "Keyboards", "keyboards"],
      ["products.html", "Mice", "mice"],
      ["products.html", "Headsets", "headsets"],
      ["products.html", "Monitors", "monitors"],
      ["products.html", "Components", "components"],
      ["products.html", "Deals", "deals"],
    ];
    const activeKey = page === "product" ? "shop" : page;
    return `
    <div class="announcement-bar">Free standard shipping on orders ₱5,000+ · UI prototype — no real payments</div>
    <nav class="navbar navbar-expand-lg site-navbar">
      <div class="container">
        <a class="navbar-brand" href="index.html">${logo}</a>
        <button class="navbar-toggler border-0 text-white" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Menu">
          <i class="bi bi-list fs-3"></i>
        </button>
        <div class="collapse navbar-collapse mt-2 mt-lg-0" id="mainNav">
          <ul class="navbar-nav me-auto ms-lg-3 mb-2 mb-lg-0">
            ${nav.map(([href, label, key]) =>
              `<li class="nav-item"><a class="nav-link ${key === activeKey ? "active" : ""}" href="${href}">${label}</a></li>`
            ).join("")}
          </ul>
          <form class="header-search d-none d-lg-block me-2" action="products.html" role="search">
            <i class="bi bi-search"></i>
            <input class="form-control" type="search" placeholder="Search products..." aria-label="Search">
          </form>
          <div class="d-flex align-items-center gap-1">
            <div class="dropdown">
              <button class="icon-link" type="button" data-bs-toggle="dropdown" aria-label="Account"><i class="bi bi-person fs-6"></i></button>
              <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:220px">
                <li><h6 class="dropdown-header">Welcome!</h6></li>
                <li><a class="dropdown-item" href="profile.html"><i class="bi bi-person me-2"></i>My Profile</a></li>
                <li><a class="dropdown-item" href="orders.html"><i class="bi bi-box-seam me-2"></i>My Orders</a></li>
                <li><a class="dropdown-item" href="wishlist.html"><i class="bi bi-heart me-2"></i>Wishlist</a></li>
                <li><a class="dropdown-item" href="profile.html#settings"><i class="bi bi-gear me-2"></i>Account Settings</a></li>
                <li><hr class="dropdown-divider"></li>
                <li><a class="dropdown-item text-primary fw-semibold" href="login.html"><i class="bi bi-box-arrow-in-right me-2"></i>Log In</a></li>
              </ul>
            </div>
            <a class="icon-link" href="wishlist.html" aria-label="Wishlist"><i class="bi bi-heart fs-6"></i></a>
            <a class="icon-link" href="cart.html" aria-label="Cart">
              <i class="bi bi-cart3 fs-6"></i><span class="cart-badge">2</span>
            </a>
          </div>
        </div>
      </div>
    </nav>`;
  }

  /* ---------------- Store footer ---------------- */
  function storeFooter() {
    return `
    <div class="container">
      <div class="footer-features">
        <div class="feature"><i class="bi bi-truck"></i><div><strong>Free Shipping</strong><span>On orders ₱5,000+</span></div></div>
        <div class="feature"><i class="bi bi-shield-check"></i><div><strong>2-Year Warranty</strong><span>On all Overclock gear</span></div></div>
        <div class="feature"><i class="bi bi-arrow-repeat"></i><div><strong>7-Day Returns</strong><span>Hassle-free process</span></div></div>
        <div class="feature"><i class="bi bi-headset"></i><div><strong>Gamer Support</strong><span>Mon–Sat, 9AM–6PM</span></div></div>
      </div>
      <div class="footer-grid">
        <div class="footer-brand"><a class="navbar-brand" href="index.html" style="display:inline-flex">${logo}</a>
          <p>Gear for gamers, streamers and creators. Bootstrap UI prototype for demonstration.</p>
        </div>
        <div><h4>Shop</h4>
          <a href="products.html">Keyboards</a><a href="products.html">Mice</a>
          <a href="products.html">Headsets</a><a href="products.html">Monitors</a><a href="products.html">Memory</a>
        </div>
        <div><h4>Account</h4>
          <a href="profile.html">My Profile</a><a href="orders.html">Track Orders</a>
          <a href="wishlist.html">Wishlist</a><a href="cart.html">Cart</a>
        </div>
        <div><h4>Support</h4>
          <a href="#">Help Center</a><a href="#">Shipping Info</a><a href="#">Warranty</a><a href="#">Contact Us</a>
        </div>
        <div>
          <h4>Stay in the loop</h4>
          <p style="font-size:.8rem;color:#7E93B3">Get deals and new drops in your inbox.</p>
          <form onsubmit="return false">
            <input class="form-control mb-2" type="email" placeholder="Your email" aria-label="Email">
            <button class="btn btn-primary btn-sm" type="submit">Join</button>
          </form>
        </div>
      </div>
      <div class="footer-bottom">
        <span>© 2026 Overclock. Bootstrap UI prototype — not a real store.</span>
        <span>We accept: Cash on Delivery · GCash · Credit / Debit Card</span>
      </div>
    </div>`;
  }

  /* ---------------- Admin sidebar ---------------- */
  const adminMenu = [
    ["dashboard", "Dashboard", "bi-grid", "dashboard.html", ""],
    ["accounts", "Account Management", "bi-people", "accounts.html", ""],
    ["catalog", "Product Catalog", "bi-tag", "catalog.html", ""],
    ["carts", "Shopping Cart Overview", "bi-cart3", "carts.html", ""],
    ["payments", "Checkout and Payments", "bi-credit-card", "payments.html", ""],
    ["orders", "Order Management", "bi-clipboard-check", "orders.html", "2"],
    ["reviews", "Reviews and Wishlist", "bi-star", "reviews.html", "3"],
    ["inventory", "Inventory Management", "bi-box-seam", "inventory.html", "4"],
    ["users", "User Management", "bi-person-gear", "users.html", ""],
    ["settings", "Settings", "bi-gear", "settings.html", ""],
  ];

  function adminSidebar(active) {
    return `
    <div class="sidebar-brand">
      <a href="dashboard.html" class="text-decoration-none d-flex align-items-center gap-2">${logo}</a>
      <span class="badge-admin">Admin</span>
    </div>
    <span class="sidebar-label">Management</span>
    <nav>
      ${adminMenu.map(([key, label, icon, href, count]) => `
        <a class="sidebar-link ${key === active ? "active" : ""}" href="${href}">
          <i class="bi ${icon}"></i><span>${label}</span>${count ? `<span class="count">${count}</span>` : ""}
        </a>`).join("")}
    </nav>
    <div class="sidebar-footer">
      <a class="sidebar-link" href="../index.html"><i class="bi bi-house"></i><span>View Store</span></a>
      <a class="sidebar-link" href="login.html"><i class="bi bi-box-arrow-right"></i><span>Logout</span></a>
    </div>`;
  }

  /* ---------------- Admin top bar ---------------- */
  function adminTopbar() {
    return `
    <button class="btn btn-sm btn-outline-secondary d-lg-none" type="button" data-sidebar-toggle aria-label="Menu"><i class="bi bi-list"></i></button>
    <form class="admin-search d-none d-md-block" onsubmit="return false">
      <i class="bi bi-search"></i>
      <input class="form-control" type="search" placeholder="Search orders, products, customers..." aria-label="Search">
    </form>
    <div class="ms-auto d-flex align-items-center gap-2">
      <a class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex" href="../index.html"><i class="bi bi-house me-1"></i>View Store</a>
      <button class="btn btn-light position-relative rounded-circle" type="button" style="width:38px;height:38px" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" style="font-size:.58rem">3</span>
      </button>
      <div class="dropdown">
        <button class="btn btn-light d-flex align-items-center gap-2 rounded-pill" type="button" data-bs-toggle="dropdown">
          <span class="avatar" style="width:30px;height:30px;font-size:.7rem">AD</span>
          <span class="d-none d-md-inline text-start" style="line-height:1.1">
            <strong class="d-block" style="font-size:.8rem">Alex Rivera</strong>
            <span class="text-muted" style="font-size:.68rem">Super Admin</span>
          </span>
        </button>
        <ul class="dropdown-menu dropdown-menu-end shadow-sm">
          <li><a class="dropdown-item" href="settings.html"><i class="bi bi-person me-2"></i>Admin Profile</a></li>
          <li><a class="dropdown-item" href="settings.html"><i class="bi bi-gear me-2"></i>Settings</a></li>
          <li><hr class="dropdown-divider"></li>
          <li><a class="dropdown-item" href="login.html"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>`;
  }

  /* ---------------- Inject ---------------- */
  const header = document.getElementById("site-header");
  if (header) header.innerHTML = storeHeader(body.dataset.page || "home");

  const footer = document.getElementById("site-footer");
  if (footer) { footer.className = "site-footer"; footer.innerHTML = storeFooter(); }

  const sidebar = document.getElementById("admin-sidebar");
  if (sidebar) { sidebar.className = "admin-sidebar"; sidebar.innerHTML = adminSidebar(body.dataset.adminPage || "dashboard"); }

  const topbar = document.getElementById("admin-topbar");
  if (topbar) { topbar.className = "admin-topbar"; topbar.innerHTML = adminTopbar(); }

  document.addEventListener("click", function (e) {
    if (e.target.closest("[data-sidebar-toggle]")) {
      const s = document.querySelector(".admin-sidebar");
      if (s) s.classList.toggle("show");
    }
  });
})();