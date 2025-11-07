<?php
$css_path = '/assets/css/style.css';
include 'includes/header.php';
?>

<main>
    <section class="hero">
        <h1>🌾 Fresh from Farm to Table</h1>
        <p>Connect directly with local farmers and get the freshest produce delivered to your door</p>
        <div class="hero-buttons">
            <?php if (!$_SESSION['user_id']): ?>
                <a href="/register.php" class="btn btn-primary">Join as Farmer</a>
                <a href="/register.php" class="btn btn-secondary">Join as Buyer</a>
            <?php else: ?>
                <a href="/buyer/products.php" class="btn btn-primary">Browse Products</a>
            <?php endif; ?>
        </div>
    </section>

    <section style="margin-bottom: 3rem;">
        <h2 style="text-align: center; margin-bottom: 2rem; color: var(--primary);">Why Choose FarmConnect?</h2>
        <div class="products-grid">
            <div class="product-card" style="border-top: 4px solid var(--primary);">
                <div class="product-image">👨‍🌾</div>
                <div class="product-info">
                    <h3 class="product-name">For Farmers</h3>
                    <p style="color: #6b7280; font-size: 0.95rem;">Showcase your products directly to buyers without middlemen and maximize your profits.</p>
                </div>
            </div>
            <div class="product-card" style="border-top: 4px solid var(--accent);">
                <div class="product-image">🛒</div>
                <div class="product-info">
                    <h3 class="product-name">For Buyers</h3>
                    <p style="color: #6b7280; font-size: 0.95rem;">Access fresh, locally-grown produce directly from farmers with full transparency on pricing and quality.</p>
                </div>
            </div>
            <div class="product-card" style="border-top: 4px solid var(--success);">
                <div class="product-image">🤝</div>
                <div class="product-info">
                    <h3 class="product-name">Community Driven</h3>
                    <p style="color: #6b7280; font-size: 0.95rem;">Supporting local agriculture and building strong connections between producers and consumers.</p>
                </div>
            </div>
        </div>
    </section>

    <section style="background: white; padding: 2rem; border-radius: var(--radius); text-align: center;">
        <h2 style="color: var(--primary); margin-bottom: 1rem;">Get Started Today</h2>
        <p style="color: #6b7280; margin-bottom: 2rem; max-width: 600px; margin-left: auto; margin-right: auto;">
            Join thousands of farmers and buyers who are already transforming their agricultural marketplace.
        </p>
        <?php if (!$_SESSION['user_id']): ?>
            <a href="/register.php" class="btn btn-primary">Create Account</a>
        <?php endif; ?>
    </section>
</main>

<?php include 'includes/footer.php'; ?>
