<?php
// =============================================
// change_password.php — Change Password (Protected)
// =============================================
require_once 'includes/auth.php';
require_once 'config/db.php';

$errors = [];

// Fetch current hashed password
$stmt = $conn->prepare("SELECT password FROM users WHERE id = ?");
$stmt->bind_param('i', $_SESSION['user_id']);
$stmt->execute();
$user = $stmt->get_result()->fetch_assoc();
$stmt->close();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password = $_POST['current_password'] ?? '';
    $new_password     = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    // Validation
    if (empty($current_password)) {
        $errors['current_password'] = 'Please enter your current password.';
    } elseif (!password_verify($current_password, $user['password'])) {
        $errors['current_password'] = 'Current password is incorrect.';
    }

    if (empty($new_password)) {
        $errors['new_password'] = 'New password is required.';
    } elseif (strlen($new_password) < 8) {
        $errors['new_password'] = 'New password must be at least 8 characters.';
    } elseif ($new_password === $current_password) {
        $errors['new_password'] = 'New password must be different from the current one.';
    }

    if ($new_password !== $confirm_password) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Update password
    if (empty($errors)) {
        $hashed = password_hash($new_password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $stmt->bind_param('si', $hashed, $_SESSION['user_id']);

        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Password changed successfully!';
            header('Location: /online-shop/change_password.php');
            exit();
        } else {
            $errors['general'] = 'Failed to update password. Please try again.';
        }
        $stmt->close();
    }
}

$page_title = 'Change Password';
require_once 'includes/header.php';
?>

<!-- Page Header -->
<div class="page-header">
    <div class="container position-relative z-1">
        <nav aria-label="breadcrumb" class="mb-3">
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="dashboard.php" style="color:rgba(255,255,255,0.7);text-decoration:none;">Dashboard</a></li>
                <li class="breadcrumb-item active" style="color:white;">Change Password</li>
            </ol>
        </nav>
        <h1 data-aos="fade-right">
            <i class="fas fa-key me-3"></i>Change Password
        </h1>
        <p class="opacity-85" data-aos="fade-right" data-aos-delay="100">Update your account password securely</p>
    </div>
</div>

<div class="main-content">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="settings-card" data-aos="zoom-in">

                    <h5>
                        <i class="fas fa-shield-alt text-primary"></i>
                        Password Security
                    </h5>

                    <!-- Security Tips -->
                    <div class="alert d-flex align-items-start gap-3 mb-4"
                         style="background:var(--primary-light);border:1px solid rgba(13,110,253,0.2);border-radius:10px;padding:16px;">
                        <i class="fas fa-info-circle text-primary mt-1"></i>
                        <div style="font-size:13px;color:var(--text);">
                            <strong>Tips for a strong password:</strong><br>
                            Use at least 8 characters, mix uppercase &amp; lowercase letters, numbers, and symbols.
                        </div>
                    </div>

                    <!-- General Error -->
                    <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger"><i class="fas fa-exclamation-circle me-2"></i><?= htmlspecialchars($errors['general']) ?></div>
                    <?php endif; ?>

                    <form method="POST" action="" novalidate>

                        <!-- Current Password -->
                        <div class="mb-4">
                            <label class="form-label fw-600" for="current_password">
                                <i class="fas fa-lock me-1 text-primary"></i>Current Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="current_password" name="current_password"
                                    class="form-control <?= isset($errors['current_password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Enter current password"
                                    autocomplete="current-password" required>
                                <button type="button" class="pwd-toggle" data-target="current_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <?php if (isset($errors['current_password'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['current_password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- New Password -->
                        <div class="mb-2">
                            <label class="form-label fw-600" for="new_password">
                                <i class="fas fa-lock me-1 text-primary"></i>New Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="new_password" name="new_password"
                                    class="form-control <?= isset($errors['new_password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Min. 8 characters"
                                    autocomplete="new-password" required>
                                <button type="button" class="pwd-toggle" data-target="new_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <?php if (isset($errors['new_password'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['new_password']) ?></div>
                            <?php endif; ?>
                            <!-- Password Strength -->
                            <div class="pwd-strength-bar mt-2">
                                <div class="pwd-strength-fill" style="width:0;"></div>
                            </div>
                            <div class="pwd-strength-text"></div>
                        </div>

                        <!-- Confirm New Password -->
                        <div class="mb-4">
                            <label class="form-label fw-600" for="confirm_password">
                                <i class="fas fa-check-circle me-1 text-primary"></i>Confirm New Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password"
                                    class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Re-enter new password"
                                    autocomplete="new-password" required>
                                <button type="button" class="pwd-toggle" data-target="confirm_password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="pwd-match-msg" class="field-error"></div>
                            <?php if (isset($errors['confirm_password'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['confirm_password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <div class="d-flex gap-3">
                            <button type="submit" class="btn-submit" style="width:auto;padding:13px 32px;border-radius:50px;">
                                <i class="fas fa-save me-2"></i>Update Password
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
<script>
    // Override password field ID for strength meter on this page
    document.addEventListener('DOMContentLoaded', () => {
        const newPwd = document.getElementById('new_password');
        const bar    = document.querySelector('.pwd-strength-fill');
        const label  = document.querySelector('.pwd-strength-text');
        const levels = [
            { label:'Very Weak', color:'#ef4444', width:'15%' },
            { label:'Weak',      color:'#f97316', width:'35%' },
            { label:'Fair',      color:'#eab308', width:'55%' },
            { label:'Strong',    color:'#22c55e', width:'80%' },
            { label:'Very Strong', color:'#10b981', width:'100%' }
        ];
        function score(p){
            let s=0;
            if(p.length>=8)s++;if(p.length>=12)s++;
            if(/[A-Z]/.test(p))s++;if(/[0-9]/.test(p))s++;if(/[^A-Za-z0-9]/.test(p))s++;
            return Math.min(s, levels.length-1);
        }
        if(newPwd && bar && label){
            newPwd.addEventListener('input', ()=>{
                if(!newPwd.value.length){bar.style.width='0';label.textContent='';return;}
                const l = levels[score(newPwd.value)];
                bar.style.width=l.width; bar.style.background=l.color;
                label.textContent=l.label; label.style.color=l.color;
            });
        }
    });
</script>
<script src="/online-shop/assets/js/script.js"></script>
</body>
</html>
