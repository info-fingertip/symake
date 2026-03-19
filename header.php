<?php

$odooUrl  = "https://system.fingertipplus.com";
$odooDb   = "Live";
$odooUser = "webuser";
$odooPass = "hgh7;...1dfdgii0Amm";

$cookie = __DIR__ . '/odoo_cookie.txt';

/* ===== GET VISITOR DATA ===== */

$visitorIP  = $_SERVER['REMOTE_ADDR'];
$pageURL    = "https://" . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
$domain     = $_SERVER['HTTP_HOST'];
$geo = file_get_contents("http://ip-api.com/json/".$visitorIP);
$geoData = json_decode($geo,true);

if(isset($geoData['city']) && isset($geoData['country'])){
    $location = $geoData['city'] . ", " . $geoData['country'];
}else{
    $location = "Unknown";
}

/* ===== ODOO LOGIN ===== */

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
   
}

/* ===== CREATE PAGEVIEW RECORD ===== */

$payload = [
    "jsonrpc" => "2.0",
    "method"  => "call",
    "params"  => [
        "model"  => "marketing.pageview",
        "method" => "create",
        "args"   => [[
            "name"     => "Website Visitor",
            "domain"   => $domain,
            "ip"       => $visitorIP,
            "url"      => $pageURL,
            "location" => $location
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

?>


<link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
          <link href="https://cdn.jsdelivr.net/npm/remixicon@4.2.0/fonts/remixicon.css" rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" />
    
    <style>
        .blog-container {
            padding: 4rem 0;
        }

        .blog-filters {
            display: flex;
            gap: 1rem;
            justify-content: center;
            margin-bottom: 3rem;
            flex-wrap: wrap;
        }

        .filter-btn {
            padding: 0.5rem 1.5rem;
            background: white;
            border: 2px solid var(--border-color);
            border-radius: var(--radius-md);
            color: var(--text-dark);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .filter-btn:hover,
        .filter-btn.active {
            background: var(--primary-color);
            color: white;
            border-color: var(--primary-color);
        }

        .blog-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .blog-card-full {
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
        }

        .blog-card-full:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
        }

        .blog-image-full {
            height: 220px;
            overflow: hidden;
        }

        .blog-image-placeholder-full {
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 4rem;
        }

        .blog-content-full {
            padding: 1.5rem;
        }

        .blog-meta-full {
            display: flex;
            gap: 1rem;
            margin-bottom: 1rem;
            font-size: 0.85rem;
        }

        .blog-category-full {
            background: var(--bg-light);
            padding: 0.25rem 0.75rem;
            border-radius: var(--radius-sm);
            color: var(--primary-color);
            font-weight: 600;
        }

        .blog-date-full {
            color: var(--text-light);
        }

        .blog-card-full h3 {
            font-size: 1.25rem;
            margin-bottom: 0.75rem;
            color: var(--text-dark);
        }

        .blog-excerpt {
            color: var(--text-medium);
            margin-bottom: 1rem;
            line-height: 1.6;
        }

        .blog-author {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-top: 1rem;
            padding-top: 1rem;
            border-top: 1px solid var(--border-color);
        }

        .author-avatar {
            width: 40px;
            height: 40px;
            background: var(--primary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: bold;
        }

        .author-info {
            flex: 1;
        }

        .author-name {
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.9rem;
        }

        .author-title {
            font-size: 0.8rem;
            color: var(--text-light);
        }

        .read-time {
            color: var(--text-light);
            font-size: 0.85rem;
        }

        @media (max-width: 1024px) {
            .blog-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .blog-grid {
                grid-template-columns: 1fr;
            }
        }

 .contact-container {
            padding: 100px 0;
            background: radial-gradient(circle at 10% 20%, rgba(68, 0, 254, 0.03) 0%, transparent 40%),
                radial-gradient(circle at 90% 80%, rgba(167, 148, 255, 0.05) 0%, transparent 40%);
            position: relative;
        }

        .contact-grid {
            display: grid;
            grid-template-columns: 0.85fr 1.15fr;
            gap: 5rem;
            align-items: start;
        }

        .contact-info-wrapper {
            display: flex;
            flex-direction: column;
            gap: 1.5rem;
        }

        .contact-header {
            margin-bottom: 3.5rem;
        }

        .contact-header .badge {
            display: inline-block;
            padding: 0.5rem 1.25rem;
            background: rgba(68, 0, 254, 0.08);
            color: var(--primary-color);
            border-radius: 50px;
            font-size: 0.85rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.1em;
            margin-bottom: 1.5rem;
        }

        .contact-header h2 {
            font-family: var(--font-heading);
            font-size: 2.8rem;
            line-height: 1.2;
            margin-bottom: 1.5rem;
            color: var(--text-dark);
            font-weight: 800;
        }

        .contact-header h2 span {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            -webkit-background-clip: text;
            background-clip: text;
            -webkit-text-fill-color: transparent;
            color: var(--primary-color);
            position: relative;
        }

        .contact-header p {
            font-size: 1.15rem;
            color: var(--text-medium);
            max-width: 95%;
            line-height: 1.8;
            opacity: 0.9;
        }
 .info-card {
            background: white;
            padding: 1.75rem;
            border-radius: 24px;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            box-shadow: 0 10px 30px rgba(68, 0, 254, 0.05);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            border: 1px solid rgba(68, 0, 254, 0.05);
        }

        .info-card:hover {
            transform: translateX(10px) translateY(-5px);
            box-shadow: 0 20px 40px rgba(68, 0, 254, 0.1);
            border-color: var(--primary-color);
        }

          .icon-box {
            width: 56px;
            height: 56px;
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            border-radius: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            flex-shrink: 0;
            box-shadow: 0 8px 20px rgba(68, 0, 254, 0.2);
        }

        .info-details h4 {
            font-size: 1.15rem;
            margin-bottom: 0.3rem;
            color: var(--text-dark);
            font-weight: 600;
        }
          .info-details p {
            color: var(--text-medium);
            font-size: 0.95rem;
            margin: 0;
            line-height: 1.5;
        }

        .contact-form-card {
            background: rgba(255, 255, 255, 0.8);
            backdrop-filter: blur(20px);
            -webkit-backdrop-filter: blur(20px);
            padding: 3.5rem;
            border-radius: 40px;
            border: 1px solid rgba(0, 0, 0, 0.153);
            /* box-shadow: 0 40px 100px rgba(68, 0, 254, 0.08); */
            position: relative;
        }
        
 .form-title {
            margin-bottom: 3rem;
        }

        .form-title h3 {
            font-size: 2.2rem;
            margin-bottom: 0.75rem;
            font-family: var(--font-heading);
            font-weight: 800;
        }

        .form-title p {
            color: var(--text-medium);
            font-size: 1.05rem;
        }

        .form-floating {
            position: relative;
            margin-bottom: 2rem;
        }
          .form-floating label {
            display: block;
            margin-bottom: 0.6rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 0.9rem;
            letter-spacing: 0.02em;
        }

        .form-floating input,
        .form-floating select,
 .form-floating textarea {
            width: 100%;
            padding: 1.1rem 1.4rem;
            background: #f8f9ff;
            border: 2px solid transparent;
            border-radius: 18px;
            font-family: var(--font-primary);
            font-size: 1rem;
            transition: all 0.3s ease;
            color: var(--text-dark);
        }

        .form-floating input:focus,
        .form-floating select:focus,
        .form-floating textarea:focus {
            outline: none;
            border-color: var(--primary-color);
            background: white;
            box-shadow: 0 10px 25px rgba(68, 0, 254, 0.06);
        }
           .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1.5rem;
        }

        .form-floating textarea {
            min-height: 160px;
            resize: vertical;
        }
         .submit-btn-modern {
            width: 100%;
            padding: 1.25rem;
            background: var(--primary-color);
            color: white;
            border: none;
            border-radius: 20px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.4s cubic-bezier(0.4, 0, 0.2, 1);
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.8rem;
            box-shadow: 0 15px 30px rgba(68, 0, 254, 0.25);
        }
         .submit-btn-modern:hover {
            background: var(--primary-dark);
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(68, 0, 254, 0.35);
        }

        .submit-btn-modern svg {
            transition: transform 0.4s ease;
        }

        .submit-btn-modern:hover svg {
            transform: translate(5px, -5px);
        }

        .why-contact-wrapper {
            margin-top: 5rem;
            text-align: center;
        }

        .why-contact-caption {
            font-size: 0.95rem;
            color: var(--text-medium);
            margin-bottom: 2rem;
            font-weight: 500;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 1rem;
            text-transform: uppercase;
            letter-spacing: 0.1em;
        }

        .why-contact-caption::before,
        .why-contact-caption::after {
            content: "";
            height: 1px;
            width: 50px;
            background: rgba(68, 0, 254, 0.1);
        }

        .why-contact-bar {
            padding: 2.5rem;
            background: white;
            border-radius: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.02);
            border: 1px solid rgba(0, 0, 0, 0.03);
        }
  .bar-item {
            display: flex;
            align-items: center;
            gap: 1rem;
            font-weight: 600;
            color: var(--text-dark);
            font-size: 1rem;
        }

        .bar-icon {
            color: var(--success-color);
            font-size: 1.4rem;
        }

        .map-wrapper {
            margin-top: 4rem;
            border-radius: 40px;
            overflow: hidden;
            height: 450px;
            box-shadow: var(--shadow-xl);
            position: relative;
        }

        @media (max-width: 1100px) {
            .contact-grid {
                grid-template-columns: 1fr;
                gap: 4rem;
            }

            .contact-info-wrapper {
                text-align: center;
                align-items: center;
            }

            .contact-header p {
                margin-left: auto;
                margin-right: auto;
            }

            .info-card {
                width: 100%;
                max-width: 500px;
                text-align: left;
            }
        }

        @media (max-width: 768px) {
            .form-row {
                grid-template-columns: 1fr;
            }

            .contact-form-card {
                padding: 2.5rem 1.5rem;
            }

            .why-contact-bar {
                flex-direction: column;
                gap: 2rem;
                align-items: flex-start;
            }

            .contact-header h2 {
                font-size: 1.8rem;
            }
        }
  .hero-overlay {
    position: absolute;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.472);
    z-index: -1;
}

 .page-hero {
            /*background: linear-gradient(135deg, var(--primary-color) 0%, var(--primary-light) 100%);*/
            color: white;
            padding: 4rem 0 3rem;
            text-align: center;
        }

        .products-container {
            padding: 4rem 0;
        }

        .products-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-bottom: 3rem;
        }

        .product-card {
            background: white;
            border-radius: var(--radius-xl);
            overflow: hidden;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            border: 2px solid transparent;
        }

        .product-card:hover {
            transform: translateY(-5px);
            box-shadow: var(--shadow-xl);
            border-color: var(--primary-color);
        }

        .product-header {
            background: linear-gradient(135deg, var(--primary-color), var(--primary-light));
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .product-icon {
            font-size: 4rem;
            margin-bottom: 1rem;
        }

        .product-header h3 {
            font-size: 1.5rem;
            margin-bottom: 0.5rem;
            color: white;
        }

        .product-tagline {
            opacity: 0.9;
            font-size: 0.95rem;
        }

        .product-body {
            padding: 2rem;
        }

        .product-price {
            text-align: center;
            margin-bottom: 1.5rem;
        }

        .price-label {
            color: var(--text-light);
            font-size: 0.85rem;
            margin-bottom: 0.25rem;
        }

        .price-amount {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
        }

        .price-period {
            color: var(--text-medium);
            font-size: 1rem;
        }

        .product-description {
            color: var(--text-medium);
            margin-bottom: 1.5rem;
            line-height: 1.6;
        }

        .product-features {
            list-style: none;
            margin-bottom: 1.5rem;
        }

        .product-features li {
            padding: 0.5rem 0;
            padding-left: 1.75rem;
            position: relative;
            color: var(--text-medium);
        }

        .product-features li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--success-color);
            font-weight: bold;
            font-size: 1.1rem;
        }

        .product-cta {
            text-align: center;
        }

        .product-btn {
            display: inline-block;
            width: 100%;
            padding: 0.875rem;
            background: var(--primary-color);
            color: white;
            border-radius: var(--radius-md);
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .product-btn:hover {
            background: var(--primary-dark);
            transform: translateY(-2px);
            box-shadow: var(--shadow-md);
        }

        .featured-badge {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background: #fbbf24;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: var(--radius-md);
            font-weight: 700;
            font-size: 0.85rem;
            z-index: 1;
        }

        .product-card.featured {
            border-color: #fbbf24;
        }

        .comparison-section {
            padding: 4rem 0;
            background: var(--bg-light);
        }

        .comparison-table {
            overflow-x: auto;
            margin-top: 2rem;
        }

        table {
            width: 100%;
            background: white;
            border-radius: var(--radius-lg);
            overflow: hidden;
            box-shadow: var(--shadow-md);
        }

        th {
            background: var(--primary-color);
            color: white;
            padding: 1.5rem;
            text-align: left;
            font-weight: 600;
        }

        td {
            padding: 1.25rem 1.5rem;
            border-bottom: 1px solid var(--border-color);
        }

        tr:last-child td {
            border-bottom: none;
        }

        .check-icon {
            color: var(--success-color);
            font-weight: bold;
            font-size: 1.25rem;
        }

        @media (max-width: 1024px) {
            .products-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .products-grid {
                grid-template-columns: 1fr;
            }
        }

         .industry-section {
            padding: 4rem 0;
        }

        .industry-section:nth-child(even) {
            background: var(--bg-light);
        }

        .industry-content {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 3rem;
            align-items: center;
        }

        .industry-text h2 {
            color: var(--text-dark);
            margin-bottom: 1rem;
        }

        .industry-text p {
            color: var(--text-medium);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }

        .industry-features {
            list-style: none;
            margin-bottom: 1.5rem;
        }

        .industry-features li {
            padding: 0.75rem 0;
            padding-left: 2rem;
            position: relative;
            color: var(--text-medium);
        }

        .industry-features li:before {
            content: "✓";
            position: absolute;
            left: 0;
            color: var(--success-color);
            font-weight: bold;
            font-size: 1.25rem;
        }

        .industry-visual {
            background: linear-gradient(135deg, var(--primary-light), var(--primary-color));
            border-radius: var(--radius-xl);
            height: 400px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 8rem;
            box-shadow: var(--shadow-lg);
        }

        .industry-stats {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 2rem;
            margin-top: 2rem;
        }

        .stat-box {
            background: white;
            padding: 1.5rem;
            border-radius: var(--radius-md);
            text-align: center;
            box-shadow: var(--shadow-sm);
        }

        .stat-box h3 {
            color: var(--primary-color);
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }

        .stat-box p {
            color: var(--text-medium);
            margin: 0;
        }

        @media (max-width: 768px) {
            .industry-content {
                grid-template-columns: 1fr;
            }

            .industry-visual {
                height: 250px;
                font-size: 5rem;
            }

            .industry-stats {
                grid-template-columns: 1fr;
            }
        }
          .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgb(0 0 0 / 17%);
           
            z-index: -1;
        }
         .hero-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.396);
            z-index: -1;
        }
    </style>
    <link rel="icon" href="assets/images/favicon.png" type="image/x-icon">

