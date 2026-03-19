<?php
$success = "";
$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $name    = trim($_POST['name'] ?? '');
    $email   = trim($_POST['email'] ?? '');
    $phone   = trim($_POST['phone'] ?? '');
    $company = trim($_POST['company'] ?? '');
    $service = trim($_POST['service'] ?? '');
    $message = trim($_POST['message'] ?? '');

    if (empty($name) || empty($email) || empty($message)) {
        $error = "Please fill all required fields.";
    } 
    elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Invalid email format.";
    } 
    else {

        /* ===== SEND EMAIL ===== */

        $to = "info@symake.com, support@symake.com";
        $subjectMail = "New Contact Form Submission from $name";

        $emailBody  = "Name: $name\n";
        $emailBody .= "Email: $email\n";
        $emailBody .= "Phone: $phone\n";
        $emailBody .= "Company: $company\n";
        $emailBody .= "Service: $service\n\n";
        $emailBody .= "Message:\n$message\n";

        $headers  = "From: Website <no-reply@symake.com>\r\n";
        $headers .= "Reply-To: $email\r\n";
        $headers .= "Content-Type: text/plain; charset=UTF-8\r\n";

        if (!mail($to, $subjectMail, $emailBody, $headers)) {
            $error = "Mail sending failed.";
        } 
        else {

            /* ===== ODOO LOGIN ===== */

            $odooUrl  = "https://system.fingertipplus.com";
            $odooDb   = "Live";
            $odooUser = "webuser";
            $odooPass = "hgh7;...1dfdgii0Amm";

            $cookie = __DIR__ . '/odoo_cookie.txt';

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
            $loginResult = json_decode($loginResponse, true);
            curl_close($ch);

            if (!isset($loginResult['result']['uid'])) {
                $error = "Odoo Login Failed.";
            } 
            else {

                /* ===== CREATE RECORD ===== */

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
                    "id" => 2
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
                $responseArr = json_decode($apiResponse, true);
                curl_close($ch);

                if (isset($responseArr['error'])) {
                    $error = "Odoo Create Failed.";
                } else {
                    $success = "Message sent successfully!";
                }
            }
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Contact Symake for Odoo and Salesforce implementation services. Get in touch with our experts for a consultation.">
    <meta name="keywords" content="Contact Symake, Odoo consultation, Salesforce consultation, CRM consulting">
    <title>Contact Us - Symake</title>


<?php include __DIR__ . '/header.php'; ?>
    <!-- Hero Section -->

    <section class="page-hero" style="background-image: url('assets/images/banner/img02.webp');">
        <div class="container">
            <div class="page-hero-main">
                <h1>Get In Touch</h1>
                <p>Let's discuss how we can help transform your business</p>
            </div>
        </div>
    </section>

    <!-- Contact Content -->
    <section class="contact-container" id="contact">
        <div class="container">
            <div class="contact-grid">
                <!-- Left Side: Interactive Contact Info -->
                <div class="contact-info-wrapper">
                    <div class="contact-header">
                        <span class="badge">Consultation</span>
                        <h2>Let's build something <span>extraordinary</span> together.</h2>
                        <p>Our experts are ready to transform your business with cutting-edge Odoo and Salesforce
                            solutions. Reach out today for a consultation.</p>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z" />
                                <circle cx="12" cy="10" r="3" />
                            </svg>
                        </div>
                        <div class="info-details">
                            <h4>Global Headquarters</h4>
                            <p>123 Business Plaza, Tech District<br>San Francisco, CA 94105</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <path
                                    d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                            </svg>
                        </div>
                        <div class="info-details">
                            <h4>Direct Communications</h4>
                            <p>+1 (555) 123-4567<br>Mon-Fri, 9am - 6pm PST</p>
                        </div>
                    </div>

                    <div class="info-card">
                        <div class="icon-box">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <rect width="20" height="16" x="2" y="4" rx="2" />
                                <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                            </svg>
                        </div>
                        <div class="info-details">
                            <h4>Email Strategy</h4>
                            <p>info@symake.com<br>support@symake.com</p>
                        </div>
                    </div>
                </div>

                <!-- Right Side: Contact Form Card -->
                <div class="contact-form-card">
                    <div class="form-title">
                        <h3>Send Us a Message</h3>
                        <?php if (!empty($success)): ?>
<div style="background:#d4edda;padding:15px;margin:20px 0;color:#155724;border-radius:6px;text-align:center; font-weight: bold;">
    <?= $success ?>
</div>
<?php endif; ?>

<?php if (!empty($error)): ?>
<div style="background:#f8d7da;padding:15px;margin:20px 0;color:#721c24;border-radius:6px;text-align:center; font-weight: bold;">
    <?= $error ?>
</div>
<?php endif; ?>
                        <p>We'll analyze your requirements and reach out within 24 business hours.</p>
                    </div>

<form method="POST" action="">
                        <div class="form-row">
                            <div class="form-floating">
                                <label for="name">Full Name *</label>
                                <input type="text" id="name" name="name" placeholder="E.g. Alexander Pierce" required>
                            </div>
                            <div class="form-floating">
                                <label for="email">Work Email *</label>
                                <input type="email" id="email" name="email" placeholder="alex@company.com" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="form-floating">
                                <label for="phone">Phone Number</label>
                                <input type="tel" id="phone" name="phone" placeholder="+1 (234) 567-890">
                            </div>
                            <div class="form-floating">
                                <label for="company">Company Name</label>
                                <input type="text" id="company" name="company" placeholder="Symake Solutions">
                            </div>
                        </div>

                        <div class="form-floating">
                            <label for="service">How can we help?</label>
                            <select id="service" name="service">
                                <option value="">Select a service focus</option>
                                <option value="salesforce">Salesforce Cloud Implementation</option>
                                <option value="odoo">Odoo Enterprise Deployment</option>
                                <option value="consulting">Digital Strategy Consulting</option>
                                <option value="support">Managed Services & Support</option>
                                <option value="migration">Legacy System Migration</option>
                                <option value="ai">AI & ML Solutions</option>
                            </select>
                        </div>

                        <div class="form-floating">
                            <label for="message">Your Requirements *</label>
                            <textarea id="message" name="message" required
                                placeholder="Tell us about your project goals and challenges..."></textarea>
                        </div>

                        <button type="submit" class="submit-btn-modern">
                            <span>Initialize Contact</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24"
                                fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round">
                                <line x1="22" y1="2" x2="11" y2="13" />
                                <polygon points="22 2 15 22 11 13 2 9 22 2" />
                            </svg>
                        </button>
                    </form>
                </div>
            </div>

            <div class="why-contact-wrapper">
                <div class="why-contact-caption">The Symake Implementation Advantage</div>
                <div class="why-contact-bar">
                    <div class="bar-item">
                        <span class="bar-icon">✓</span> Free Initial Consultation
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon">✓</span> Certified Implementation Experts
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon">✓</span> Accelerated Project Timelines
                    </div>
                    <div class="bar-item">
                        <span class="bar-icon">✓</span> Post-Deployment Support
                    </div>
                </div>
            </div>

            <div class="map-wrapper">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3153.8354345093747!2d-122.3967!3d37.792!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x808580665f83f093%3A0x6b450630650c37!2sMarket%20St%2C%20San%20Francisco%2C%20CA!5e0!3m2!1sen!2sus!4v1620000000000!5m2!1sen!2sus"
                    width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="title">Prefer a Direct Call?</h2>
                <p class="titleDesc">Our team is available to discuss your requirements and provide immediate
                    assistance.</p>
                <div class="cta-buttons"
                    style="display: flex; gap: 1.5rem; justify-content: center; align-items: center;">
                    <a href="tel:+15551234567" class="btn btn-primary-white"
                        style="display: flex; align-items: center; gap: 0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <path
                                d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" />
                        </svg>
                        Call Us Now
                    </a>
                    <a href="mailto:info@symake.com" class="btn btn-secondary-white"
                        style="display: flex; align-items: center; gap:0.75rem;">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none"
                            stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <rect width="20" height="16" x="2" y="4" rx="2" />
                            <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7" />
                        </svg>
                        Email Us
                    </a>
                </div>
            </div>
        </div>
    </section>

<?php include __DIR__ . '/footer.php'; ?>

<!-- 
<script>
document.getElementById("contactForm").addEventListener("submit", function(e){
    e.preventDefault();

    let formData = new FormData(this);

    fetch("send-mail.php", {
        method: "POST",
        body: formData
    })
    .then(response => response.text())
    .then(data => {
        if(data.trim() === "success"){
            alert("Message sent successfully!");
            this.reset();
        } else {
            alert(data);
        }
    })
    .catch(error => {
        alert("Server Error");
        console.error(error);
    });
});
</script> -->

