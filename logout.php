<?php
require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

try {
    $samlAuth = new SamlAuth();

    // Check if user is authenticated
    if (!$samlAuth->isAuthenticated()) {
        header('Location: index.php?message=' . urlencode('You are already logged out'));
        exit;
    }

    // Get return URL if provided
    $returnTo = $_GET['returnTo'] ?? 'index.php?message=' . urlencode('Successfully logged out');

    // Initiate SAML SLO (Single Logout)
    $samlAuth->logout($returnTo);
} catch (Exception $e) {
    error_log('SAML Logout Error: ' . $e->getMessage());

    // If SAML logout fails, at least clear local session
    session_start();
    session_destroy();

    header('Location: index.php?error=' . urlencode('Logout failed: ' . $e->getMessage()));
    exit;
}
