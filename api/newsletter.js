/* ==========================================================
   CLARKE JUNIOR SCHOOL - NEWSLETTER SUBSCRIPTION
   ========================================================== */

document.addEventListener("DOMContentLoaded", () => {
    const form = document.getElementById("cjs-newsletter-form");
    const emailInput = document.getElementById("cjs-newsletter-email");
    const submitButton = document.getElementById("cjs-newsletter-submit");
    const notification = document.getElementById(
        "cjs-newsletter-notification"
    );

    if (!form || !emailInput || !submitButton || !notification) {
        console.error("CJS Newsletter: Form elements not found.");
        return;
    }

    let notificationTimeout;
    let isSubmitting = false;

    function showNotification(message, type) {
        clearTimeout(notificationTimeout);

        notification.textContent = message;

        notification.className = "cjs-newsletter-notification";
        notification.classList.add(
            type === "success" ? "is-success" : "is-error"
        );

        notification.hidden = false;

        requestAnimationFrame(() => {
            notification.classList.add("is-visible");
        });

        notificationTimeout = setTimeout(() => {
            notification.classList.remove("is-visible");

            setTimeout(() => {
                notification.hidden = true;
            }, 250);
        }, 5000);
    }

    form.addEventListener("submit", async (event) => {
        event.preventDefault();

        if (isSubmitting) {
            return;
        }

        const email = emailInput.value.trim();

        if (!email) {
            showNotification(
                "Please enter your email address.",
                "error"
            );

            emailInput.focus();
            return;
        }

        if (!emailInput.checkValidity()) {
            showNotification(
                "Please enter a valid email address.",
                "error"
            );

            emailInput.focus();
            return;
        }

        /*
         * IMPORTANT:
         * Create FormData BEFORE disabling the input.
         * Disabled inputs are excluded from FormData.
         */
        const formData = new FormData(form);

        // Use the trimmed email address.
        formData.set("email", email);

        const originalButtonText = submitButton.textContent;

        isSubmitting = true;

        submitButton.disabled = true;
        submitButton.textContent = "Submitting...";
        submitButton.setAttribute("aria-busy", "true");

        // Safe to disable after FormData has been created.
        emailInput.disabled = true;

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: formData,
                headers: {
                    Accept: "application/json"
                },
                credentials: "same-origin"
            });

            const responseText = await response.text();

            let data;

            try {
                data = JSON.parse(responseText);
            } catch (error) {
                console.error(
                    "CJS Newsletter: Invalid server response:",
                    responseText
                );

                throw new Error(
                    "The newsletter service is temporarily unavailable. Please try again later."
                );
            }

            if (!response.ok || data.success !== true) {
                throw new Error(
                    data.message ||
                    "We could not process your subscription. Please try again."
                );
            }

            showNotification(
                data.message ||
                    "Thank you for subscribing to Clarke Junior School updates!",
                "success"
            );

            form.reset();

        } catch (error) {
            console.error("CJS Newsletter Error:", error);

            showNotification(
                error.message ||
                    "Unable to submit your email. Please try again later.",
                "error"
            );

        } finally {
            isSubmitting = false;

            submitButton.disabled = false;
            submitButton.removeAttribute("aria-busy");
            submitButton.textContent = originalButtonText;

            emailInput.disabled = false;
        }
    });
});