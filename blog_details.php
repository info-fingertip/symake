<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
        content="Symake Blog - Insights, updates, and best practices for Odoo and Salesforce implementation, CRM, ERP, and digital transformation.">
    <meta name="keywords" content="Odoo Blog, Salesforce Blog, CRM Tips, ERP Best Practices, Digital Transformation">
    <title>Blog - Symake</title>
    <link rel="stylesheet" href="styles.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Poppins:wght@300;400;500;600;700;800&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" /></div>
<?php include __DIR__ . '/header.php'; ?>


<?php $blogId = (int) $_GET['id']; ?>


    <?php


    $url = "https://system.fingertipplus.com/jsonrpc";

    $db       = "Live";
    $uid      = 639;
    $password =  "hgh7;...1dfdgii0Amm";

    $payload = [
        "jsonrpc" => "2.0",
        "method"  => "call",
        "params"  => [
            "service" => "object",
            "method"  => "execute_kw",
            "args"    => [
                $db,
                $uid,
                $password,
                "marketing.article",
                "read",                 // 🔹 single record read
                [[(int)$blogId]],       // 🔹 ID array
                [
                    "fields" => [
                        "id",
                        "create_date",
                        "create_uid",
                        "write_date",
                        "write_uid",
                        "display_name",
                        "subject",
                        "body_html",
                        "site",
                        "type",
                        "technology",
                        "image_url",
                        "industry",
                        "published_on",
                        "creator_image",
                        "client",
                        "technologies",
                        "timeline",
                        "team_size"
                    ]
                ]
            ]
        ],
        "id" => 1
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 20
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        die("CURL ERROR: " . curl_error($ch));
    }

    curl_close($ch);

    $result = json_decode($response, true);

    //print_r($result);


?>

    <!-- Hero Section -->
    <section class="page-hero" style="background-image: url('assets/images/banner/img09.webp');">
        <div class="container">
            <div class="page-hero-main">
                <h1><?php echo $result['result'][0]['display_name']; ?></h1>
                <p>Stay updated with the
                    latest trends, best practices, and expert insights on CRM, ERP, and digital transformation</p>
            </div>
        </div>
    </section>

<section class="blog_details">
<div class="container">
    <div style="margin-top: 20px; text-align: center;">
                <img  src="<?php echo $result['result'][0]['image_url']; ?>" alt="Maximizing ROI with Salesforce" class="blog-featured-image">
            </div>

            <div class="blog-content">
    <?php echo html_entity_decode($result['result'][0]['body_html']); ?>
</div>
</div>

</section>

<style>
    .blog_details li{ margin-left: 19px; }
</style>


<?php

function getAllBlogs() {

    $url = "https://system.fingertipplus.com/jsonrpc";

    $db       = "Live";   // YOUR_DB
    $uid      = 639;
    $password =  "hgh7;...1dfdgii0Amm";

    $payload = [
        "jsonrpc" => "2.0",
        "method"  => "call",
        "params"  => [
            "service" => "object",
            "method"  => "execute_kw",
            "args"    => [
                $db,
                $uid,
                $password,
                "marketing.article",
                "search_read",
                 [
                    [
                        ['type', '=', 'blog'],
                        ['site', '=', 'symake']   // ✅ Added condition
                    ]
                ],
                [
                    "fields" => [
                        "id",
                        "create_date",
                        "create_uid",
                        "write_date",
                        "write_uid",
                        "display_name",
                        "subject",
                        "body_html",
                        "site",
                        "type",
                        "technology",
                        "image_url",
                        "industry",
                        "published_on",
                        "creator_image",
                        "client",
                        "technologies",
                        "timeline",
                        "team_size"
                    ],
                    "limit" => 3
                ]
            ]
        ],
        "id" => 1
    ];

    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_POST           => true,
        CURLOPT_HTTPHEADER     => ['Content-Type: application/json'],
        CURLOPT_POSTFIELDS     => json_encode($payload),
        CURLOPT_TIMEOUT        => 20
    ]);

    $response = curl_exec($ch);

    if (curl_errno($ch)) {
        echo "CURL ERROR: " . curl_error($ch);
        exit;
    }

    curl_close($ch);

    $result = json_decode($response, true);

    // Debug if needed
    // echo "<pre>"; print_r($result); exit;

    return $result['result'] ?? [];
}


