<?php

/* ==========================================================
   EHERF - NEWSLETTER SUBSCRIPTION FORM
   ========================================================== */

header('Content-Type: application/json; charset=UTF-8');


/* ==========================================================
   ONLY ACCEPT POST REQUESTS
   ========================================================== */

if ($_SERVER["REQUEST_METHOD"] !== "POST") {

    http_response_code(405);

    echo json_encode([
        "success" => false,
        "message" => "Invalid request."
    ]);

    exit;
}


/* ==========================================================
   EHERF EMAIL
   ========================================================== */

$to = "info@eherf.co.ug";


/* ==========================================================
   RETRIEVE EMAIL
   ========================================================== */

$email = trim(
    $_POST['email'] ?? ''
);


/* ==========================================================
   VALIDATE EMAIL
   ========================================================== */

if (empty($email)) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter your email address."
    ]);

    exit;
}


if (
    !filter_var(
        $email,
        FILTER_VALIDATE_EMAIL
    )
) {

    http_response_code(400);

    echo json_encode([
        "success" => false,
        "message" => "Please enter a valid email address."
    ]);

    exit;
}


/* ==========================================================
   SANITIZE EMAIL
   ========================================================== */

$email = htmlspecialchars(
    $email,
    ENT_QUOTES,
    'UTF-8'
);


/* ==========================================================
   EMAIL SUBJECT
   ========================================================== */

$emailSubject =
    "New EHERF Newsletter Subscription";


/* ==========================================================
   EMAIL BODY
   ========================================================== */

$emailBody =
    "<html><body>";

$emailBody .=
    "<h2>New Newsletter Subscription</h2>";

$emailBody .=
    "<p>
        <strong>Email Address:</strong>
        <a href='mailto:{$email}'>
            {$email}
        </a>
    </p>";

$emailBody .=
    "<hr>";

$emailBody .=
    "<p>
        <strong>Submitted through:</strong>
        EHERF Website Newsletter Subscription
    </p>";

$emailBody .=
    "</body></html>";


/* ==========================================================
   EMAIL HEADERS
   ========================================================== */

$headers =
    "From: EHERF Website <info@eherf.co.ug>\r\n";

$headers .=
    "Reply-To: {$email}\r\n";

$headers .=
    "MIME-Version: 1.0\r\n";

$headers .=
    "Content-Type: text/html; charset=UTF-8\r\n";


/* ==========================================================
   SEND EMAIL
   ========================================================== */

if (
    mail(
        $to,
        $emailSubject,
        $emailBody,
        $headers
    )
) {

    echo json_encode([
        "success" => true,
        "message" =>
            "You have subscribed to the EHERF newsletter successfully."
    ]);

} else {

    http_response_code(500);

    echo json_encode([
        "success" => false,
        "message" =>
            "Sorry, we were unable to process your subscription. Please try again later."
    ]);
}

exit;

?>