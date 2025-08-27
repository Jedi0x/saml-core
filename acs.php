<?php

/**
 * Assertion Consumer Service (ACS) Endpoint
 * This endpoint processes the SAML response from the Identity Provider
 */

require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

try {
    // Log incoming SAML response for debugging
    error_log('=== SAML ACS Debug ===');
    error_log('POST data: ' . print_r($_POST, true));
    error_log('GET data: ' . print_r($_GET, true));

    if (isset($_POST['SAMLResponse'])) {
        error_log('Raw SAMLResponse: ' . $_POST['SAMLResponse']);

        // Decode and log the SAML response
        $decodedResponse = base64_decode($_POST['SAMLResponse']);
        error_log('Decoded SAMLResponse: ' . $decodedResponse);
    }

    $samlAuth = new SamlAuth();

    // Process the SAML response
    $userData = $samlAuth->processResponse();


    // Log successful authentication
    error_log('SAML Authentication successful for user: ' . $userData['nameId']);

    // Redirect to dashboard or intended page
    $redirectUrl = $_POST['RelayState'] ?? 'dashboard.php';

    // Ensure the redirect URL is safe (basic validation)
    if (!filter_var($redirectUrl, FILTER_VALIDATE_URL) && !preg_match('/^[a-zA-Z0-9_\-\/\.]+\.php(\?.*)?$/', $redirectUrl)) {
        $redirectUrl = 'dashboard.php';
    }

    header('Location: ' . $redirectUrl);
    exit;
} catch (Exception $e) {
    error_log('SAML ACS Error: ' . $e->getMessage());

    // Redirect to login page with error
    header('Location: index.php?error=' . urlencode('Authentication failed: ' . $e->getMessage()));
    exit;
}