
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('cjs-contact-form');
    const notification = document.getElementById(
        'cjs-form-notification'
    );

    if (!form || !notification) {
        return;
    }

    const submitButton = form.querySelector(
        'button[type="submit"]'
    );

    const originalButtonContent = submitButton
        ? submitButton.innerHTML
        : '';

    let isSubmitting = false;

    function showNotification(message, type) {
        notification.className =
            'cjs-form-notification is-' + type;

        notification.textContent = message;
        notification.hidden = false;

        notification.scrollIntoView({
            behavior: 'smooth',
            block: 'nearest'
        });
    }

    form.addEventListener('submit', async function (event) {
        event.preventDefault();

        if (isSubmitting) {
            return;
        }

        if (!form.reportValidity()) {
            return;
        }

        isSubmitting = true;

        notification.hidden = true;

        if (submitButton) {
            submitButton.disabled = true;
            submitButton.textContent = 'Sending Message...';
        }

        try {
            const response = await fetch(form.action, {
                method: 'POST',
                body: new FormData(form),
                headers: {
                    'Accept': 'application/json'
                }
            });

            let result;

            try {
                result = await response.json();
            } catch (error) {
                throw new Error(
                    'The server returned an unexpected response. Please try again later.'
                );
            }

            if (!response.ok || !result.success) {
                showNotification(
                    result.message ||
                    'We could not send your message. Please try again.',
                    'error'
                );

                return;
            }

            showNotification(result.message, 'success');

            form.reset();

        } catch (error) {
            console.error('Contact form error:', error);

            showNotification(
                error.message ||
                'A connection error occurred. Please try again later.',
                'error'
            );

        } finally {
            isSubmitting = false;

            if (submitButton) {
                submitButton.disabled = false;
                submitButton.innerHTML = originalButtonContent;
            }
        }
    });
});
