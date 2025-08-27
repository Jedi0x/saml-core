<?php
require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

session_start();

$samlAuth = new SamlAuth();

// Check if user is already authenticated
if ($samlAuth->isAuthenticated()) {
    header('Location: dashboard.php');
    exit;
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAML SSO Login</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="container">
        <div class="login-card">
            <div class="logo">
                <h1>🔐 SAML Core</h1>
            </div>

            <div class="login-header">
                <h2>Welcome Back</h2>
                <p>Sign in to your account using SAML SSO</p>
            </div>

            <div class="login-form">
                <form action="login.php" method="POST">
                    <button type="submit" class="login-btn">
                        <span class="btn-icon">🚀</span>
                        Sign in with SAML SSO
                    </button>
                </form>
            </div>

            <div class="footer">
                <p>&copy; <?= date('Y'); ?> SAML Core. Secure authentication made simple.</p>
            </div>
        </div>
    </div>

    <?php if (isset($_GET['error'])): ?>
    <div class="notification error">
        <div class="notification-content">
            <span class="notification-icon">❌</span>
            <span class="notification-message">
                <?php echo htmlspecialchars($_GET['error']); ?>
            </span>
            <button class="notification-close"
                onclick="this.parentElement.parentElement.style.display='none'">×</button>
        </div>
    </div>
    <?php endif; ?>

    <?php if (isset($_GET['message'])): ?>
    <div class="notification success">
        <div class="notification-content">
            <span class="notification-icon">✅</span>
            <span class="notification-message">
                <?php echo htmlspecialchars($_GET['message']); ?>
            </span>
            <button class="notification-close"
                onclick="this.parentElement.parentElement.style.display='none'">×</button>
        </div>
    </div>
    <?php endif; ?>

    <script src="assets/js/script.js"></script>
</body>

</html>