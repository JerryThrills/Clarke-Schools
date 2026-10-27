
<?php

declare(strict_types=1);

/* ==========================================================
   CLARKE JUNIOR SCHOOL - NEWSLETTER SUBSCRIPTION
   ========================================================== */

header('Content-Type: application/json; charset=UTF-8');

/**
 * Return a JSON response and stop execution.
 */
function newsletterResponse(
    int $statusCode,
    bool $success,
    string $message
): void {
    http_response_code($statusCode);

    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);

    exit;
}

/* ==========================================================
   1. ACCEPT POST REQUESTS ONLY
   ========================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    newsletterResponse(
        405,
        false,
        'Invalid request. Please submit the newsletter form.'
    );
}

/* ==========================================================
   2. EMAIL CONFIGURATION
   ========================================================== */

// School inbox that receives subscription notifications.
$to = 'info@inquirediscoverlearn.com';

// Use an existing, authorized mailbox on the school domain.
$from = 'website@inquirediscoverlearn.com';

/* ==========================================================
   3. RETRIEVE EMAIL ADDRESS
   ========================================================== */

$email = trim((string) ($_POST['email'] ?? ''));

/* ==========================================================
   4. VALIDATE EMAIL ADDRESS
   ========================================================== */

if ($email === '') {
    newsletterResponse(
        400,
        false,
        'Please enter your email address.'
    );
}

if (
    strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    preg_match('/[\r\n]/', $email)
) {
    newsletterResponse(
        400,
        false,
        'Please enter a valid email address.'
    );
}

/* ==========================================================
   5. PREPARE EMAIL CONTENT
   ========================================================== */

$safeEmail = htmlspecialchars(
    $email,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

$emailSubject = 'New Clarke Junior School Newsletter Subscription';

$emailBody = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscription</title>
</head>
<body style="margin:0;padding:24px;background-color:#f4f7f5;font-family:Arial,sans-serif;color:#333333;">

    <div style="max-width:600px;margin:0 auto;background:#ffffff;border-radius:10px;overflow:hidden;border:1px solid #dddddd;">

        <div style="padding:24px;background-color:#106053;color:#ffffff;">
            <h2 style="margin:0;font-size:22px;">
                Clarke Junior School
            </h2>

            <p style="margin:8px 0 0;font-size:14px;">
                Newsletter Subscription Notification
            </p>
        </div>

        <div style="padding:24px;line-height:1.7;">

            <p>A visitor has submitted their email address through the school website newsletter section.</p>

            <p>
                <strong>Email Address:</strong><br>
                <a href="mailto:' . $safeEmail . '" style="color:#106053;">'
                    . $safeEmail .
                '</a>
            </p>

            <hr style="border:0;border-top:1px solid #dddddd;margin:24px 0;">

            <p style="font-size:13px;color:#666666;">
                Submitted through the Clarke Junior School website.
            </p>

        </div>

        <div style="padding:14px 24px;background-color:#8dc642;color:#106053;font-size:12px;">
            Clarke Junior School | Inquire, Discover, Learn
        </div>

    </div>

</body>
</html>
';

/* ==========================================================
   6. EMAIL HEADERS
   ========================================================== */

$headers = [
    'From' => 'Clarke Junior School Website <' . $from . '>',
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/html; charset=UTF-8',
    'X-Mailer' => 'PHP/' . PHP_VERSION
];

/* ==========================================================
   7. SEND SUBSCRIPTION NOTIFICATION
   ========================================================== */

try {
    $sent = mail(
        $to,
        $emailSubject,
        $emailBody,
        $headers
    );
} catch (Throwable $exception) {
    error_log(
        'CJS newsletter email error: ' . $exception->getMessage()
    );

    $sent = false;
}

if ($sent) {
    newsletterResponse(
        200,
        true,
        'Thank you for your interest! Your email has been submitted successfully.'
    );
}

error_log(
    'CJS newsletter notification could not be sent by the mail function.'
);

newsletterResponse(
    500,
    false,
    'Sorry, we could not process your subscription right now. Please try again later.'
);
