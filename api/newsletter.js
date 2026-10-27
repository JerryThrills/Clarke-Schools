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
        console.error("Newsletter form elements could not be found.");
        return;
    }

    let notificationTimeout;

    /**
     * Display a notification and hide it after five seconds.
     */
    function showNewsletterNotification(message, type) {
        clearTimeout(notificationTimeout);

        notification.textContent = message;

        notification.classList.remove("is-success", "is-error");
        notification.classList.add(
            type === "success" ? "is-success" : "is-error"
        );

        notification.hidden = false;

        notificationTimeout = setTimeout(() => {
            notification.hidden = true;
        }, 5000);
    }

    /**
     * Submit the newsletter form without reloading the page.
     */
    form.addEventListener("submit", async (event) => {
        event.preventDefault();

        const email = emailInput.value.trim();

        if (!email) {
            showNewsletterNotification(
                "Please enter your email address.",
                "error"
            );
            emailInput.focus();
            return;
        }

        if (!emailInput.checkValidity()) {
            showNewsletterNotification(
                "Please enter a valid email address.",
                "error"
            );
            emailInput.focus();
            return;
        }

        const originalButtonText = submitButton.textContent;

        submitButton.disabled = true;
        submitButton.textContent = "Please wait...";

        try {
            const response = await fetch(form.action, {
                method: "POST",
                body: new FormData(form),
                headers: {
                    Accept: "application/json"
                }
            });

            // Read the response as text first so we can diagnose
            // unexpected HTML, PHP warnings, or other output.
            const responseText = await response.text();

            let data;

            try {
                data = JSON.parse(responseText);
            } catch (parseError) {
                console.error("Newsletter response is not valid JSON.");
                console.error("HTTP status:", response.status);
                console.error(
                    "Content-Type:",
                    response.headers.get("content-type")
                );
                console.error(
                    "Server response:",
                    responseText.slice(0, 2000)
                );

                throw new Error(
                    "The newsletter service returned an invalid response. Please try again later."
                );
            }

            if (!response.ok || !data.success) {
                console.error("Newsletter request failed:", {
                    status: response.status,
                    message: data.message
                });

                throw new Error(
                    data.message ||
                    "We could not process your subscription. Please try again."
                );
            }

            showNewsletterNotification(
                data.message ||
                    "Thank you for subscribing to Clarke Junior School updates!",
                "success"
            );

            form.reset();

        } catch (error) {
            console.error("Newsletter subscription error:", error);

            showNewsletterNotification(
                error.message ||
                    "Unable to process your subscription. Please try again later.",
                "error"
            );

        } finally {
            submitButton.disabled = false;
            submitButton.textContent = originalButtonText;
        }
    });
});
