<?php
/**
 * Frontend Header Layout
 * TechTrends Ltd - Kigali City
 */

// Load helper functions
require_once __DIR__ . '/helpers.php';

// Dynamically set page titles and SEO keywords
$current_page = basename($_SERVER['PHP_SELF']);
$page_title = "TechTrends Ltd | Premium Electronic Gadgets in Kigali";
$meta_desc = "TechTrends Ltd is a leading electronic gadgets supplier in Kigali City, Rwanda. Explore our high-quality smartphones, tablets, laptops, and smart devices.";
$meta_keywords = "electronic gadgets, Kigali gadgets, tech store Rwanda, TechTrends, responsive electronics store, smartphones Kigali, smart accessories Rwanda";

if ($current_page === 'about.php') {
    $page_title = "About Us | TechTrends Ltd - Leading Gadget Provider";
    $meta_desc = "Discover TechTrends Ltd, Kigali's premier electronic gadgets shop. Learn about our vision, mission, core values, and team driving technology innovations in Rwanda.";
} elseif ($current_page === 'products.php') {
    $page_title = "Our Products | TechTrends Ltd - Quality Electronics";
    $meta_desc = "Browse through TechTrends Ltd's extensive catalog of high-end electronic gadgets, including smartwatches, laptops, audio systems, and high-tech gear with local warranties.";
} elseif ($current_page === 'contact.php') {
    $page_title = "Contact Us | TechTrends Ltd - Inquire & Visit Us";
    $meta_desc = "Contact TechTrends Ltd today for top-tier tech queries and gadget consultation. Located in Kigali City, Kigali heights. Send us a message directly.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <!-- SEO Optimization Meta Tags -->
    <title><?php echo $page_title; ?></title>
    <meta name="description" content="<?php echo $meta_desc; ?>">
    <meta name="keywords" content="<?php echo $meta_keywords; ?>">
    <meta name="author" content="TechTrends Ltd">
    <meta name="robots" content="index, follow">
    <link rel="canonical" href="http://www.yourdomain.com/<?php echo $current_page; ?>">
    
    <!-- Open Graph Metadata for Social Media SEO -->
    <meta property="og:title" content="<?php echo $page_title; ?>">
    <meta property="og:description" content="<?php echo $meta_desc; ?>">
    <meta property="og:type" content="website">
    <meta property="og:url" content="http://www.yourdomain.com/<?php echo $current_page; ?>">
    <meta property="og:site_name" content="TechTrends Ltd">
    
    <!-- Google Fonts & Stylesheet -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="css/style.css">
    
    <!-- Leaflet CSS for Backup/Interactive Map (Highly functional if Google Maps API lacks key) -->
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin=""/>
</head>
<body>

<header>
    <div class="container">
        <nav class="navbar">
            <div class="logo">
                <a href="index.php">Tech<span>Trends</span></a>
            </div>
            
            <input type="checkbox" id="nav-toggle">
            <label for="nav-toggle" class="nav-toggle-label">
                <span></span>
                <span></span>
                <span></span>
            </label>
            
            <ul class="nav-links">
                <li><a href="index.php" class="<?php echo ($current_page === 'index.php' || $current_page === '') ? 'active' : ''; ?>">Home</a></li>
                <li><a href="about.php" class="<?php echo ($current_page === 'about.php') ? 'active' : ''; ?>">About Us</a></li>
                <li><a href="products.php" class="<?php echo ($current_page === 'products.php') ? 'active' : ''; ?>">Products</a></li>
                <li><a href="contact.php" class="<?php echo ($current_page === 'contact.php') ? 'active' : ''; ?>">Contact Us</a></li>
                <?php if (is_admin_logged_in()): ?>
                    <li><a href="admin_dashboard.php">Dashboard</a></li>
                    <li><a href="logout.php" style="color: var(--danger);">Logout</a></li>
                <?php else: ?>
                    <li><a href="login.php" class="<?php echo ($current_page === 'login.php') ? 'active' : ''; ?>">Admin Login</a></li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>
</header>

<main class="main-content">
    <div class="container" style="margin-top: 30px;">
        <?php display_flash_message(); ?>
    </div>
