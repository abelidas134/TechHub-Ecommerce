
document.addEventListener("DOMContentLoaded", function () {

    // Only run on customer login and admin login pages
    if (!document.body.classList.contains("oc-auth")) {
        return;
    }

    document.body.classList.add("auth-ready");

    // ==========================================
    // SHOW / HIDE PASSWORD
    // ==========================================

    const passwordFields = document.querySelectorAll(
        'input[name="password"], input[type="password"]'
    );

    passwordFields.forEach(function (password) {

        if (password.parentElement.classList.contains("auth-password-wrap")) {
            return;
        }

        const wrapper = document.createElement("div");
        wrapper.className = "auth-password-wrap";

        password.parentNode.insertBefore(wrapper, password);
        wrapper.appendChild(password);

        const toggle = document.createElement("button");
        toggle.type = "button";
        toggle.className = "auth-password-toggle";
        toggle.textContent = "Show";
        toggle.setAttribute("aria-label", "Show password");

        wrapper.appendChild(toggle);

        toggle.addEventListener("click", function () {

            if (password.type === "password") {
                password.type = "text";
                toggle.textContent = "Hide";
                toggle.setAttribute("aria-label", "Hide password");
            } else {
                password.type = "password";
                toggle.textContent = "Show";
                toggle.setAttribute("aria-label", "Show password");
            }

        });

    });


    // ==========================================
    // LOGIN BUTTON LOADING EFFECT
    // ==========================================

    const loginForms = document.querySelectorAll("form");

    loginForms.forEach(function (form) {

        form.addEventListener("submit", function () {

            const submitButton = form.querySelector(
                'button[type="submit"], input[type="submit"]'
            );

            if (!submitButton) {
                return;
            }

            if (form.checkValidity()) {

                submitButton.disabled = true;

                if (submitButton.tagName === "INPUT") {
                    submitButton.dataset.originalText = submitButton.value;
                    submitButton.value = "Authenticating...";
                } else {
                    submitButton.dataset.originalText = submitButton.innerHTML;
                    submitButton.innerHTML =
                        '<span class="auth-spinner"></span> Authenticating...';
                }

            }

        });

    });


    // ==========================================
    // INPUT FOCUS EFFECT
    // ==========================================

    const inputs = document.querySelectorAll(
        ".oc-auth input, .oc-auth select"
    );

    inputs.forEach(function (input) {

        input.addEventListener("focus", function () {
            input.closest(".form-group, .form-field")?.classList.add("is-focused");
        });

        input.addEventListener("blur", function () {
            input.closest(".form-group, .form-field")?.classList.remove("is-focused");
        });

    });

});
