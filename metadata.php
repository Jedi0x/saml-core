<?php

/**
 * SAML Service Provider Metadata Endpoint
 * This endpoint provides the SP metadata XML for configuration in the Identity Provider
 */

require_once 'vendor/autoload.php';

use SamlCore\SamlAuth;

try {
    $samlAuth = new SamlAuth();

    // Get SP metadata
    $metadata = $samlAuth->getMetadata();

    // Set appropriate headers for XML response
    header('Content-Type: application/xml');
    header('Content-Disposition: attachment; filename="sp_metadata.xml"');

    echo $metadata;
} catch (Exception $e) {
    error_log('SAML Metadata Error: ' . $e->getMessage());

    // Return error response
    header('Content-Type: text/plain');
    http_response_code(500);
    echo 'Error generating metadata: ' . $e->getMessage();
}
