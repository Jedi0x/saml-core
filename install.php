<?php

/**
 * SAML Core Installation and Configuration Helper
 * Run this script once to check system requirements and setup
 */

// Check if already configured
if (file_exists('config/configured.lock')) {
    die('✅ SAML Core is already configured. Delete config/configured.lock to run this installer again.');
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SAML Core - Installation</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            margin: 0;
            padding: 20px;
            min-height: 100vh;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1);
            overflow: hidden;
        }

        .header {
            background: #4f46e5;
            color: white;
            padding: 2rem;
            text-align: center;
        }

        .header h1 {
            margin: 0;
            font-size: 2rem;
        }

        .content {
            padding: 2rem;
        }

        .check-item {
            display: flex;
            align-items: center;
            padding: 1rem;
            margin: 0.5rem 0;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .check-item.success {
            background: #f0fdf4;
            border-color: #bbf7d0;
        }

        .check-item.error {
            background: #fef2f2;
            border-color: #fecaca;
        }

        .check-item.warning {
            background: #fffbeb;
            border-color: #fed7aa;
        }

        .icon {
            font-size: 1.5rem;
            margin-right: 1rem;
        }

        .details {
            flex: 1;
        }

        .details h3 {
            margin: 0 0 0.5rem 0;
            font-size: 1.1rem;
        }

        .details p {
            margin: 0;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .config-section {
            margin: 2rem 0;
            padding: 1.5rem;
            background: #f8fafc;
            border-radius: 8px;
            border: 1px solid #e5e7eb;
        }

        .config-section h3 {
            margin-top: 0;
            color: #1f2937;
        }

        .config-item {
            margin: 1rem 0;
        }

        .config-item label {
            display: block;
            font-weight: 500;
            margin-bottom: 0.5rem;
            color: #374151;
        }

        .config-item input,
        .config-item textarea {
            width: 100%;
            padding: 0.75rem;
            border: 1px solid #d1d5db;
            border-radius: 6px;
            font-size: 0.9rem;
        }

        .config-item textarea {
            height: 100px;
            resize: vertical;
        }

        .config-item small {
            color: #6b7280;
            font-size: 0.8rem;
        }

        .button {
            background: #4f46e5;
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 6px;
            cursor: pointer;
            font-size: 1rem;
            font-weight: 500;
            transition: background 0.2s;
        }

        .button:hover {
            background: #3730a3;
        }

        .button:disabled {
            background: #9ca3af;
            cursor: not-allowed;
        }

        .footer {
            text-align: center;
            padding: 1rem;
            color: #6b7280;
            font-size: 0.9rem;
        }

        .code {
            background: #f3f4f6;
            padding: 1rem;
            border-radius: 6px;
            font-family: 'Courier New', monospace;
            font-size: 0.85rem;
            overflow-x: auto;
            margin: 1rem 0;
        }
    </style>
</head>

<body>
    <div class="container">
        <div class="header">
            <h1>🔐 SAML Core Installation</h1>
            <p>System Requirements and Configuration</p>
        </div>

        <div class="content">
            <h2>System Requirements Check</h2>

            <?php
            $checks = [
                'PHP Version' => [
                    'condition' => version_compare(PHP_VERSION, '7.4.0', '>='),
                    'message' => 'PHP 7.4 or higher required',
                    'current' => 'Current: PHP ' . PHP_VERSION
                ],
                'Composer Autoloader' => [
                    'condition' => file_exists('vendor/autoload.php'),
                    'message' => 'Composer dependencies must be installed',
                    'current' => file_exists('vendor/autoload.php') ? 'Installed' : 'Run: composer install'
                ],
                'OpenSSL Extension' => [
                    'condition' => extension_loaded('openssl'),
                    'message' => 'OpenSSL extension required for SAML',
                    'current' => extension_loaded('openssl') ? 'Available' : 'Not available'
                ],
                'DOM Extension' => [
                    'condition' => extension_loaded('dom'),
                    'message' => 'DOM extension required for XML processing',
                    'current' => extension_loaded('dom') ? 'Available' : 'Not available'
                ],
                'XML Reader Extension' => [
                    'condition' => extension_loaded('xmlreader'),
                    'message' => 'XML Reader extension required',
                    'current' => extension_loaded('xmlreader') ? 'Available' : 'Not available'
                ],
                'Session Support' => [
                    'condition' => function_exists('session_start'),
                    'message' => 'Session support required',
                    'current' => function_exists('session_start') ? 'Available' : 'Not available'
                ],
                'Config Directory Writable' => [
                    'condition' => is_writable('config'),
                    'message' => 'Config directory must be writable',
                    'current' => is_writable('config') ? 'Writable' : 'Not writable'
                ]
            ];

            $allPassed = true;

            foreach ($checks as $name => $check) {
                $passed = $check['condition'];
                $allPassed = $allPassed && $passed;
                $class = $passed ? 'success' : 'error';
                $icon = $passed ? '✅' : '❌';

                echo "<div class='check-item $class'>";
                echo "<div class='icon'>$icon</div>";
                echo "<div class='details'>";
                echo "<h3>$name</h3>";
                echo "<p>{$check['message']}</p>";
                echo "<p><strong>{$check['current']}</strong></p>";
                echo "</div>";
                echo "</div>";
            }
            ?>

            <?php if ($allPassed): ?>
                <div class="config-section">
                    <h3>📝 SAML Configuration</h3>
                    <p>Configure your SAML settings below. You can modify these later in
                        <code>config/saml_settings.php</code>.
                    </p>

                    <form method="POST" action="<?php echo $_SERVER['PHP_SELF']; ?>">
                        <div class="config-item">
                            <label for="sp_entity_id">Service Provider Entity ID</label>
                            <input type="url" id="sp_entity_id" name="sp_entity_id"
                                value="<?php echo isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?><?php echo dirname($_SERVER['SCRIPT_NAME']); ?>"
                                required>
                            <small>This identifies your application to the Identity Provider</small>
                        </div>

                        <div class="config-item">
                            <label for="acs_url">Assertion Consumer Service URL</label>
                            <input type="url" id="acs_url" name="acs_url"
                                value="<?php echo isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?><?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/acs.php"
                                required>
                            <small>Where the Identity Provider sends SAML responses</small>
                        </div>

                        <div class="config-item">
                            <label for="sls_url">Single Logout Service URL</label>
                            <input type="url" id="sls_url" name="sls_url"
                                value="<?php echo isset($_SERVER['REQUEST_SCHEME']) ? $_SERVER['REQUEST_SCHEME'] : 'http'; ?>://<?php echo $_SERVER['HTTP_HOST']; ?><?php echo dirname($_SERVER['SCRIPT_NAME']); ?>/sls.php"
                                required>
                            <small>Where the Identity Provider sends logout requests/responses</small>
                        </div>

                        <div class="config-item">
                            <label for="idp_entity_id">Identity Provider Entity ID</label>
                            <input type="text" id="idp_entity_id" name="idp_entity_id"
                                placeholder="https://your-idp.example.com" required>
                            <small>Your Identity Provider's entity identifier</small>
                        </div>

                        <div class="config-item">
                            <label for="idp_sso_url">Identity Provider SSO URL</label>
                            <input type="url" id="idp_sso_url" name="idp_sso_url"
                                placeholder="https://your-idp.example.com/sso" required>
                            <small>Your Identity Provider's SSO endpoint</small>
                        </div>

                        <div class="config-item">
                            <label for="idp_slo_url">Identity Provider SLO URL</label>
                            <input type="url" id="idp_slo_url" name="idp_slo_url"
                                placeholder="https://your-idp.example.com/slo">
                            <small>Your Identity Provider's SLO endpoint (optional)</small>
                        </div>

                        <div class="config-item">
                            <label for="idp_cert">Identity Provider Certificate</label>
                            <textarea id="idp_cert" name="idp_cert"
                                placeholder="-----BEGIN CERTIFICATE-----&#10;MIIC...&#10;-----END CERTIFICATE-----"
                                required></textarea>
                            <small>Your Identity Provider's public certificate (required for signature validation)</small>
                        </div>

                        <button type="submit" name="configure" class="button">💾 Save Configuration</button>
                    </form>
                </div>
            <?php else: ?>
                <div class="config-section">
                    <h3>⚠️ Requirements Not Met</h3>
                    <p>Please resolve the issues above before proceeding with the installation.</p>
                </div>
            <?php endif; ?>

            <?php
            if (isset($_POST['configure']) && $allPassed) {
                try {
                    // Clean certificate
                    $cert = trim($_POST['idp_cert']);
                    $cert = str_replace(['-----BEGIN CERTIFICATE-----', '-----END CERTIFICATE-----', "\n", "\r", ' '], '', $cert);

                    // Generate configuration
                    $config = "<?php\n/**\n * SAML Settings Configuration\n * Generated by SAML Core Installer\n */\n\nreturn [\n";
                    $config .= "    'sp' => [\n";
                    $config .= "        'entityId' => '" . addslashes($_POST['sp_entity_id']) . "',\n";
                    $config .= "        'assertionConsumerService' => [\n";
                    $config .= "            'url' => '" . addslashes($_POST['acs_url']) . "',\n";
                    $config .= "            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',\n";
                    $config .= "        ],\n";
                    $config .= "        'singleLogoutService' => [\n";
                    $config .= "            'url' => '" . addslashes($_POST['sls_url']) . "',\n";
                    $config .= "            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',\n";
                    $config .= "        ],\n";
                    $config .= "        'NameIDFormat' => 'urn:oasis:names:tc:SAML:1.1:nameid-format:emailAddress',\n";
                    $config .= "        'x509cert' => '',\n";
                    $config .= "        'privateKey' => '',\n";
                    $config .= "    ],\n";
                    $config .= "    'idp' => [\n";
                    $config .= "        'entityId' => '" . addslashes($_POST['idp_entity_id']) . "',\n";
                    $config .= "        'singleSignOnService' => [\n";
                    $config .= "            'url' => '" . addslashes($_POST['idp_sso_url']) . "',\n";
                    $config .= "            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',\n";
                    $config .= "        ],\n";
                    $config .= "        'singleLogoutService' => [\n";
                    $config .= "            'url' => '" . addslashes($_POST['idp_slo_url']) . "',\n";
                    $config .= "            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',\n";
                    $config .= "        ],\n";
                    $config .= "        'x509cert' => '" . $cert . "',\n";
                    $config .= "    ],\n";
                    $config .= "    'security' => [\n";
                    $config .= "        'nameIdEncrypted' => false,\n";
                    $config .= "        'authnRequestsSigned' => false,\n";
                    $config .= "        'logoutRequestSigned' => false,\n";
                    $config .= "        'logoutResponseSigned' => false,\n";
                    $config .= "        'signMetadata' => false,\n";
                    $config .= "        'wantAssertionsSigned' => false,\n";
                    $config .= "        'wantNameId' => true,\n";
                    $config .= "        'wantAssertionsEncrypted' => false,\n";
                    $config .= "        'wantNameIdEncrypted' => false,\n";
                    $config .= "        'signatureAlgorithm' => 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256',\n";
                    $config .= "        'digestAlgorithm' => 'http://www.w3.org/2001/04/xmlenc#sha256',\n";
                    $config .= "        'lowercaseUrlencoding' => false,\n";
                    $config .= "    ],\n";
                    $config .= "];";

                    // Write configuration
                    file_put_contents('config/saml_settings.php', $config);

                    // Create lock file
                    file_put_contents('config/configured.lock', date('Y-m-d H:i:s'));

                    echo "<div class='config-section' style='background: #f0fdf4; border-color: #bbf7d0;'>";
                    echo "<h3>✅ Configuration Saved Successfully!</h3>";
                    echo "<p>Your SAML configuration has been saved. Here are your next steps:</p>";
                    echo "<ol>";
                    echo "<li><strong>Download SP Metadata:</strong> <a href='metadata.php' target='_blank'>metadata.php</a></li>";
                    echo "<li><strong>Configure your Identity Provider</strong> with the downloaded metadata</li>";
                    echo "<li><strong>Test the configuration:</strong> <a href='index.php'>Go to Login Page</a></li>";
                    echo "</ol>";
                    echo "<p><strong>Important:</strong> For production use, enable security features in <code>config/saml_settings.php</code></p>";
                    echo "</div>";
                } catch (Exception $e) {
                    echo "<div class='config-section' style='background: #fef2f2; border-color: #fecaca;'>";
                    echo "<h3>❌ Configuration Error</h3>";
                    echo "<p>Error saving configuration: " . htmlspecialchars($e->getMessage()) . "</p>";
                    echo "</div>";
                }
            }
            ?>
        </div>

        <div class="footer">
            <p>&copy; 2024 SAML Core. Secure authentication made simple.</p>
        </div>
    </div>
</body>

</html>