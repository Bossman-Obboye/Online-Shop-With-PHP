<?php
// =============================================
// includes/header.php — Reusable HTML Header
// =============================================

// Determine current page for active nav
$current_page = basename($_SERVER['PHP_SELF']);
$is_logged_in = isset($_SESSION['user_id']);
$user_name = $is_logged_in ? htmlspecialchars($_SESSION['user_name']) : '';
?>
<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($page_title) ? htmlspecialchars($page_title) . ' — ' : '' ?>ShopVault</title>

    <!-- Bootstrap 5 -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <!-- FontAwesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <!-- AOS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="/online-shop/assets/css/style.css">
</head>
<body>

<!-- Page Loading Spinner -->
<div id="page-loader">
    <div class="loader-ring">
        <div></div><div></div><div></div><div></div>
    </div>
</div>

<!-- ==================== NAVBAR ==================== -->
<nav class="navbar navbar-expand-lg fixed-top" id="mainNavbar">
    <div class="container">
        <!-- Brand -->
        <a class="navbar-brand d-flex align-items-center gap-2" href="/online-shop/index.php">
            <div class="brand-icon">
                <i class="fas fa-shopping-bag"></i>
            </div>
            <span class="brand-text">Shop<span class="brand-accent">Vault</span></span>
        </a>

        <!-- Mobile Toggle -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="toggler-icon">
                <span></span><span></span><span></span>
            </span>
        </button>

        <!-- Nav Links -->
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav ms-auto align-items-lg-center gap-lg-1">
                <li class="nav-item">
                    <a class="nav-link nav-animate <?= $current_page === 'index.php' ? 'active' : '' ?>" href="/online-shop/index.php">
                        <i class="fas fa-home me-1"></i>Home
                    </a>
                </li>

                <?php if ($is_logged_in): ?>
                <li class="nav-item">
                    <a class="nav-link nav-animate <?= $current_page === 'dashboard.php' ? 'active' : '' ?>" href="/online-shop/dashboard.php">
                        <i class="fas fa-th-large me-1"></i>Dashboard
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link nav-animate <?= $current_page === 'products.php' ? 'active' : '' ?>" href="/online-shop/products.php">
                        <i class="fas fa-box me-1"></i>Products
                    </a>
                </li>

                <!-- User Dropdown -->
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle d-flex align-items-center gap-2" href="#" id="userDropdown" data-bs-toggle="dropdown">
                        <div class="user-avatar-sm">
                            <?= strtoupper(substr($_SESSION['user_name'], 0, 1)) ?>
                        </div>
                        <span><?= $user_name ?></span>
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end animated-dropdown">
                        <li>
                            <a class="dropdown-item" href="/online-shop/profile.php">
                                <i class="fas fa-user me-2 text-primary"></i>My Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item" href="/online-shop/change_password.php">
                                <i class="fas fa-lock me-2 text-warning"></i>Change Password
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <a class="dropdown-item text-danger" href="/online-shop/logout.php">
                                <i class="fas fa-sign-out-alt me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </li>

                <?php else: ?>
                <li class="nav-item">
                    <a class="nav-link nav-animate <?= $current_page === 'login.php' ? 'active' : '' ?>" href="/online-shop/login.php">
                        <i class="fas fa-sign-in-alt me-1"></i>Login
                    </a>
                </li>
                <li class="nav-item">
                    <a class="btn btn-primary btn-nav-cta ms-lg-2 <?= $current_page === 'register.php' ? 'active' : '' ?>" href="/online-shop/register.php">
                        <i class="fas fa-user-plus me-1"></i>Register
                    </a>
                </li>
                <?php endif; ?>

                <!-- Dark Mode Toggle -->
                <li class="nav-item ms-lg-2">
                    <button class="btn dark-toggle" id="darkToggle" title="Toggle Dark Mode">
                        <span class="toggle-track">
                            <span class="toggle-thumb">
                                <i class="fas fa-sun light-icon"></i>
                                <i class="fas fa-moon dark-icon"></i>
                            </span>
                        </span>
                    </button>
                </li>
            </ul>
        </div>
    </div>
</nav>

<!-- Flash Messages -->
<?php if (isset($_SESSION['flash_success']) || isset($_SESSION['flash_error'])): ?>
<div class="flash-container" id="flashContainer">
    <?php if (isset($_SESSION['flash_success'])): ?>
    <div class="flash-msg flash-success">
        <i class="fas fa-check-circle me-2"></i>
        <?= htmlspecialchars($_SESSION['flash_success']) ?>
        <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <?php unset($_SESSION['flash_success']); ?>
    <?php endif; ?>

    <?php if (isset($_SESSION['flash_error'])): ?>
    <div class="flash-msg flash-error">
        <i class="fas fa-exclamation-circle me-2"></i>
        <?= htmlspecialchars($_SESSION['flash_error']) ?>
        <button class="flash-close" onclick="this.parentElement.remove()"><i class="fas fa-times"></i></button>
    </div>
    <?php unset($_SESSION['flash_error']); ?>
    <?php endif; ?>
</div>
<?php endif; ?>
