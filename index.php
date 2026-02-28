<?php
// =============================================
// index.php — Landing Page
// =============================================
session_start();

$page_title = 'Welcome';
require_once 'config/db.php';

// Fetch 3 demo products for preview
$products = [];
$res = $conn->query("SELECT * FROM products LIMIT 3");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
}

require_once 'includes/header.php';
?>

<!-- ==================== HERO ==================== -->
<section class="hero-section" id="home">
    <div class="hero-bg"></div>
    <div class="hero-overlay"></div>

    <!-- Floating Tech Icons -->
    <div class="floating-icons" style="position:absolute;inset:0;pointer-events:none;">
        <div class="float-icon"><i class="fas fa-shopping-cart"></i></div>
        <div class="float-icon"><i class="fas fa-shield-alt"></i></div>
        <div class="float-icon"><i class="fas fa-bolt"></i></div>
        <div class="float-icon"><i class="fas fa-star"></i></div>
        <div class="float-icon"><i class="fas fa-tag"></i></div>
        <div class="float-icon"><i class="fas fa-credit-card"></i></div>
    </div>

    <div class="container hero-content py-5">
        <div class="row align-items-center min-vh-100 py-5">
            <div class="col-lg-7" data-aos="fade-right">
                <div class="hero-badge">
                    <i class="fas fa-star" style="color:#fbbf24;"></i>
                    Secure Online Shopping Platform
                </div>
                <h1 class="hero-title">
                    Shop Smarter.<br>
                    <span class="gradient-word">Stay Secure.</span><br>
                    Live Better.
                </h1>
                <p class="hero-subtitle">
                    Experience a premium, secure, and lightning-fast online shopping experience. 
                    Your privacy and satisfaction are our top priorities.
                </p>
                <div class="hero-cta-group">
                    <?php if (isset($_SESSION['user_id'])): ?>
                        <a href="dashboard.php" class="btn-hero-primary">
                            <i class="fas fa-th-large"></i> Go to Dashboard
                        </a>
                        <a href="products.php" class="btn-hero-secondary">
                            <i class="fas fa-box"></i> Browse Products
                        </a>
                    <?php else: ?>
                        <a href="register.php" class="btn-hero-primary">
                            <i class="fas fa-rocket"></i> Get Started Free
                        </a>
                        <a href="login.php" class="btn-hero-secondary">
                            <i class="fas fa-sign-in-alt"></i> Sign In
                        </a>
                    <?php endif; ?>
                </div>
            </div>

            <div class="col-lg-5 d-none d-lg-flex justify-content-end" data-aos="fade-left" data-aos-delay="200">
                <div style="position:relative;width:380px;height:380px;">
                    <div style="position:absolute;inset:0;background:rgba(255,255,255,0.1);border-radius:30px;backdrop-filter:blur(20px);border:1px solid rgba(255,255,255,0.2);display:flex;flex-direction:column;align-items:center;justify-content:center;gap:20px;padding:30px;">
                        <div style="width:80px;height:80px;background:white;border-radius:24px;display:flex;align-items:center;justify-content:center;font-size:36px;box-shadow:0 10px 30px rgba(0,0,0,0.3);">🛍️</div>
                        <div style="text-align:center;color:white;">
                            <div style="font-size:2rem;font-weight:800;">ShopVault</div>
                            <div style="opacity:.8;font-size:.9rem;">Your trusted marketplace</div>
                        </div>
                        <div style="display:flex;gap:16px;">
                            <div style="text-align:center;color:white;">
                                <div style="font-weight:800;font-size:1.5rem;">6+</div>
                                <div style="opacity:.7;font-size:.75rem;">Products</div>
                            </div>
                            <div style="width:1px;background:rgba(255,255,255,0.3);"></div>
                            <div style="text-align:center;color:white;">
                                <div style="font-weight:800;font-size:1.5rem;">100%</div>
                                <div style="opacity:.7;font-size:.75rem;">Secure</div>
                            </div>
                            <div style="width:1px;background:rgba(255,255,255,0.3);"></div>
                            <div style="text-align:center;color:white;">
                                <div style="font-weight:800;font-size:1.5rem;">24/7</div>
                                <div style="opacity:.7;font-size:.75rem;">Support</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="scroll-indicator">
        <i class="fas fa-chevron-down"></i>
        <span>Scroll Down</span>
    </div>
</section>

<!-- ==================== FEATURES ==================== -->
<section class="section-pad" id="features" style="background:var(--surface2);">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-7" data-aos="fade-up">
                <div class="section-badge">
                    <i class="fas fa-bolt"></i> Features
                </div>
                <h2 class="section-title">Why Choose ShopVault?</h2>
                <p class="section-subtitle mx-auto">
                    Built with cutting-edge security and a seamless user experience in mind.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                <div class="feature-card h-100">
                    <div class="feature-icon fi-blue">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <h5>Bank-Level Security</h5>
                    <p>Your data is protected with bcrypt password hashing, CSRF protection, and prepared SQL statements — no compromises.</p>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="150">
                <div class="feature-card h-100">
                    <div class="feature-icon fi-cyan">
                        <i class="fas fa-bolt"></i>
                    </div>
                    <h5>Lightning Fast</h5>
                    <p>Optimized queries, clean code, and a modern UI built for speed. Browse and shop without frustrating delays.</p>
                </div>
            </div>

            <div class="col-md-4" data-aos="fade-up" data-aos-delay="300">
                <div class="feature-card h-100">
                    <div class="feature-icon fi-green">
                        <i class="fas fa-user-cog"></i>
                    </div>
                    <h5>Full Account Control</h5>
                    <p>Manage your profile, update credentials, and control your account — all from your personal secure dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== PRODUCT PREVIEW ==================== -->
