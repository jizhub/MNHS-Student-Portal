// script.js
document.addEventListener("DOMContentLoaded", function () {
    // Select all login forms
    const loginForms = document.querySelectorAll(".login-form");

    loginForms.forEach((form) => {
        const passwordInput = form.querySelector('input[type="password"]');
        const passwordError = form.querySelector('.password-error');

        if (!passwordInput || !passwordError) return;

        // Validate on form submission
        form.addEventListener("submit", function (e) {
            if (passwordInput.value.length < 8) {
                e.preventDefault();
                passwordError.style.display = "block";
            } else {
                passwordError.style.display = "none";
            }
        });

        // Live validation while typing
        passwordInput.addEventListener("input", function () {
            if (passwordInput.value.length >= 8) {
                passwordError.style.display = "none";
            }
        });
    });
});