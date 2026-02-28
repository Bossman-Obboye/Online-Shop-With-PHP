<?php
// =============================================
// profile.php — Profile Update (Protected)
// =============================================
require_once 'includes/auth.php';
require_once 'config/db.php';

$errors = [];
$success = false;

// Fetch current user data
$stmt = $conn->prepare("SELECT full_name, email, created_at FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');

    // Validation
    if (empty($full_name)) {
        $errors['full_name'] = 'Full name is required.';
    } elseif (strlen($full_name) < 2) {
        $errors['full_name'] = 'Name must be at least 2 characters.';
    }

    if (empty($email)) {
        $errors['email'] = 'Email address is required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Please enter a valid email address.';
    }

    // Check for duplicate email (excluding current user)
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ? AND id != ?");
        $stmt->bind_param('si', $email, $_SESSION['user_id']);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors['email'] = 'This email is already in use by another account.';
        }
        $stmt->close();
    }

    // Update
    if (empty($errors)) {
        $stmt = $conn->prepare("UPDATE users SET full_name = ?, email = ? WHERE id = ?");
        $stmt->bind_param('ssi', $full_name, $email, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $_SESSION['user_name'] = $full_name;
            $_SESSION['user_email'] = $email;
            $user['full_name'] = $full_name;
            $user['email']     = $email;
            $_SESSION['flash_success'] = 'Profile updated successfully!';
            header('Location: /online-shop/profile.php');
            exit();
        } else {
            $errors['general'] = 'Update failed. Please try again.';
        }
        $stmt->close();
    }
}

$page_title = 'My Profile';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative z-1">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">Dashboard</a></li>
                <li class="breadcrumb-item active" style="color:white;">My Profile</li>
            </ol>
        </nav>
        <h1 data-aos="fade-right">
            <i class="fas fa-user me-3"></i>My Profile
        </h1>
        <p class="opacity-85" data-aos="fade-right" data-aos-delay="100">Manage your account information</p>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <div class="row g-4">

            <!-- Profile Summary Sidebar -->
            <div class="col-md-4" data-aos="fade-right">
                <div class="settings-card text-center">
                    <div class="user-avatar mx-auto mb-3" style="background:linear-gradient(135deg,var(--primary),var(--accent));border:none;">
                        <?= strtoupper(substr(htmlspecialchars($user['full_name']), 0, 1)) ?>
                    </div>
                    <h5 class="fw-700"><?= htmlspecialchars($user['full_name']) ?></h5>
                    <p class="text-custom-muted small"><?= htmlspecialchars($user['email']) ?></p>
                    <hr style="border-color:var(--border);">
                    <div class="d-flex justify-content-around text-center">
                        <div>
                            <div class="fw-700" style="color:var(--primary);">Active</div>
                            <div class="small text-custom-muted">Status</div>
                        </div>
                        <div>
                            <div class="fw-700" style="color:var(--primary);"><?= date('Y', strtotime($user['created_at'])) ?></div>
                            <div class="small text-custom-muted">Joined</div>
                        </div>
                    </div>
                    <div class="mt-3 d-grid gap-2">
                        <a href="change_password.php" class="btn btn-outline-primary btn-sm rounded-pill">
                            <i class="fas fa-key me-2"></i>Change Password
                        </a>
                        <a href="logout.php" class="btn btn-outline-danger btn-sm rounded-pill">
                            <i class="fas fa-sign-out-alt me-2"></i>Sign Out
                        </a>
                    </div>
                </div>
            </div>

            <!-- Edit Profile Form -->
            <div class="col-md-8" data-aos="fade-left">
                <div class="settings-card">
                    <h5>
                        <i class="fas fa-edit text-primary"></i>
                        Update Profile Information
                    </h5>

                    <!-- General Error -->
                    <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($errors['general']) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" novalidate>

                        <!-- Full Name -->
                        <div class="mb-4">
                            <label class="form-label fw-600" for="full_name">
                                <i class="fas fa-id-card me-1 text-primary"></i>Full Name
                            </label>
                            <div class="input-group-icon">
                                <i class="fas fa-user input-icon"></i>
                                <input type="text" id="full_name" name="full_name"
                                    class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                                    value="<?= htmlspecialchars($user['full_name']) ?>"
                                    placeholder="Your full name" required>
                            </div>
                            <?php if (isset($errors['full_name'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['full_name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Email -->
                        <div class="mb-4">
                            <label class="form-label fw-600" for="email">
                                <i class="fas fa-envelope me-1 text-primary"></i>Email Address
                            </label>
                            <div class="input-group-icon">
                                <i class="fas fa-at input-icon"></i>
                                <input type="email" id="email" name="email"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    value="<?= htmlspecialchars($user['email']) ?>"
                                    placeholder="your@email.com" required>
                            </div>
                            <?php if (isset($errors['email'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Account Info (readonly) -->
                        <div class="mb-4">
                            <label class="form-label fw-600">
                                <i class="fas fa-calendar me-1 text-primary"></i>Member Since
                            </label>
                            <input type="text" class="form-control"
                                   value="<?= date('F d, Y', strtotime($user['created_at'])) ?>"
                                   readonly style="opacity:0.7;">
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn-submit" style="width:auto;padding:13px 32px;border-radius:50px;">
                                <i class="fas fa-save me-2"></i>Save Changes
                            </button>
                            <a href="dashboard.php" class="btn btn-outline-secondary rounded-pill px-4">
                                Cancel
                            </a>
                        </div>
                    </form>
                </div>
            </div>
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
</body>
</html>
