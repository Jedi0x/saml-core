<?php

/**
 * Single Logout Service (SLS) Endpoint
 * This endpoint processes logout requests and responses from the Identity Provider
 */

require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

try {
    $samlAuth = new SamlAuth();

    // Process SLO request/response
    $url = $samlAuth->processSLO();

    // Log successful logout
    error_log('SAML SLO processed successfully');

    // Redirect to the URL returned by processSLO or to home page
    if (!empty($url)) {
        header('Location: ' . $url);
    } else {
        header('Location: index.php?message=' . urlencode('Successfully logged out'));
    }
    exit;
} catch (Exception $e) {
    error_log('SAML SLS Error: ' . $e->getMessage());

    // If SLS fails, redirect to home with error
    header('Location: index.php?error=' . urlencode('Logout error: ' . $e->getMessage()));
    exit;
}