<?php
// =============================================
// register.php — User Registration
// =============================================
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: /online-shop/dashboard.php');
    exit();
}

require_once 'config/db.php';

$errors = [];
$input  = ['full_name' => '', 'email' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize inputs
    $full_name = trim($_POST['full_name'] ?? '');
    $email     = trim($_POST['email'] ?? '');
    $password  = $_POST['password'] ?? '';
    $confirm   = $_POST['confirm_password'] ?? '';

    $input = ['full_name' => $full_name, 'email' => $email];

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

    if (empty($password)) {
        $errors['password'] = 'Password is required.';
    } elseif (strlen($password) < 8) {
        $errors['password'] = 'Password must be at least 8 characters.';
    }

    if ($password !== $confirm) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // Check for duplicate email
    if (empty($errors)) {
        $stmt = $conn->prepare("SELECT id FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors['email'] = 'This email address is already registered.';
        }
        $stmt->close();
    }

    // Insert user
    if (empty($errors)) {
        $hashed = password_hash($password, PASSWORD_BCRYPT);
        $stmt = $conn->prepare("INSERT INTO users (full_name, email, password) VALUES (?, ?, ?)");
        $stmt->bind_param('sss', $full_name, $email, $hashed);

        if ($stmt->execute()) {
            $_SESSION['flash_success'] = 'Account created successfully! Please log in.';
            header('Location: /online-shop/login.php');
            exit();
        } else {
            $errors['general'] = 'Registration failed. Please try again.';
        }
        $stmt->close();
    }
}

$page_title = 'Create Account';
require_once 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="auth-card" data-aos="zoom-in">

                    <!-- Auth Header -->
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h2>Create Account</h2>
                        <p>Join ShopVault and start shopping securely</p>
                    </div>

                    <!-- General Error -->
                    <?php if (!empty($errors['general'])): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                        <i class="fas fa-exclamation-circle"></i>
                        <?= htmlspecialchars($errors['general']) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Register Form -->
                    <form method="POST" action="" novalidate>

                        <!-- Full Name -->
                        <div class="mb-3">
                            <label class="form-label fw-600" for="full_name">
                                <i class="fas fa-user me-1 text-primary"></i>Full Name
                            </label>
                            <div class="input-group-icon">
                                <i class="fas fa-id-card input-icon"></i>
                                <input type="text" id="full_name" name="full_name"
                                    class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>"
                                    placeholder="Enter your full name"
                                    value="<?= htmlspecialchars($input['full_name']) ?>"
                                    autocomplete="name" required>
                            </div>
                            <?php if (isset($errors['full_name'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['full_name']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-600" for="email">
                                <i class="fas fa-envelope me-1 text-primary"></i>Email Address
                            </label>
                            <div class="input-group-icon">
                                <i class="fas fa-at input-icon"></i>
                                <input type="email" id="email" name="email"
                                    class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                                    placeholder="your@email.com"
                                    value="<?= htmlspecialchars($input['email']) ?>"
                                    autocomplete="email" required>
                            </div>
                            <?php if (isset($errors['email'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['email']) ?></div>
                            <?php endif; ?>
                        </div>

                        <!-- Password -->
                        <div class="mb-2">
                            <label class="form-label fw-600" for="password">
                                <i class="fas fa-lock me-1 text-primary"></i>Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password"
                                    class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Min. 8 characters"
                                    autocomplete="new-password" required>
                                <button type="button" class="pwd-toggle" data-target="password" title="Show/Hide Password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <?php if (isset($errors['password'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['password']) ?></div>
                            <?php endif; ?>
                            <!-- Password Strength Bar -->
                            <div class="pwd-strength-bar mt-2">
                                <div class="pwd-strength-fill" style="width:0;"></div>
                            </div>
                            <div class="pwd-strength-text"></div>
                        </div>

                        <!-- Confirm Password -->
                        <div class="mb-4">
                            <label class="form-label fw-600" for="confirm_password">
                                <i class="fas fa-lock me-1 text-primary"></i>Confirm Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="confirm_password" name="confirm_password"
                                    class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                                    placeholder="Re-enter your password"
                                    autocomplete="new-password" required>
                                <button type="button" class="pwd-toggle" data-target="confirm_password" title="Show/Hide">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                            <div id="pwd-match-msg" class="field-error"></div>
                            <?php if (isset($errors['confirm_password'])): ?>
                            <div class="field-error"><i class="fas fa-exclamation-circle"></i><?= htmlspecialchars($errors['confirm_password']) ?></div>
                            <?php endif; ?>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fas fa-user-plus me-2"></i>Create Account
                        </button>
                    </form>

                    <div class="auth-footer-link">
                        Already have an account? <a href="/online-shop/login.php">Sign In</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/aos/2.3.4/aos.js"></script>
<script src="/online-shop/assets/js/script.js"></script>
</body>
</html>
