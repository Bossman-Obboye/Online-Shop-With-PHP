<?php
// =============================================
// dashboard.php — User Dashboard (Protected)
// =============================================
require_once 'includes/auth.php';
require_once 'config/db.php';

// Fetch user data
$stmt = $conn->prepare("SELECT full_name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

// Fetch product count
$prod_count = $conn->query("SELECT COUNT(*) as total FROM products")->fetch_assoc()['total'];

// Fetch user count (for demo)
$user_count = $conn->query("SELECT COUNT(*) as total FROM users")->fetch_assoc()['total'];

$page_title = 'Dashboard';
require_once 'includes/header.php';
?>

<div class="main-content" style="padding-top: 90px;">
    <div class="container">

        <!-- Dashboard Hero Welcome Card -->
        <div class="dashboard-hero" data-aos="fade-down">
            <div class="position-relative z-1">
                <div class="user-avatar">
                    <?= strtoupper(substr(htmlspecialchars($user['full_name']), 0, 1)) ?>
                </div>
                <h2 class="fw-800 mb-1">Welcome back, <?= htmlspecialchars($user['full_name']) ?>! 👋</h2>
                <p class="mb-3 opacity-75">
                    <i class="fas fa-envelope me-1"></i><?= htmlspecialchars($user['email']) ?>
                    &nbsp;|&nbsp;
                    <i class="fas fa-calendar me-1"></i>Joined <?= date('M d, Y', strtotime($user['created_at'])) ?>
                </p>
                <div class="d-flex gap-3 flex-wrap">
                    <a href="products.php" class="btn-hero-primary" style="font-size:14px;padding:10px 22px;">
                        <i class="fas fa-box me-2"></i>Browse Products
                    </a>
                    <a href="profile.php" class="btn-hero-secondary" style="font-size:14px;padding:10px 22px;">
                        <i class="fas fa-user me-2"></i>Edit Profile
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Row -->
        <div class="row g-4 mb-5">

            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                <div class="stat-card">
                    <div class="stat-icon fi-blue">
                        <i class="fas fa-box"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $prod_count ?></h3>
                        <p>Products Available</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                <div class="stat-card">
                    <div class="stat-icon fi-cyan">
                        <i class="fas fa-users"></i>
                    </div>
                    <div class="stat-info">
                        <h3><?= $user_count ?></h3>
                        <p>Registered Users</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                <div class="stat-card">
                    <div class="stat-icon fi-green">
                        <i class="fas fa-shield-alt"></i>
                    </div>
                    <div class="stat-info">
                        <h3>100%</h3>
                        <p>Data Security</p>
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                <div class="stat-card">
                    <div class="stat-icon" style="background:rgba(239,68,68,0.15);color:#ef4444;">
                        <i class="fas fa-heart"></i>
                    </div>
                    <div class="stat-info">
                        <h3>Active</h3>
                        <p>Account Status</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="row g-4">
            <div class="col-12">
                <h4 class="fw-700 mb-3" data-aos="fade-right">
                    <i class="fas fa-bolt text-primary me-2"></i>Quick Actions
                </h4>
            </div>

            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="0">
                <a href="products.php" class="text-decoration-none">
                    <div class="feature-card text-center">
                        <div class="feature-icon fi-blue mx-auto">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <h5>Browse Products</h5>
                        <p>Explore our product catalog</p>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="100">
                <a href="profile.php" class="text-decoration-none">
                    <div class="feature-card text-center">
                        <div class="feature-icon fi-cyan mx-auto">
                            <i class="fas fa-user-edit"></i>
                        </div>
                        <h5>Edit Profile</h5>
                        <p>Update your account info</p>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="200">
                <a href="change_password.php" class="text-decoration-none">
                    <div class="feature-card text-center">
                        <div class="feature-icon fi-green mx-auto">
                            <i class="fas fa-key"></i>
                        </div>
                        <h5>Change Password</h5>
                        <p>Keep your account secure</p>
                    </div>
                </a>
            </div>

            <div class="col-sm-6 col-md-3" data-aos="zoom-in" data-aos-delay="300">
                <a href="logout.php" class="text-decoration-none">
                    <div class="feature-card text-center">
                        <div class="feature-icon mx-auto" style="background:rgba(239,68,68,0.12);color:#ef4444;">
                            <i class="fas fa-sign-out-alt"></i>
                        </div>
                        <h5>Sign Out</h5>
                        <p>Safely log out of your account</p>
                    </div>
                </a>
            </div>
        </div>

    </div>
</div>

<!-- Footer -->
<footer class="site-footer mt-5">
    <div class="container">
        <hr class="footer-divider">
        <div class="footer-bottom text-center">
            &copy; <?= date('Y') ?> ShopVault — Takoradi Technical University | Dept. of Computer Science
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="/online-shop/assets/js/script.js"></script>
</body>
</html>
