<?php
/**
 * Frontend Home Page
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
require_once __DIR__ . '/config/db.php';
?>

<!-- Modern Hero Section -->
<section class="hero">
    <div class="container">
        <div class="hero-grid">
            <div class="hero-content">
                <h1>Elevate Your Work and Lifestyle.</h1>
                <p>TechTrends delivers industry-leading electronic gadgets and enterprise tech directly to you in Kigali. Experience authentic hardware and uncompromising quality.</p>
                <div class="hero-actions">
                    <a href="products.php" class="btn btn-primary">Shop Collection</a>
                    <a href="about.php" class="btn btn-outline">Our Story</a>
                </div>
            </div>
            <div class="hero-image-wrapper">
                <img src="https://images.unsplash.com/photo-1517336714731-489689fd1ca8?auto=format&fit=crop&w=800&q=80" alt="Premium Laptops and Gadgets" class="hero-image">
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us Section -->
<section class="section section-light">
    <div class="container">
        <h2 class="section-title center">Why Trust TechTrends?</h2>
        <div class="features-grid">
            <div class="feature-card">
                <div class="feature-icon">🏅</div>
                <h3>Authorized Retailer</h3>
                <p>We supply 100% genuine products sourced directly from manufacturers like Apple, Samsung, and HP with full warranty.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">⚡</div>
                <h3>Same-Day Delivery</h3>
                <p>Order before 2 PM and get your electronics delivered across Kigali City within the same day safely.</p>
            </div>
            <div class="feature-card">
                <div class="feature-icon">💼</div>
                <h3>Enterprise Support</h3>
                <p>Dedicated B2B accounts, technical setup, and after-sales maintenance for businesses and offices.</p>
            </div>
        </div>
    </div>
</section>

<!-- Featured Products Section -->
<section class="section">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-bottom: 48px;">
            <h2 class="section-title" style="margin-bottom: 0;">Featured Hardware</h2>
            <a href="products.php" class="btn btn-outline">View All</a>
        </div>
        
        <?php
        try {
            $stmt = $conn->prepare("SELECT * FROM `products` ORDER BY `id` DESC LIMIT 4");
            $stmt->execute();
            $featured_products = $stmt->fetchAll();
            
            if (count($featured_products) > 0):
        ?>
                <div class="product-grid">
                    <?php foreach ($featured_products as $product): ?>
                        <div class="product-card">
                            <img src="<?php echo escape_output($product['image']); ?>" alt="<?php echo escape_output($product['name']); ?>" class="product-image">
                            <div class="product-content">
                                <span class="product-category"><?php echo escape_output($product['category']); ?></span>
                                <h3 class="product-title"><?php echo escape_output($product['name']); ?></h3>
                                <p class="product-desc"><?php echo (strlen($product['description']) > 80) ? substr(escape_output($product['description']), 0, 80) . '...' : escape_output($product['description']); ?></p>
                                <div class="product-footer">
                                    <span class="product-price">$<?php echo number_format($product['price'], 2); ?></span>
                                </div>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
        <?php
            else:
        ?>
                <div class="product-grid">
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1611186871348-b1ce696e52c9?auto=format&fit=crop&w=600&q=80" alt="MacBook Pro" class="product-image">
                        <div class="product-content">
                            <span class="product-category">Laptops</span>
                            <h3 class="product-title">MacBook Pro 16" (M3 Max)</h3>
                            <p class="product-desc">Mind-blowing performance with the M3 Max chip. Perfect for intense workflows.</p>
                            <div class="product-footer">
                                <span class="product-price">$3,499.00</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1544244015-0df4b3ffc6b0?auto=format&fit=crop&w=600&q=80" alt="iPad Pro" class="product-image">
                        <div class="product-content">
                            <span class="product-category">Tablets</span>
                            <h3 class="product-title">iPad Pro 13"</h3>
                            <p class="product-desc">Incredibly thin and light, featuring the breakthrough Apple M4 chip.</p>
                            <div class="product-footer">
                                <span class="product-price">$1,299.00</span>
                            </div>
                        </div>
                    </div>

                    <div class="product-card">
                        <img src="https://images.unsplash.com/photo-1505740420928-5e560c06d30e?auto=format&fit=crop&w=600&q=80" alt="Sony Headphones" class="product-image">
                        <div class="product-content">
                            <span class="product-category">Audio</span>
                            <h3 class="product-title">Sony WH-1000XM5</h3>
                            <p class="product-desc">Industry-leading noise cancellation and premium comfort.</p>
                            <div class="product-footer">
                                <span class="product-price">$399.00</span>
                            </div>
                        </div>
                    </div>
                </div>
        <?php
            endif;
        } catch (PDOException $e) {
            echo "<div class='alert alert-danger'>Error loading products.</div>";
        }
        ?>
    </div>
</section>

<!-- Testimonials Section -->
<section class="section section-light">
    <div class="container">
        <h2 class="section-title center">Client Testimonials</h2>
        <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 32px; margin-top: 48px;">
            <div style="background: var(--bg-white); padding: 32px; border-radius: var(--radius); border: 1px solid var(--border-light);">
                <p style="color: var(--text-main); font-style: italic; margin-bottom: 24px;">"TechTrends supplied our entire design agency with the latest MacBook Pros. Their enterprise service in Kigali is unmatched."</p>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background-color: var(--border-light); overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1472099645785-5658abf4ff4e?auto=format&fit=crop&w=100&q=80" alt="Client" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div>
                        <h4 style="font-size: 15px; color: var(--primary);">David M.</h4>
                        <span style="font-size: 13px; color: var(--text-muted);">Creative Director</span>
                    </div>
                </div>
            </div>

            <div style="background: var(--bg-white); padding: 32px; border-radius: var(--radius); border: 1px solid var(--border-light);">
                <p style="color: var(--text-main); font-style: italic; margin-bottom: 24px;">"I bought an iPad Pro from them. Excellent customer service and they helped me set it up in their store at Kigali Heights."</p>
                <div style="display: flex; align-items: center; gap: 16px;">
                    <div style="width: 48px; height: 48px; border-radius: 50%; background-color: var(--border-light); overflow: hidden;">
                        <img src="https://images.unsplash.com/photo-1438761681033-6461ffad8d80?auto=format&fit=crop&w=100&q=80" alt="Client" style="width: 100%; height: 100%; object-fit: cover;">
                    </div>
                    <div>
                        <h4 style="font-size: 15px; color: var(--primary);">Sarah U.</h4>
                        <span style="font-size: 13px; color: var(--text-muted);">Freelancer</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
