<?php
// =============================================
// login.php — User Login
// =============================================
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id'])) {
    header('Location: /online-shop/dashboard.php');
    exit();
}

require_once 'config/db.php';

$error = '';
$email_val = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';
    $email_val = $email;

    if (empty($email) || empty($password)) {
        $error = 'Please enter both email and password.';
    } else {
        // Prepared statement to fetch user
        $stmt = $conn->prepare("SELECT id, full_name, password FROM users WHERE email = ?");
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows === 1) {
            $user = $result->fetch_assoc();

            if (password_verify($password, $user['password'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);

                $_SESSION['user_id']   = $user['id'];
                $_SESSION['user_name'] = $user['full_name'];
                $_SESSION['user_email'] = $email;

                $_SESSION['flash_success'] = 'Welcome back, ' . htmlspecialchars($user['full_name']) . '!';
                header('Location: /online-shop/dashboard.php');
                exit();
            } else {
                $error = 'Incorrect email or password. Please try again.';
            }
        } else {
            $error = 'Incorrect email or password. Please try again.';
        }

        $stmt->close();
    }
}

$page_title = 'Sign In';
require_once 'includes/header.php';
?>

<div class="auth-wrapper">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-5">
                <div class="auth-card" data-aos="zoom-in">

                    <!-- Auth Header -->
                    <div class="auth-header">
                        <div class="auth-icon">
                            <i class="fas fa-sign-in-alt"></i>
                        </div>
                        <h2>Welcome Back</h2>
                        <p>Sign in to your ShopVault account</p>
                    </div>

                    <!-- Error Message -->
                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger d-flex align-items-center gap-2 mb-3">
                        <i class="fas fa-exclamation-triangle"></i>
                        <?= htmlspecialchars($error) ?>
                    </div>
                    <?php endif; ?>

                    <!-- Login Form -->
                    <form method="POST" action="" novalidate>

                        <!-- Email -->
                        <div class="mb-3">
                            <label class="form-label fw-600" for="email">
                                <i class="fas fa-envelope me-1 text-primary"></i>Email Address
                            </label>
                            <div class="input-group-icon">
                                <i class="fas fa-at input-icon"></i>
                                <input type="email" id="email" name="email"
                                    class="form-control"
                                    placeholder="your@email.com"
                                    value="<?= htmlspecialchars($email_val) ?>"
                                    autocomplete="email" required>
                            </div>
                        </div>

                        <!-- Password -->
                        <div class="mb-4">
                            <label class="form-label fw-600" for="password">
                                <i class="fas fa-lock me-1 text-primary"></i>Password
                            </label>
                            <div class="password-wrapper">
                                <input type="password" id="password" name="password"
                                    class="form-control"
                                    placeholder="Your password"
                                    autocomplete="current-password" required>
                                <button type="button" class="pwd-toggle" data-target="password" title="Toggle Password">
                                    <i class="fas fa-eye"></i>
                                </button>
                            </div>
                        </div>

                        <button type="submit" class="btn-submit">
                            <i class="fas fa-sign-in-alt me-2"></i>Sign In
                        </button>
                    </form>

                    <div class="auth-footer-link">
                        Don't have an account? <a href="/online-shop/register.php">Create one free</a>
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
