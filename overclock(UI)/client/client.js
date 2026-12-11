
document.addEventListener("DOMContentLoaded", function () {

    const authPage = document.querySelector(".oc-auth");

    if (!authPage) return;

    authPage.classList.add("auth-ready");

    // Password show/hide
    const passwordFields = document.querySelectorAll('input[type="password"]');

    passwordFields.forEach(function (input) {

        const wrapper = document.createElement("div");
        wrapper.className = "auth-password-wrap";

        input.parentNode.insertBefore(wrapper, input);
        wrapper.appendChild(input);

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "auth-password-toggle";
        toggle.textContent = "Show";

        wrapper.appendChild(toggle);

        toggle.addEventListener("click", function () {

            if (input.type === "password") {
                input.type = "text";
                toggle.textContent = "Hide";
            } else {
                input.type = "password";
                toggle.textContent = "Show";
            }

        });

    });

    // Input focus effects
    const inputs = document.querySelectorAll("input");

    inputs.forEach(function (input) {

        input.addEventListener("focus", function () {
            input.classList.add("is-focused");
        });

        input.addEventListener("blur", function () {
            input.classList.remove("is-focused");
        });

    });

    // Login form loading state
    const forms = document.querySelectorAll("form");

    forms.forEach(function (form) {

        form.addEventListener("submit", function () {

            const button = form.querySelector('button[type="submit"]');

            if (!button) return;

            button.disabled = true;
            button.innerHTML =
                '<span class="auth-spinner"></span> Signing In...';

        });

    });

  // ==========================================
  // CLIENT DASHBOARD ANIMATIONS
  // ==========================================

  if (!isAdmin && body.dataset.page === "dashboard") {

    const reduceMotion = window.matchMedia(
      "(prefers-reduced-motion: reduce)"
    ).matches;

    // Scroll progress indicator
    const progress = document.createElement("div");
    progress.className = "client-scroll-progress";
    document.body.appendChild(progress);

    let ticking = false;

    function updateClientScroll() {
      const scrollHeight =
        document.documentElement.scrollHeight - window.innerHeight;

      const percentage = scrollHeight > 0
        ? window.scrollY / scrollHeight
        : 0;

      progress.style.transform = `scaleX(${percentage})`;
      ticking = false;
    }

    window.addEventListener("scroll", function () {
      if (!ticking) {
        window.requestAnimationFrame(updateClientScroll);
        ticking = true;
      }
    }, { passive: true });

    updateClientScroll();

    // Reveal dashboard content on scroll
    const elements = document.querySelectorAll(
      ".card-oc, .stat-card, .profile-card, .cart-card, .product-card"
    );

    if (!reduceMotion && "IntersectionObserver" in window) {

      const observer = new IntersectionObserver(function (entries) {
        entries.forEach(function (entry) {
          if (entry.isIntersecting) {
            entry.target.classList.add("client-visible");
            observer.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.12,
        rootMargin: "0px 0px -25px 0px"
      });

      elements.forEach(function (element) {
        element.classList.add("client-reveal");
        observer.observe(element);
      });

    }
  }

});
