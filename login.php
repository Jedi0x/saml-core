<?php

require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

try {
    $samlAuth = new SamlAuth();

    // Get return URL if provided
    $returnTo = $_GET['returnTo'] ?? 'dashboard.php';

    // Initiate SAML SSO Login
    $samlAuth->login($returnTo);
} catch (Exception $e) {
    error_log('SAML Login Error: ' . $e->getMessage());
    header('Location: index.php?error=' . urlencode('Login failed: ' . $e->getMessage()));
    exit;
}