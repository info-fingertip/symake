<?php

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    /* ==========================
       1. GET FORM VALUES
    ========================== */

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');

    /* ==========================
       2. VALIDATION
    ========================== */

    if (empty($name) || empty($email) || empty($message)) {
        echo "ERROR: Required fields missing.";
        exit;
    }

    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        echo "ERROR: Invalid email format.";
        exit;
    }

    /* ==========================
       3. SEND EMAIL
    ========================== */

    $to = "info@symake.com";
    $subject = "New Contact Form Submission from $name";

    $emailBody  = "New Contact Form Message\n\n";
    $emailBody .= "Name: $name\n";
    $emailBody .= "Email: $email\n";
    $emailBody .= "Phone: $phone\n";
    $emailBody .= "Company: $company\n";
    $emailBody .= "Service: $service\n\n";
    $emailBody .= "Message:\n$message\n";

    $headers  = "From: Symake Website <no-reply@symake.com>\r\n";
    $headers .= "Reply-To: $email\r\n";
    $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

    if (!mail($to, $subject, $emailBody, $headers)) {
        echo "ERROR: Mail sending failed.";
        exit;
    }

    /* ==========================
       4. ODOO LOGIN
    ========================== */

    $odooUrl  = "https://system.fingertipplus.com";
    $odooDb   = "Live";
    $odooUser = "admin";
    $odooPass = "ghghjdjdj876868hffb!@";

    $cookie = __DIR__ . '/odoo_cookie.txt';

    if (!function_exists('curl_init')) {
        echo "ERROR: cURL not enabled.";
        exit;
    }

    $loginPayload = [
        "jsonrpc" => "2.0",
        "method"  => "call",
        "params"  => [
            "db"       => $odooDb,
            "login"    => $odooUser,
            "password" => $odooPass
        ],
        "id" => 1
    ];

    $ch = curl_init($odooUrl . "/web/session/authenticate");

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($loginPayload),
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie
    ]);

    $loginResponse = curl_exec($ch);

    if (curl_errno($ch)) {
        echo "ERROR: Odoo Login cURL Error: " . curl_error($ch);
        exit;
    }

    curl_close($ch);

    $loginResult = json_decode($loginResponse, true);

    if (!isset($loginResult['result']['uid'])) {
        echo "ERROR: Odoo Login Failed.";
        exit;
    }

    /* ==========================
       5. CREATE ENQUIRY
    ========================== */

    $payload = [
        "jsonrpc" => "2.0",
        "method"  => "call",
        "params"  => [
            "model"  => "marketing.enquiry",
            "method" => "create",
            "args"   => [[
                "name"    => $name,
                "phone"   => $phone,
                "email"   => $email,
                "company" => $company,
                "subject" => $service,
                "message" => $message,
                "domain"  => "symake"
            ]],
            "kwargs" => new stdClass()
        ],
        "id" => 1
    ];

    $ch = curl_init($odooUrl . "/web/dataset/call_kw");

    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST => true,
        CURLOPT_HTTPHEADER => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS => json_encode($payload),
        CURLOPT_COOKIEJAR => $cookie,
        CURLOPT_COOKIEFILE => $cookie
    ]);

    $apiResponse = curl_exec($ch);

    if (curl_errno($ch)) {
        echo "ERROR: Odoo Create cURL Error: " . curl_error($ch);
        exit;
    }

    curl_close($ch);

    $responseArr = json_decode($apiResponse, true);

    if (isset($responseArr['error'])) {
        echo "ERROR: Odoo Create Failed.";
        exit;
    }

    echo "success";
    exit;
}
