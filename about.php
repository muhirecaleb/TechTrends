<?php
/**
 * Frontend About Page
 * TechTrends Ltd - Kigali City
 */

require_once __DIR__ . '/includes/header.php';
?>

<!-- Hero Section -->
<section class="hero-simple">
    <div class="container">
        <h1>About TechTrends</h1>
        <p>Your trusted partner for premium enterprise and consumer electronics in Rwanda.</p>
    </div>
</section>

<!-- Our Story -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 64px; align-items: center;">
            <div>
                <h2 class="section-title" style="margin-bottom: 24px;">Our Story</h2>
                <p style="margin-bottom: 16px;">Founded in Kigali City, TechTrends Ltd has grown into Rwanda's premier technology provider. We started with a simple vision: to bridge the technology gap by delivering original, durable electronics directly into the hands of local businesses and gadget enthusiasts.</p>
                <p>Today, we specialize in supplying high-end laptops, enterprise-grade networking gears, high-definition smart wearables, audio setups, and consumer smartphones. We are driven by a commitment to reliability, quality assurance, and excellent customer relationship management.</p>
            </div>
            <div>
                <img src="https://images.unsplash.com/photo-1556761175-5973dc0f32b7?auto=format&fit=crop&w=800&q=80" alt="TechTrends Office" style="width: 100%; border-radius: var(--radius); box-shadow: var(--shadow-md);">
            </div>
        </div>
    </div>
</section>

<!-- Stats -->
<section class="section section-light" style="padding: 48px 0;">
    <div class="container">
        <div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 32px; text-align: center;">
            <div>
                <div style="font-size: 36px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">5+</div>
                <div style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Years Experience</div>
            </div>
            <div>
                <div style="font-size: 36px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">10k+</div>
                <div style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Happy Clients</div>
            </div>
            <div>
                <div style="font-size: 36px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">100%</div>
                <div style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Genuine Products</div>
            </div>
            <div>
                <div style="font-size: 36px; font-weight: 800; color: var(--primary); margin-bottom: 8px;">24/7</div>
                <div style="font-size: 14px; color: var(--text-muted); font-weight: 500;">Customer Support</div>
            </div>
        </div>
    </div>
</section>

<!-- Mission & Vision -->
<section class="section">
    <div class="container">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 32px;">
            <div style="padding: 48px; background: var(--bg-light); border: 1px solid var(--border-light); border-radius: var(--radius);">
                <div style="font-size: 32px; margin-bottom: 16px;">🎯</div>
                <h3 style="font-size: 20px; font-weight: 700; color: var(--primary); margin-bottom: 16px;">Our Mission</h3>
                <p style="color: var(--text-main);">To empower Rwanda's digital transition by providing world-class, premium electronic devices with top-tier local technical warranties and unmatched customer support.</p>
            </div>
            <div style="padding: 48px; background: var(--bg-light); border: 1px solid var(--border-light); border-radius: var(--radius);">
                <div style="font-size: 32px; margin-bottom: 16px;">👁️</div>
                <h3 style="font-size: 20px; font-weight: 700; color: var(--primary); margin-bottom: 16px;">Our Vision</h3>
                <p style="color: var(--text-main);">To be the leading and most trusted smart gadget hub in East Africa, recognized for quality authenticity and user-friendly tech access.</p>
            </div>
        </div>
    </div>
</section>

<!-- Location -->
<section id="location" class="section section-light">
    <div class="container">
        <div style="max-width: 600px; margin: 0 auto 48px; text-align: center;">
            <h2 class="section-title center" style="margin-bottom: 16px;">Visit Our Experience Center</h2>
            <p>We are conveniently located at Kigali Heights, Floor 3. Come over to experience and test-drive our devices first-hand.</p>
        </div>
        
        <div style="background: var(--bg-white); padding: 16px; border-radius: var(--radius); border: 1px solid var(--border-light); box-shadow: var(--shadow-sm);">
            <div style="width: 100%; height: 450px; border-radius: 4px; overflow: hidden; background: #e5e7eb;">
                <iframe 
                    width="100%" 
                    height="100%" 
                    style="border:0;" 
                    loading="lazy" 
                    allowfullscreen 
                    referrerpolicy="no-referrer-when-downgrade"
                    src="https://maps.google.com/maps?q=Kigali%20Heights,%20KG%207%20Ave,%20Kigali,%20Rwanda&t=&z=16&ie=UTF8&iwloc=&output=embed">
                </iframe>
            </div>
        </div>
    </div>
</section>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
