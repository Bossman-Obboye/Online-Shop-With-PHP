<?php
// =============================================
// products.php — Products Page (Protected)
// =============================================
require_once 'includes/auth.php';
require_once 'config/db.php';

// Fetch all products
$products = [];
$res = $conn->query("SELECT * FROM products ORDER BY id ASC");
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $products[] = $row;
    }
}

$page_title = 'Products';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative z-1">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">Dashboard</a></li>
                <li class="breadcrumb-item active" style="color:white;">Products</li>
            </ol>
        </nav>
        <h1 data-aos="fade-right">
            <i class="fas fa-box me-3"></i>Our Products
        </h1>
        <p class="lead opacity-85" data-aos="fade-right" data-aos-delay="100">
            Explore our curated collection of premium tech products
        </p>
    </div>
</div>

<!-- Products Grid -->
<div class="main-content">
    <div class="container">

        <!-- Filter Bar (visual only) -->
        <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3" data-aos="fade-up">
            <div>
                <span class="text-custom-muted">Showing <strong class="text-custom"><?= count($products) ?></strong> products</span>
            </div>
            <div class="d-flex gap-2">
                <span class="badge" style="background:var(--primary);color:white;border-radius:50px;padding:8px 16px;font-size:13px;">
                    <i class="fas fa-th me-1"></i>All Products
                </span>
            </div>
        </div>

        <!-- Products Grid -->
        <div class="row g-4">
            <?php foreach ($products as $i => $product): ?>
            <div class="col-sm-6 col-lg-4" data-aos="fade-up" data-aos-delay="<?= ($i % 3) * 100 ?>">
                <div class="product-card">
                    <!-- Image -->
                    <div class="product-img-wrap">
                        <img src="<?= htmlspecialchars($product['image']) ?>"
                             alt="<?= htmlspecialchars($product['name']) ?>"
                             loading="lazy">
                        <div class="product-overlay">
                            <div style="color:white;text-align:center;">
                                <div style="font-size:2rem;margin-bottom:6px;">🛍️</div>
                                <div style="font-weight:700;">View Details</div>
                            </div>
                        </div>
                        <!-- Badge -->
                        <div style="position:absolute;top:12px;left:12px;">
                            <span class="badge" style="background:linear-gradient(135deg,var(--primary),var(--accent));color:white;border-radius:50px;padding:6px 12px;font-size:11px;">
                                In Stock
                            </span>
                        </div>
                    </div>

                    <!-- Body -->
                    <div class="product-body">
                        <div class="product-name"><?= htmlspecialchars($product['name']) ?></div>

                        <!-- Star Rating (decorative) -->
                        <div style="color:#f59e0b;font-size:12px;margin-bottom:8px;">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star-half-alt"></i>
                            <span style="color:var(--text-muted);margin-left:4px;font-size:11px;">(4.5)</span>
                        </div>

                        <div class="product-desc"><?= htmlspecialchars($product['description']) ?></div>

                        <div class="d-flex align-items-center justify-content-between mt-auto">
                            <div class="product-price">$<?= number_format($product['price'], 2) ?></div>
                            <button class="btn btn-primary btn-sm rounded-pill px-3" 
                                    onclick="addToCart(this)" 
                                    data-name="<?= htmlspecialchars($product['name']) ?>">
                                <i class="fas fa-cart-plus me-1"></i>Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>

    </div>
</div>

<!-- Toast for Cart (Decorative) -->
<div id="cartToast" style="position:fixed;bottom:30px;right:30px;z-index:1060;display:none;">
    <div style="background:var(--surface);border:1px solid var(--border);border-radius:12px;padding:16px 22px;box-shadow:var(--shadow-lg);display:flex;align-items:center;gap:12px;animation:slideInRight 0.4s ease;">
        <div style="width:40px;height:40px;background:linear-gradient(135deg,var(--primary),var(--accent));border-radius:50%;display:flex;align-items:center;justify-content:center;color:white;">
            <i class="fas fa-check"></i>
        </div>
        <div>
            <div id="cartToastMsg" style="font-weight:600;font-size:14px;"></div>
            <div style="color:var(--text-muted);font-size:12px;">Added to cart!</div>
        </div>
    </div>
</div>

<!-- Footer -->
<footer class="site-footer mt-5">
    <div class="container">
        <hr class="footer-divider">
        <div class="footer-bottom text-center">
            &copy; <?= date('Y') ?> ShopVault — Takoradi Technical University
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="/online-shop/assets/js/script.js"></script>
<script>
function addToCart(btn) {
    const name = btn.dataset.name;
    const toast = document.getElementById('cartToast');
    document.getElementById('cartToastMsg').textContent = name;

    // Button animation
    btn.innerHTML = '<i class="fas fa-check me-1"></i>Added!';
    btn.style.background = '#10b981';
    setTimeout(() => {
        btn.innerHTML = '<i class="fas fa-cart-plus me-1"></i>Add to Cart';
        btn.style.background = '';
    }, 2000);

    // Show toast
    toast.style.display = 'block';
    setTimeout(() => { toast.style.display = 'none'; }, 3000);
}
</script>
</body>
</html>