</head>
<script src="https://unpkg.com/lucide@latest"></script>
<script>
    if (typeof lucide !== "undefined") {
        lucide.createIcons();
    }
</script>

<body>
    <!-- Navigation Bar -->
    <nav class="navbar" id="navbar">
        <div class="container">
            <div class="nav-wrapper">
                <div class="logo">
                    <a href="index.html">
                        <img src="assets/images/logo.png" alt="Symake" class="logo-img">
                    </a>
                </div>
                <button class="mobile-menu-toggle" id="mobileMenuToggle" aria-label="Toggle menu">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
                <ul class="nav-menu" id="navMenu">
                    <li><a href="index.html">Home</a></li>
                    <li class="dropdown">
                        <a href="salesforce.html">Salesforce <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="salesforce-services.html">Services</a></li>
                            <li><a href="salesforce-solutions.html">Solutions</a></li>
                            <li><a href="salesforce-case-studies.html">Case Studies</a></li>
                            <li><a href="salesforce-resources.html">Resources</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="odoo.html">Odoo <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="odoo-services.html">Services</a></li>
                            <li><a href="odoo-solutions.html">Solutions</a></li>
                            <li><a href="odoo-case-studies.html">Case Studies</a></li>
                            <li><a href="odoo-resources.html">Resources</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="ai.html">AI/ML <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="ai.html#genai">Gen AI Services</a></li>
                            <li><a href="ai.html#ml">Machine Learning Services</a></li>
                        </ul>
                    </li>
                    <li class="dropdown">
                        <a href="bussus-crm.html">Bussus <span class="arrow">▼</span></a>
                        <ul class="dropdown-menu">
                            <li><a href="bussus-crm.html">Bussus CRM</a></li>
                            <li><a href="bussus-sfa.html">Bussus SFA</a></li>
                            <li><a href="bussus-estate.html">Bussus Estate</a></li>
                            <li><a href="bussus-go.html">Bussus GO</a></li>
                        </ul>
                    </li>
                    <li><a href="industries.html">Industries</a></li>
                    <!-- <li><a href="products.html">Products</a></li> -->
                    <li><a href="blog.html" class="active">Blog</a></li>
                    <li><a href="contact.html" class="btn-nav">Contact Us</a></li>
                </ul>
            </div>
        </div>
    </nav>
