<?php

declare(strict_types=1);

/* ==========================================================
   CLARKE JUNIOR SCHOOL - NEWSLETTER SUBSCRIPTION
   ========================================================== */

header('Content-Type: application/json; charset=UTF-8');
header('Cache-Control: no-store');

/* ==========================================================
   RESPONSE FUNCTION
   ========================================================== */

function newsletterResponse(
    int $status,
    bool $success,
    string $message
): void {
    http_response_code($status);

    echo json_encode([
        'success' => $success,
        'message' => $message
    ]);

    exit;
}

/* ==========================================================
   ACCEPT POST REQUESTS ONLY
   ========================================================== */

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');

    newsletterResponse(
        405,
        false,
        'Invalid request.'
    );
}

/* ==========================================================
   SCHOOL EMAIL CONFIGURATION
   ========================================================== */

$to = 'info@inquirediscoverlearn.com';
$from = 'website@inquirediscoverlearn.com';

/* ==========================================================
   RETRIEVE EMAIL
   ========================================================== */

$email = trim((string) ($_POST['email'] ?? ''));

/* ==========================================================
   VALIDATE EMAIL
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
    filter_var($email, FILTER_VALIDATE_EMAIL) === false ||
    preg_match('/[\r\n]/', $email)
) {
    newsletterResponse(
        400,
        false,
        'Please enter a valid email address.'
    );
}

/* ==========================================================
   SANITIZE EMAIL FOR HTML DISPLAY
   ========================================================== */

$safeEmail = htmlspecialchars(
    $email,
    ENT_QUOTES | ENT_SUBSTITUTE,
    'UTF-8'
);

/* ==========================================================
   EMAIL SUBJECT
   ========================================================== */

$subject = 'New Clarke Junior School Newsletter Subscription';

/* ==========================================================
   EMAIL BODY
   ========================================================== */

$emailBody = '
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Newsletter Subscription</title>
</head>

<body style="
    margin:0;
    padding:24px;
    background:#f4f7f5;
    font-family:Arial,Helvetica,sans-serif;
    color:#333;
">

    <div style="
        max-width:600px;
        margin:auto;
        background:#fff;
        border:1px solid #ddd;
        border-radius:10px;
        overflow:hidden;
    ">

        <div style="
            padding:24px;
            background:#106053;
            color:#fff;
        ">
            <h2 style="margin:0;">Clarke Junior School</h2>

            <p style="margin-bottom:0;">
                Newsletter Subscription Notification
            </p>
        </div>

        <div style="padding:24px;line-height:1.7;">

            <p>
                A visitor has subscribed to school updates through
                the Clarke Junior School website.
            </p>

            <p>
                <strong>Subscriber Email:</strong><br>

                <a href="mailto:' . $safeEmail . '"
                   style="color:#106053;">
                    ' . $safeEmail . '
                </a>
            </p>

            <hr style="border:0;border-top:1px solid #ddd;">

            <p style="font-size:13px;color:#666;">
                Submitted through the school website newsletter form.
            </p>

        </div>

        <div style="
            padding:14px 24px;
            background:#8dc642;
            color:#106053;
            font-size:12px;
        ">
            Clarke Junior School | Inquire, Discover, Learn
        </div>

    </div>

</body>
</html>
';

/* ==========================================================
   EMAIL HEADERS
   ========================================================== */

$headers = [
    'From' => 'Clarke Junior School Website <' . $from . '>',
    'Reply-To' => $email,
    'MIME-Version' => '1.0',
    'Content-Type' => 'text/html; charset=UTF-8'
];

/* ==========================================================
   SEND EMAIL
   ========================================================== */

try {
    $sent = mail(
        $to,
        $subject,
        $emailBody,
        $headers
    );

} catch (Throwable $exception) {
    error_log(
        'CJS Newsletter Error: ' . $exception->getMessage()
    );

    $sent = false;
}

/* ==========================================================
   RETURN RESULT
   ========================================================== */

if ($sent) {
    newsletterResponse(
        200,
        true,
        'Thank you for subscribing to Clarke Junior School updates!'
    );
}

error_log(
    'CJS Newsletter: The mail function could not send the notification.'
);

newsletterResponse(
    500,
    false,
    'Sorry, we could not process your subscription. Please try again later.'
);