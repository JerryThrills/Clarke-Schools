<?php

/* ==========================================================
   CLARKE SCHOOLS - CONTACT FORM
   ========================================================== */

header("Content-Type: application/json; charset=UTF-8");

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    // ------------------------------------------------------
    // Clarke Schools email configuration
    // ------------------------------------------------------

    $to = "info@inquirediscoverlearn.com";
    $from = "website@inquirediscoverlearn.com";


    // ------------------------------------------------------
    // Retrieve form data
    // ------------------------------------------------------

    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $phone = trim($_POST['phone'] ?? '');
    $subject = trim($_POST['subject'] ?? '');
    $message = trim($_POST['message'] ?? '');


    // ------------------------------------------------------
    // Validate required fields
    // ------------------------------------------------------

    if (
        empty($name) ||
        empty($email) ||
        empty($subject) ||
        empty($message)
    ) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please fill in all required fields."
        ]);

        exit;
    }


    // ------------------------------------------------------
    // Validate input lengths
    // ------------------------------------------------------

    if (
        strlen($name) > 150 ||
        strlen($email) > 254 ||
        strlen($phone) > 40 ||
        strlen($subject) > 100 ||
        strlen($message) > 10000
    ) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Some fields exceed the permitted length."
        ]);

        exit;
    }


    // ------------------------------------------------------
    // Validate email address
    // ------------------------------------------------------

    if (
        !filter_var($email, FILTER_VALIDATE_EMAIL) ||
        preg_match('/[\r\n]/', $email)
    ) {

        http_response_code(400);

        echo json_encode([
            "success" => false,
            "message" => "Please enter a valid email address."
        ]);

        exit;
    }


    // ------------------------------------------------------
    // Sanitize form data for HTML email
    // ------------------------------------------------------

    $name = htmlspecialchars($name, ENT_QUOTES, 'UTF-8');
    $email = htmlspecialchars($email, ENT_QUOTES, 'UTF-8');
    $phone = htmlspecialchars($phone, ENT_QUOTES, 'UTF-8');
    $subject = htmlspecialchars($subject, ENT_QUOTES, 'UTF-8');

    $message = nl2br(
        htmlspecialchars($message, ENT_QUOTES, 'UTF-8')
    );


    // ------------------------------------------------------
    // Email subject
    // ------------------------------------------------------

    $emailSubject = "New Contact Message - Clarke Schools";


    // ------------------------------------------------------
    // Construct HTML email body
    // ------------------------------------------------------

    $emailBody = "<!DOCTYPE html>";
    $emailBody .= "<html lang='en'><head>";
    $emailBody .= "<meta charset='UTF-8'>";
    $emailBody .= "</head><body style='font-family:Arial,sans-serif;color:#333;line-height:1.6;'>";

    $emailBody .= "<div style='background:#106053;color:#ffffff;padding:20px;'>";
    $emailBody .= "<h2 style='margin:0;'>Clarke Schools</h2>";
    $emailBody .= "<p style='margin:5px 0 0;'>New Website Contact Enquiry</p>";
    $emailBody .= "</div>";

    $emailBody .= "<div style='padding:20px;border:1px solid #ddd;'>";

    $emailBody .= "<p><strong>Name:</strong> {$name}</p>";

    $emailBody .= "<p><strong>Email:</strong> {$email}</p>";

    $emailBody .= "<p><strong>Phone:</strong> {$phone}</p>";

    $emailBody .= "<p><strong>Subject:</strong> {$subject}</p>";

    $emailBody .= "<p><strong>Message:</strong><br>{$message}</p>";

    $emailBody .= "</div>";

    $emailBody .= "<div style='background:#8dc642;color:#106053;padding:12px;text-align:center;'>";
    $emailBody .= "<strong>Clarke Schools</strong> | Website Contact Form";
    $emailBody .= "</div>";

    $emailBody .= "</body></html>";


    // ------------------------------------------------------
    // Email headers
    // ------------------------------------------------------

    /*
     * Use a valid email address belonging to the school's
     * domain. The visitor's email is used as Reply-To.
     */

    $headers = "From: Clarke Schools Website <{$from}>\r\n";

    $headers .= "Reply-To: {$email}\r\n";

    $headers .= "MIME-Version: 1.0\r\n";

    $headers .= "Content-Type: text/html; charset=UTF-8\r\n";


    // ------------------------------------------------------
    // Send email
    // ------------------------------------------------------

    if (mail($to, $emailSubject, $emailBody, $headers)) {

        echo json_encode([
            "success" => true,
            "message" => "Thank you for contacting Clarke Schools! Your message has been sent successfully. We will get back to you as soon as possible."
        ]);

    } else {

        http_response_code(500);

        echo json_encode([
            "success" => false,
            "message" => "Sorry, we could not send your message. Please try again later or contact the school directly."
        ]);
    }

    exit;
}


// ----------------------------------------------------------
// Reject direct access
// ----------------------------------------------------------

http_response_code(405);

echo json_encode([
    "success" => false,
    "message" => "Invalid request."
]);

exit;

?>