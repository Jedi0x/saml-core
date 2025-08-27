<?php
require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

session_start();

$samlAuth = new SamlAuth();

// Check if user is authenticated
if (!$samlAuth->isAuthenticated()) {
    header('Location: index.php?error=' . urlencode('Please login to access the dashboard'));
    exit;
}

// Get user information
$attributes = $samlAuth->getUserAttributes();
$userEmail = $_SESSION['user_email'] ?? 'Unknown';
$userName = $_SESSION['user_name'] ?? 'Unknown User';
$loginTime = $_SESSION['login_time'] ?? time();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - SAML Core</title>
    <link rel="stylesheet" href="assets/css/style.css">
</head>

<body>
    <div class="dashboard-container">
        <!-- Header -->
        <header class="dashboard-header">
            <div class="header-content">
                <div class="logo">
                    <h1>🔐 SAML Core</h1>
                </div>
                <div class="user-menu">
                    <div class="user-info">
                        <span class="user-avatar">👤</span>
                        <span class="user-name"><?php echo htmlspecialchars($userName); ?></span>
                    </div>
                    <a href="logout.php" class="logout-btn">
                        <span>🚪</span> Logout
                    </a>
                </div>
            </div>
        </header>

        <!-- Main Content -->
        <main class="dashboard-main">
            <div class="dashboard-content">
                <!-- Welcome Section -->
                <section class="welcome-section">
                    <h2>Welcome, <?php echo htmlspecialchars($userName); ?>! 👋</h2>
                    <p>You have successfully authenticated using SAML SSO.</p>
                </section>

                <!-- Stats Cards -->
                <section class="stats-section">
                    <div class="stats-grid">
                        <div class="stat-card">
                            <div class="stat-icon">🔑</div>
                            <div class="stat-content">
                                <h3>Authentication Method</h3>
                                <p>SAML 2.0 SSO</p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">⏰</div>
                            <div class="stat-content">
                                <h3>Login Time</h3>
                                <p><?php echo date('Y-m-d H:i:s', $loginTime); ?></p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">📧</div>
                            <div class="stat-content">
                                <h3>Email</h3>
                                <p><?php echo htmlspecialchars($userEmail); ?></p>
                            </div>
                        </div>
                        <div class="stat-card">
                            <div class="stat-icon">🆔</div>
                            <div class="stat-content">
                                <h3>Session</h3>
                                <p>Active</p>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- User Attributes Section -->
                <section class="attributes-section">
                    <h3>SAML User Attributes</h3>
                    <div class="attributes-card">
                        <?php if (!empty($attributes)): ?>
                        <div class="attributes-table">
                            <table>
                                <thead>
                                    <tr>
                                        <th>Attribute Name</th>
                                        <th>Value(s)</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($attributes as $key => $values): ?>
                                    <tr>
                                        <td class="attr-key"><?php echo htmlspecialchars($key); ?></td>
                                        <td class="attr-value">
                                            <?php
                                                    if (is_array($values)) {
                                                        echo htmlspecialchars(implode(', ', $values));
                                                    } else {
                                                        echo htmlspecialchars($values);
                                                    }
                                                    ?>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <div class="no-attributes">
                            <p>No SAML attributes received from the Identity Provider.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </section>

                <!-- Session Information -->
                <section class="session-section">
                    <h3>Session Information</h3>
                    <div class="session-card">
                        <div class="session-grid">
                            <div class="session-item">
                                <strong>NameID:</strong>
                                <span><?php echo htmlspecialchars($_SESSION['saml_nameid'] ?? 'Not available'); ?></span>
                            </div>
                            <div class="session-item">
                                <strong>NameID Format:</strong>
                                <span><?php echo htmlspecialchars($_SESSION['saml_nameid_format'] ?? 'Not available'); ?></span>
                            </div>
                            <div class="session-item">
                                <strong>Session Index:</strong>
                                <span><?php echo htmlspecialchars($_SESSION['saml_session_index'] ?? 'Not available'); ?></span>
                            </div>
                            <div class="session-item">
                                <strong>Session ID:</strong>
                                <span><?php echo htmlspecialchars(session_id()); ?></span>
                            </div>
                        </div>
                    </div>
                </section>

                <!-- Actions Section -->
                <section class="actions-section">
                    <h3>Available Actions</h3>
                    <div class="actions-grid">
                        <a href="metadata.php" class="action-card" target="_blank">
                            <div class="action-icon">📄</div>
                            <div class="action-content">
                                <h4>View SP Metadata</h4>
                                <p>Download SAML Service Provider metadata XML</p>
                            </div>
                        </a>
                        <a href="logout.php" class="action-card logout-action">
                            <div class="action-icon">🚪</div>
                            <div class="action-content">
                                <h4>Single Logout</h4>
                                <p>Logout from this application and Identity Provider</p>
                            </div>
                        </a>
                    </div>
                </section>
            </div>
        </main>

        <!-- Footer -->
        <footer class="dashboard-footer">
            <p>&copy; 2024 SAML Core. Secure authentication made simple.</p>
        </footer>
    </div>

    <script src="assets/js/script.js"></script>
</body>

</html>