<section class="section-pad" id="products">
    <div class="container">
        <div class="row justify-content-center text-center mb-5">
            <div class="col-lg-6" data-aos="fade-up">
                <div class="section-badge">
                    <i class="fas fa-box"></i> Products
                </div>
                <h2 class="section-title">Featured Products</h2>
                <p class="section-subtitle mx-auto">
                    Discover our curated selection of premium tech products.
                </p>
            </div>
        </div>

        <div class="row g-4">
            <?php foreach ($products as $i => $p): ?>
            <div class="col-md-4" data-aos="zoom-in" data-aos-delay="<?= $i * 120 ?>">
                <div class="product-card">
                    <div class="product-img-wrap">
                        <img src="<?= htmlspecialchars($p['image']) ?>" alt="<?= htmlspecialchars($p['name']) ?>">
                        <div class="product-overlay">
                            <a href="<?= isset($_SESSION['user_id']) ? 'products.php' : 'login.php' ?>" 
                               style="color:white;font-weight:700;font-size:14px;text-decoration:none;">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                        </div>
                    </div>
                    <div class="product-body">
                        <div class="product-name"><?= htmlspecialchars($p['name']) ?></div>
                        <div class="product-desc"><?= htmlspecialchars(substr($p['description'], 0, 90)) ?>...</div>
                        <div class="d-flex align-items-center justify-content-between">
                            <div class="product-price">$<?= number_format($p['price'], 2) ?></div>
                            <a href="<?= isset($_SESSION['user_id']) ? 'products.php' : 'login.php' ?>" 
                               class="btn btn-primary btn-sm rounded-pill px-3">
                                <i class="fas fa-shopping-cart me-1"></i>Shop
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

        <div class="text-center mt-5" data-aos="fade-up">
            <a href="<?= isset($_SESSION['user_id']) ? 'products.php' : 'register.php' ?>" 
               class="btn btn-primary btn-lg px-5 rounded-pill">
                <i class="fas fa-th-large me-2"></i>
                <?= isset($_SESSION['user_id']) ? 'View All Products' : 'Join to See All Products' ?>
            </a>
        </div>
    </div>
</section>

<!-- ==================== STATS SECTION ==================== -->
<section class="section-pad" style="background:var(--surface2);">
    <div class="container">
        <div class="row g-4 text-center">
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="0">
                <div class="p-3">
                    <div style="font-size:3rem;font-weight:800;" class="text-gradient">6+</div>
                    <div class="text-custom-muted fw-500 mt-1">Products Listed</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <div class="p-3">
                    <div style="font-size:3rem;font-weight:800;" class="text-gradient">100%</div>
                    <div class="text-custom-muted fw-500 mt-1">Secure & Encrypted</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <div class="p-3">
                    <div style="font-size:3rem;font-weight:800;" class="text-gradient">24/7</div>
                    <div class="text-custom-muted fw-500 mt-1">Support Available</div>
                </div>
            </div>
            <div class="col-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <div class="p-3">
                    <div style="font-size:3rem;font-weight:800;" class="text-gradient">PHP 8</div>
                    <div class="text-custom-muted fw-500 mt-1">Powered Backend</div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- ==================== FOOTER ==================== -->
<footer class="site-footer">
    <div class="container">
        <div class="row g-4">
            <div class="col-md-4" data-aos="fade-right">
                <div class="footer-brand">Shop<span>Vault</span></div>
                <p class="footer-desc">A secure, modern PHP-based e-commerce account system. Built with passion and precision.</p>
                <div class="social-icons mt-3">
                    <a href="#" class="social-icon"><i class="fab fa-github"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-linkedin"></i></a>
                    <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
                </div>
            </div>
            <div class="col-md-2 offset-md-1" data-aos="fade-up" data-aos-delay="100">
                <div class="footer-heading">Navigation</div>
                <ul class="footer-links">
                    <li><a href="index.php">Home</a></li>
                    <li><a href="#features">Features</a></li>
                    <li><a href="#products">Products</a></li>
                </ul>
            </div>
            <div class="col-md-2" data-aos="fade-up" data-aos-delay="200">
                <div class="footer-heading">Account</div>
                <ul class="footer-links">
                    <li><a href="login.php">Sign In</a></li>
                    <li><a href="register.php">Register</a></li>
                    <?php if (isset($_SESSION['user_id'])): ?>
                    <li><a href="dashboard.php">Dashboard</a></li>
                    <?php endif; ?>
                </ul>
            </div>
            <div class="col-md-3" data-aos="fade-left" data-aos-delay="300">
                <div class="footer-heading">Institution</div>
                <ul class="footer-links">
                    <li><a href="#">Takoradi Technical University</a></li>
                    <li><a href="#">Dept. of Computer Science</a></li>
                    <li><a href="#">Mid-Semester Project</a></li>
                </ul>
            </div>
        </div>

        <hr class="footer-divider">

        <div class="row footer-bottom align-items-center">
            <div class="col-md-6">
                &copy; <?= date('Y') ?> ShopVault — Takoradi Technical University, Dept. of Computer Science
            </div>
            <div class="col-md-6 text-md-end">
                Built with <i class="fas fa-heart text-danger"></i> using PHP 8 &amp; Bootstrap 5
            </div>
        </div>
    </div>
</footer>

<!-- ==================== SCRIPTS ==================== -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="/online-shop/assets/js/script.js"></script>
</body>
</html>
