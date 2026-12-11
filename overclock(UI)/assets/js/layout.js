
(function () {
  "use strict";

  const body = document.body;

  if (!body) return;

  const isAdmin = body.classList.contains("admin-body");

  // ==========================================
  // HELPERS
  // ==========================================

  function escapeHTML(value) {
    return String(value).replace(/[&<>"']/g, function (char) {
      return {
        "&": "&amp;",
        "<": "&lt;",
        ">": "&gt;",
        '"': "&quot;",
        "'": "&#039;"
      }[char];
    });
  }

  function getCartCount() {
    const count = parseInt(body.dataset.cartCount || "0", 10);
    return Number.isFinite(count) && count >= 0 ? count : 0;
  }

  function getInitials(name) {
    return String(name)
      .trim()
      .split(/\s+/)
      .filter(Boolean)
      .map(part => part.charAt(0))
      .join("")
      .slice(0, 2)
      .toUpperCase() || "AD";
  }



  const logo = `
    <img src="../assets/brand_kit/overclock.solidtypeface-w.png"
      width="129" height="30" alt="Overclock">
  `;

 
  function storeHeader(page) {
    const authenticated = body.dataset.authenticated === "1";

      const accountLinks = authenticated
        ? `
          <li>
            <a class="dropdown-item" href="profile.php">
              <i class="bi bi-person-circle me-2"></i>My Profile
            </a>
          </li>
          <li>
            <a class="dropdown-item" href="change-password.php">
              <i class="bi bi-shield-lock me-2"></i>Change Password
            </a>
          </li>
          <li><hr class="dropdown-divider"></li>
          <li>
            <a class="dropdown-item" href="logout.php">
              <i class="bi bi-box-arrow-right me-2"></i>Sign Out
            </a>
          </li>`
        : `
          <li>
            <a class="dropdown-item text-primary fw-semibold" href="login.php">
              <i class="bi bi-box-arrow-in-right me-2"></i>Sign In
            </a>
          </li>`;

    const nav = [
      ["products.php", "Shop All", "shop"],
      ["products.php?category=Keyboards", "Keyboards", "keyboards"],
      ["products.php?category=Mouse", "Mouse", "mice"],
      ["products.php?category=Headsets", "Headsets", "headsets"],
      ["products.php?category=Monitors", "Monitors", "monitors"],
      ["products.php?category=Components", "Components", "components"],
      ["products.php?deal=1", "Deals", "deals"]
    ];

    const activeKey = page === "product" ? "shop" : page;

    return `
      <div class="announcement-bar">
        <span>
          <i class="bi bi-lightning-charge-fill me-1"></i>
          Free standard shipping on qualifying orders
        </span>
        <span class="announcement-divider">·</span>
        <span>Shop Overclock performance gear</span>
      </div>

      <nav class="navbar navbar-expand-lg site-navbar">
        <div class="container">

          <a class="navbar-brand" href="index.php" aria-label="Overclock Home">
            ${logo}
          </a>

          <button
            class="navbar-toggler border-0 text-white"
            type="button"
            data-bs-toggle="collapse"
            data-bs-target="#mainNav"
            aria-controls="mainNav"
            aria-expanded="false"
            aria-label="Toggle navigation">
            <i class="bi bi-list fs-3"></i>
          </button>

          <div class="collapse navbar-collapse mt-2 mt-lg-0" id="mainNav">

            <ul class="navbar-nav me-auto ms-lg-3 mb-2 mb-lg-0">
              ${nav.map(([href, label, key]) => `
                <li class="nav-item">
                  <a
                    class="nav-link ${key === activeKey ? "active" : ""}"
                    href="${href}"
                    ${key === activeKey ? 'aria-current="page"' : ""}>
                    ${label}
                  </a>
                </li>
              `).join("")}
            </ul>

            <form
              class="header-search header-search-mobile d-lg-none mb-3"
              action="products.php"
              method="get"
              role="search">

              <i class="bi bi-search"></i>

              <input
                class="form-control"
                type="search"
                name="q"
                placeholder="Search products..."
                aria-label="Search products">
            </form>

            <form
              class="header-search d-none d-lg-flex me-2"
              action="products.php"
              method="get"
              role="search">

              <i class="bi bi-search"></i>

              <input
                class="form-control"
                type="search"
                name="q"
                placeholder="Search products..."
                aria-label="Search products">
            </form>

            <div class="d-flex align-items-center gap-1 header-actions">

              <div class="dropdown">
  <button class="icon-link" type="button" data-bs-toggle="dropdown" aria-label="Account">
    <i class="bi bi-person fs-6"></i>
  </button>

  <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:190px">
    <li>
      <h6 class="dropdown-header">My Account</h6>
    </li>
    ${accountLinks}
  </ul>
</div>

              <a class="icon-link" href="wishlist.php" aria-label="Wishlist">
                <i class="bi bi-heart fs-6"></i>
              </a>

              <a class="icon-link cart-link" href="cart.php" aria-label="Cart">
                <i class="bi bi-cart3 fs-6"></i>
                <span class="cart-badge">${getCartCount()}</span>
              </a>

            </div>
          </div>
        </div>
      </nav>
    `;
  }

  // ==========================================
  // CUSTOMER FOOTER
  // ==========================================

  function storeFooter() {
    return `
      <div class="container">

        <div class="footer-features">

          <div class="feature">
            <i class="bi bi-truck"></i>
            <div>
              <strong>Free Shipping</strong>
              <span>On orders ₱5,000+</span>
            </div>
          </div>

          <div class="feature">
            <i class="bi bi-shield-check"></i>
            <div>
              <strong>2-Year Warranty</strong>
              <span>On all Overclock gear</span>
            </div>
          </div>

          <div class="feature">
            <i class="bi bi-arrow-repeat"></i>
            <div>
              <strong>7-Day Returns</strong>
              <span>Hassle-free process</span>
            </div>
          </div>

          <div class="feature">
            <i class="bi bi-headset"></i>
            <div>
              <strong>Gamer Support</strong>
              <span>Mon–Sat, 9AM–6PM</span>
            </div>
          </div>

        </div>

        <div class="footer-grid">

          <div class="footer-brand">
            <a class="navbar-brand" href="index.php" style="display:inline-flex">
              ${logo}
            </a>

            <p>
              Gear for gamers, streamers and creators.
              Performance gear built for your next level.
            </p>
          </div>

          <div>
            <h4>Shop</h4>
            <a href="products.php?category=Keyboards">Keyboards</a>
            <a href="products.php?category=Mouse">Mouse</a>
            <a href="products.php?category=Headsets">Headsets</a>
            <a href="products.php?category=Monitors">Monitors</a>
            <a href="products.php?category=Components">Components</a>
          </div>

          <div>
            <h4>Account</h4>
            <a href="profile.php">My Profile</a>
            <a href="orders.php">Track Orders</a>
            <a href="wishlist.php">Wishlist</a>
            <a href="cart.php">Cart</a>
          </div>

          <div>
            <h4>Support</h4>
            <a href="#">Help Center</a>
            <a href="#">Shipping Info</a>
            <a href="#">Warranty</a>
            <a href="#">Contact Us</a>
          </div>

          <div>
            <h4>Stay in the loop</h4>

            <p class="footer-newsletter-text">
              Get deals and new drops in your inbox.
            </p>

            <form onsubmit="return false">
              <input
                class="form-control mb-2"
                type="email"
                placeholder="Your email"
                aria-label="Email">

              <button class="btn btn-primary btn-sm" type="submit">
                Join
              </button>
            </form>
          </div>

        </div>

        <div class="footer-bottom">
          <span>© 2026 Overclock. All rights reserved.</span>
          <span>We accept: Cash on Delivery · GCash · Credit / Debit Card</span>
        </div>

      </div>
    `;
  }

  // ==========================================
  // ADMIN MENU
  // ==========================================

  const adminMenu = [
    ["dashboard", "Dashboard", "bi-grid", "dashboard.php", ""],
    ["accounts", "Account Management", "bi-people", "users.php", ""],
    ["catalog", "Product Catalog", "bi-tag", "catalog.php", ""],
    ["carts", "Shopping Cart Overview", "bi-cart3", "carts.php", ""],
    ["payments", "Checkout and Payments", "bi-credit-card", "payments.php", ""],
    ["orders", "Order Management", "bi-clipboard-check", "orders.php", ""],
    ["reviews", "Reviews and Wishlist", "bi-star", "reviews.php", "3"],
    ["inventory", "Inventory Management", "bi-box-seam", "inventory.php", ""],
    ["users", "User Management", "bi-person-gear", "users.php", ""],
    ["settings", "Settings", "bi-gear", "settings.php", ""]
  ];

  // ==========================================
  // ADMIN SIDEBAR
  // ==========================================

  function adminSidebar(active) {
    return `
      <div class="sidebar-brand">

        <a
          href="dashboard.php"
          class="text-decoration-none d-flex align-items-center gap-2">
          ${logo}
        </a>

        <span class="badge-admin">Admin</span>
      </div>

      <span class="sidebar-label">Management</span>

      <nav>
        ${adminMenu.map(([key, label, icon, href, count]) => `
          <a
            class="sidebar-link ${key === active ? "active" : ""}"
            href="${href}"
            ${key === active ? 'aria-current="page"' : ""}>

            <i class="bi ${icon}"></i>
            <span>${label}</span>

            ${count ? `<span class="count">${count}</span>` : ""}
          </a>
        `).join("")}
      </nav>

      <div class="sidebar-footer">

        <a class="sidebar-link" href="catalog.php">
          <i class="bi bi-house"></i>
          <span>View Store</span>
        </a>

        <a class="sidebar-link" href="../client/logout.php">
          <i class="bi bi-box-arrow-right"></i>
          <span>Logout</span>
        </a>

      </div>
    `;
  }

  // ==========================================
  // ADMIN TOPBAR
  // ==========================================

  function adminTopbar() {
  const adminName = body.dataset.adminName || "Administrator";
  const adminUsername = body.dataset.adminUsername || "";
  const adminEmail = body.dataset.adminEmail || "";

  const escapeHTML = (value) => String(value).replace(/[&<>"']/g, char => ({
    "&": "&amp;",
    "<": "&lt;",
    ">": "&gt;",
    '"': "&quot;",
    "'": "&#039;"
  })[char]);

  const safeName = escapeHTML(adminName);
  const safeUsername = escapeHTML(adminUsername);
  const safeEmail = escapeHTML(adminEmail);

  const adminInitials = adminName
    .split(/\s+/)
    .map(part => part[0])
    .join("")
    .slice(0, 2)
    .toUpperCase();

  return `
    <button class="btn btn-sm btn-outline-secondary d-lg-none"
      type="button" data-sidebar-toggle aria-label="Menu">
      <i class="bi bi-list"></i>
    </button>

    <form class="admin-search d-none d-md-block" action="catalog.php" method="get">
      <i class="bi bi-search"></i>
      <input class="form-control" type="search" name="q"
        placeholder="Search products..." aria-label="Search">
    </form>

    <div class="ms-auto d-flex align-items-center gap-2">

      <a class="btn btn-outline-secondary btn-sm d-none d-sm-inline-flex"
        href="catalog.php">
        <i class="bi bi-house me-1"></i>View Store
      </a>

      <button class="btn btn-light d-inline-flex align-items-center justify-content-center p-0 position-relative rounded-circle"
        type="button" style="width:38px;height:38px" aria-label="Notifications">
        <i class="bi bi-bell"></i>
        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
          style="font-size:.58rem">3</span>
      </button>

      <div class="dropdown">

        <button class="btn btn-light d-flex align-items-center gap-2 rounded-pill"
          type="button" data-bs-toggle="dropdown" aria-expanded="false">

          <span class="avatar" style="width:30px;height:30px;font-size:.7rem">
            ${adminInitials}
          </span>

          <span class="d-none d-md-inline text-start" style="line-height:1.1">
            <strong class="d-block" style="font-size:.8rem">${safeName}</strong>
            <span class="text-muted" style="font-size:.68rem">Super Admin</span>
          </span>

          <i class="bi bi-chevron-down small"></i>
        </button>

        <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width:220px">

          <li class="px-3 py-2">
            <div class="fw-bold">${safeName}</div>
            <small class="text-muted">Administrator Account</small>
          </li>

          <li><hr class="dropdown-divider"></li>

          <li>
            <a class="dropdown-item" href="profile.php">
              <i class="bi bi-person-circle me-2"></i>Admin Profile
            </a>
          </li>

          <li>
            <a class="dropdown-item" href="settings.php">
              <i class="bi bi-gear me-2"></i>Settings
            </a>
          </li>

          <li><hr class="dropdown-divider"></li>

          <li>
            <a class="dropdown-item text-danger" href="../client/logout.php">
              <i class="bi bi-box-arrow-right me-2"></i>Logout
            </a>
          </li>

        </ul>
      </div>
    </div>`;
}

  // ==========================================
  // RENDER LAYOUT
  // ==========================================

  const header = document.getElementById("site-header");

  if (header) {
    header.innerHTML = storeHeader(body.dataset.page || "home");
  }

  const footer = document.getElementById("site-footer");

  if (footer) {
    footer.className = "site-footer";
    footer.innerHTML = storeFooter();
  }

  const sidebar = document.getElementById("admin-sidebar");

  if (sidebar) {
    sidebar.className = "admin-sidebar";
    sidebar.innerHTML = adminSidebar(
      body.dataset.adminPage || "dashboard"
    );
  }

  const topbar = document.getElementById("admin-topbar");

  if (topbar) {
    topbar.className = "admin-topbar";
    topbar.innerHTML = adminTopbar();
  }

  // ==========================================
  // CUSTOMER PROFILE TAB NAVIGATION
  // ==========================================

  if (body.dataset.page === "account") {
    function activateProfileTabFromHash() {
      const targetId = window.location.hash.slice(1);
      const targetPane = document.getElementById(targetId);

      const triggers = Array.from(
        document.querySelectorAll(
          "#profileNav [data-bs-toggle='tab']"
        )
      );

      const trigger = triggers.find(function (link) {
        return link.getAttribute("href") === "#" + targetId;
      });

      if (targetPane && trigger && window.bootstrap) {
        bootstrap.Tab.getOrCreateInstance(trigger).show();
      }
    }

    activateProfileTabFromHash();

    window.addEventListener(
      "hashchange",
      activateProfileTabFromHash
    );
  }

  // ==========================================
  // ADMIN MOBILE SIDEBAR
  // ==========================================

  const adminSidebarElement = document.querySelector(".admin-sidebar");
  const sidebarToggle = document.querySelector("[data-sidebar-toggle]");

  let sidebarOverlay = null;

  function createSidebarOverlay() {
    if (sidebarOverlay) return;

    sidebarOverlay = document.createElement("div");
    sidebarOverlay.className = "admin-sidebar-overlay";
    sidebarOverlay.setAttribute("aria-hidden", "true");

    document.body.appendChild(sidebarOverlay);

    sidebarOverlay.addEventListener("click", closeSidebar);
  }

  function openSidebar() {
    if (!adminSidebarElement) return;

    createSidebarOverlay();

    adminSidebarElement.classList.add("show");
    sidebarOverlay.classList.add("active");
    body.classList.add("sidebar-open");

    if (sidebarToggle) {
      sidebarToggle.setAttribute("aria-expanded", "true");
    }
  }

  function closeSidebar() {
    if (!adminSidebarElement) return;

    adminSidebarElement.classList.remove("show");

    if (sidebarOverlay) {
      sidebarOverlay.classList.remove("active");
    }

    body.classList.remove("sidebar-open");

    if (sidebarToggle) {
      sidebarToggle.setAttribute("aria-expanded", "false");
    }
  }

  if (sidebarToggle) {
    sidebarToggle.addEventListener("click", function () {
      const isOpen = adminSidebarElement &&
        adminSidebarElement.classList.contains("show");

      if (isOpen) {
        closeSidebar();
      } else {
        openSidebar();
      }
    });
  }

  if (adminSidebarElement) {
    adminSidebarElement.addEventListener("click", function (event) {
      if (event.target.closest("a")) {
        closeSidebar();
      }
    });
  }

  document.addEventListener("keydown", function (event) {
    if (event.key === "Escape") {
      closeSidebar();
    }
  });

  window.addEventListener("resize", function () {
    if (window.innerWidth >= 992) {
      closeSidebar();
    }
  });

  // ==========================================
  // NAVBAR SCROLL EFFECT
  // ==========================================

  const siteNavbar = document.querySelector(".site-navbar");

  if (siteNavbar) {
    let ticking = false;

    function updateNavbar() {
      siteNavbar.classList.toggle(
        "is-scrolled",
        window.scrollY > 15
      );

      ticking = false;
    }

    window.addEventListener("scroll", function () {
      if (!ticking) {
        window.requestAnimationFrame(updateNavbar);
        ticking = true;
      }
    }, { passive: true });

    updateNavbar();
  }


  // ==========================================
  // ADMIN SCROLL AND ANIMATION EFFECTS
  // ==========================================

  if (isAdmin) {
    const adminTopbar = document.querySelector(".admin-topbar");

    // Scroll progress indicator
    const progress = document.createElement("div");
    progress.className = "oc-scroll-progress";
    document.body.appendChild(progress);

    let scrollTicking = false;

    function updateAdminScroll() {
      const scrollTop = window.scrollY;
      const scrollHeight =
        document.documentElement.scrollHeight - window.innerHeight;

      const percentage = scrollHeight > 0
        ? scrollTop / scrollHeight
        : 0;

      progress.style.transform = `scaleX(${percentage})`;

      if (adminTopbar) {
        adminTopbar.classList.toggle("is-scrolled", scrollTop > 10);
      }

      scrollTicking = false;
    }

    window.addEventListener("scroll", function () {
      if (!scrollTicking) {
        window.requestAnimationFrame(updateAdminScroll);
        scrollTicking = true;
      }
    }, { passive: true });

    updateAdminScroll();

    // Reveal dashboard cards when they enter the screen
    const reduceMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)"
    ).matches;

    const revealElements = document.querySelectorAll(
      ".admin-content .stat-card, " +
      ".admin-content .chart-card, " +
      ".admin-content .panel, " +
      ".admin-content .admin-card, " +
      ".admin-content .card-oc"
    );

    if ("IntersectionObserver" in window && !reduceMotion) {
      const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("oc-visible");
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.12,
        rootMargin: "0px 0px -30px 0px"
      });

      revealElements.forEach(function (element) {
        element.classList.add("oc-reveal");
        observer.observe(element);
      });
    }
  }


})();
