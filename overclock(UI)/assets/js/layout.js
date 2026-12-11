(function () {
  "use strict";

  const body = document.body;

  if (!body) return;

  const isAdmin = body.classList.contains("admin-body");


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
    <img class="oc-logo-image"
      src="../assets/brand_kit/overclock.solidtypeface-w.png"
      alt="Overclock">
  `;


  function storeHeader(page) {
    const authenticated = body.dataset.authenticated === "1";

    const accountAction = authenticated
      ? `
        <a class="dropdown-item" href="logout.php">
          <i class="bi bi-box-arrow-right me-2"></i>
          Sign Out
        </a>`
      : `
        <a class="dropdown-item text-primary fw-semibold" href="login.php">
          <i class="bi bi-box-arrow-in-right me-2"></i>
          Sign In
        </a>`;

    const nav = [
      ["products.php", "Shop All", "shop"],
      ["products.php?category=Keyboards", "Keyboards", "keyboards"],
      ["products.php?category=Mice", "Mice", "mice"],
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

    <li>${accountAction}</li>
  </ul>
</div>

                <ul class="dropdown-menu dropdown-menu-end shadow-sm oc-dropdown">
                  <li>
                    <h6 class="dropdown-header">Welcome!</h6>
                  </li>

                  <li>
                    <a class="dropdown-item" href="profile.php">
                      <i class="bi bi-person me-2"></i>
                      My Profile
                    </a>
                  </li>

                  <li>
                    <a class="dropdown-item" href="orders.php">
                      <i class="bi bi-box-seam me-2"></i>
                      My Orders
                    </a>
                  </li>

                  <li>
                    <a class="dropdown-item" href="wishlist.php">
                      <i class="bi bi-heart me-2"></i>
                      Wishlist
                    </a>
                  </li>

                  <li>
                    <a class="dropdown-item" href="profile.php">
                      <i class="bi bi-gear me-2"></i>
                      Account Settings
                    </a>
                  </li>

                  <li><hr class="dropdown-divider"></li>
                  <li>${accountAction}</li>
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
            <a href="products.php?category=Mice">Mice</a>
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

      <div class="oc-notification-wrap position-relative">

  <button
    class="btn btn-light d-inline-flex align-items-center justify-content-center p-0 position-relative rounded-circle"
    type="button"
    id="ocNotificationToggle"
    aria-label="Notifications"
    aria-expanded="false"
    aria-controls="ocNotificationPanel"
    style="width:38px;height:38px">

    <i class="bi bi-bell"></i>

    <span
      class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger"
      id="ocNotificationCount"
      style="font-size:.58rem;display:none">
      0
    </span>
  </button>

  <div
    class="oc-notification-panel"
    id="ocNotificationPanel"
    hidden>

    <div class="oc-notification-header">
      <div>
        <strong>Notifications</strong>
        <small id="ocNotificationSubtitle">Your latest store updates</small>
      </div>

      <button
        type="button"
        id="ocNotificationRefresh"
        class="btn btn-sm btn-outline-secondary"
        aria-label="Refresh notifications">
        <i class="bi bi-arrow-clockwise"></i>
      </button>
    </div>

    <div class="oc-notification-list" id="ocNotificationList">
      <div class="oc-notification-empty">
        <i class="bi bi-bell"></i>
        <strong>Loading notifications...</strong>
        <span>Please wait.</span>
      </div>
    </div>

    <div class="oc-notification-footer">
      <a href="orders.php">View Orders</a>
      <a href="inventory.php">Manage Inventory</a>
    </div>

  </div>
</div>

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


(function () {
  if (window.ocNotificationsInitialized) return;
  window.ocNotificationsInitialized = true;

  const toggle = (panel, button) => {
    const isOpen = !panel.hidden;
    panel.hidden = isOpen;
    button.setAttribute("aria-expanded", String(!isOpen));
  };

  const escapeHTML = (value) =>
    String(value ?? "").replace(/[&<>"']/g, char => ({
      "&": "&amp;",
      "<": "&lt;",
      ">": "&gt;",
      '"': "&quot;",
      "'": "&#039;"
    })[char]);

  async function loadNotifications() {
    const panel = document.getElementById("ocNotificationPanel");
    const countBadge = document.getElementById("ocNotificationCount");
    const subtitle = document.getElementById("ocNotificationSubtitle");
    const list = document.getElementById("ocNotificationList");

    if (!panel || !countBadge || !subtitle || !list) return;

    try {
      const apiURL = new URL("notifications.php", window.location.href);

      const response = await fetch(apiURL, {
        method: "GET",
        credentials: "same-origin",
        cache: "no-store",
        headers: { "Accept": "application/json" }
      });

      if (response.status === 403) {
        window.location.replace(
          new URL("../../account_management/admin-login.php", window.location.href)
        );
        return;
      }

      if (!response.ok) {
        throw new Error("Unable to retrieve notifications.");
      }

      const data = await response.json();

      if (!data.success) {
        throw new Error(data.message || "Notification request failed.");
      }

      const total = Number(data.count) || 0;
      const summary = data.summary || {};
      const notifications = Array.isArray(data.notifications)
        ? data.notifications
        : [];

      countBadge.textContent = total > 99 ? "99+" : String(total);
      countBadge.style.display = total > 0 ? "inline-block" : "none";

      subtitle.textContent =
        `${summary.pending_orders || 0} pending orders · ` +
        `${summary.low_stock || 0} low stock · ` +
        `${summary.out_of_stock || 0} out of stock`;

      if (notifications.length === 0) {
        list.innerHTML = `
          <div class="oc-notification-empty">
            <i class="bi bi-check-circle"></i>
            <strong>You're all caught up!</strong>
            <span>No active notifications.</span>
          </div>`;
        return;
      }

      list.innerHTML = notifications.map(item => {
        let icon = "bi-bell";
        let typeClass = "general";

        if (item.type === "order") {
          icon = "bi-receipt";
          typeClass = "order";
        } else if (item.type === "low_stock") {
          icon = "bi-exclamation-triangle";
          typeClass = "low-stock";
        } else if (item.type === "out_of_stock") {
          icon = "bi-x-circle";
          typeClass = "out-stock";
        }

        const href = ["orders.php", "inventory.php"].includes(item.href)
          ? item.href
          : "dashboard.php";

        return `
          <a class="oc-notification-item ${typeClass}"
             href="${href}">
            <span class="oc-notification-icon">
              <i class="bi ${icon}"></i>
            </span>
            <span class="oc-notification-content">
              <strong>${escapeHTML(item.title)}</strong>
              <span>${escapeHTML(item.message)}</span>
            </span>
            <i class="bi bi-chevron-right oc-notification-arrow"></i>
          </a>`;
      }).join("");

    } catch (error) {
      console.error("Notification error:", error);

      list.innerHTML = `
        <div class="oc-notification-empty">
          <i class="bi bi-exclamation-circle"></i>
          <strong>Unable to load notifications</strong>
          <span>Please try refreshing.</span>
        </div>`;

      subtitle.textContent = "Connection error";
    }
  }

  // Delegated events work even when the topbar is rendered dynamically.
  document.addEventListener("click", function (event) {
    const button = event.target.closest("#ocNotificationToggle");
    const refresh = event.target.closest("#ocNotificationRefresh");
    const panel = document.getElementById("ocNotificationPanel");
    const toggleButton = document.getElementById("ocNotificationToggle");

    if (button && panel) {
      event.stopPropagation();
      toggle(panel, button);

      if (!panel.hidden) {
        loadNotifications();
      }
      return;
    }

    if (refresh) {
      event.preventDefault();
      loadNotifications();
      return;
    }

    if (
      panel &&
      toggleButton &&
      !panel.hidden &&
      !event.target.closest(".oc-notification-wrap")
    ) {
      panel.hidden = true;
      toggleButton.setAttribute("aria-expanded", "false");
    }
  });

  document.addEventListener("keydown", function (event) {
    if (event.key !== "Escape") return;

    const panel = document.getElementById("ocNotificationPanel");
    const button = document.getElementById("ocNotificationToggle");

    if (panel && button) {
      panel.hidden = true;
      button.setAttribute("aria-expanded", "false");
    }
  });

  function initialize() {
    loadNotifications();
    window.setInterval(loadNotifications, 60000);
  }

  if (document.readyState === "loading") {
    document.addEventListener("DOMContentLoaded", initialize, { once: true });
  } else {
    initialize();
  }
})();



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



  if (isAdmin) {
    const adminTopbar = document.querySelector(".admin-topbar");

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