$blogs = getAllBlogs();
?>
    <!-- Blog Content -->
    <section class="journal-section">
        <div class="journal-container">
            <header class="journal-header">
                <h2 class="title">Related Articles</h2>
            </header>

            <div class="journal-grid" id="journal-grid">

     <?php foreach ($blogs as $blog): ?>

                        <?php
$body = $blog['body_html'];
$plainText = strip_tags($body);

$words = explode(' ', $plainText);
$twoLineText = implode(' ', array_slice($words, 0, 10)); // ~30 words ≈ 2 lines


?>

                <article class="journal-card" data-category="<?= strtolower(str_replace(' ', '-', trim($work['technology']))) ?>">
                    <a href="blog_details.php?id=<?= htmlspecialchars($blog['id']) ?>">
                    <div class="journal-thumb">
                        <img src="<?= htmlspecialchars($blog['image_url']) ?>" alt="<?= htmlspecialchars($blog['display_name']) ?>">
                    </div>
                    <div class="journal-body">
                        <div class="journal-meta">
                            <span class="badge"><?= htmlspecialchars($blog['technology']) ?></span>
                            <span class="date"><?= date('M j, Y', strtotime($blog['write_date'])) ?></span>
                        </div>
                        <h3 class="journelTitle"><?= htmlspecialchars($blog['display_name']) ?></h3>
                        <p><?php echo $twoLineText; ?></p>
                        <div class="journal-author">
                            <div class="avatar"><img style="width: 77%;" src="data:image/png;base64,<?= $blog['creator_image']; ?>" alt="Author"></div>
                            <div class="details">
                                <p class="name"><?= htmlspecialchars($blog['write_uid'][1]) ?></p>
                                <p class="job-role">Salesforce Consultat</p>
                                <p style="display: none;" class="time">5 min read</p>

                            </div>
                        </div>
                    </div>
                </a>
                </article>

         <?php endforeach; ?>

            </div>


        </div>
    </section>

<script>
        document.addEventListener('DOMContentLoaded', () => {
            const filters = document.querySelectorAll('.filter-btn');
            const cards = document.querySelectorAll('.journal-card');

            filters.forEach(btn => {
                btn.addEventListener('click', () => {
                    // Remove active class from all
                    filters.forEach(f => f.classList.remove('active'));
                    btn.classList.add('active');

                    const filterValue = btn.getAttribute('data-filter');

                    cards.forEach(card => {
                        const category = card.getAttribute('data-category');

                        if (filterValue === 'all' || filterValue === category) {
                            card.style.display = 'flex';
                            // Animation delay for a smooth entrance
                            card.style.opacity = '0';
                            setTimeout(() => {
                                card.style.opacity = '1';
                            }, 50);
                        } else {
                            card.style.display = 'none';
                        }
                    });
                });
            });
        });
    </script>

    <!-- Newsletter Section -->
    <section class="cta-section">
        <div class="container">
            <div class="cta-content">
                <h2 class="title">Stay Updated with Our Latest Insights</h2>
                <p class="titleDesc">Subscribe to our newsletter and get expert tips, industry news, and updates
                    delivered to your inbox.
                </p>
                <div style="max-width: 500px; margin: 2rem auto; display: flex; gap: 1rem;">
                    <input type="email" placeholder="Enter your email"
                        style="flex: 1; padding: 1rem; border: 2px solid white; border-radius: var(--radius-md); font-size: 1rem;">
                    <button class="btn btn-primary-white">Subscribe</button>
                </div>
            </div>
        </div>
    </section>
<?php include __DIR__ . '/footer.php'; ?>