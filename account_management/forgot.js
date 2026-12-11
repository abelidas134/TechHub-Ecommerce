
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

    // Form loading state
    const forms = document.querySelectorAll("form");

    forms.forEach(function (form) {

        form.addEventListener("submit", function (event) {

            if (!form.checkValidity()) {
                return;
            }

            const button = form.querySelector('button[type="submit"]');

            if (!button) return;

            button.disabled = true;

            const loadingText = form.dataset.loadingText || "Processing...";

            button.innerHTML =
                '<span class="auth-spinner"></span> ' + loadingText;

        });

    });

});
