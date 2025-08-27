<?php

/**
 * SAML Settings Configuration
 * 
 * This file contains the SAML configuration using constants from constants.php
 * Do not modify this file directly. Instead, update the values in config/constants.php
 */

// Load constants
require_once __DIR__ . '/constants.php';

return [
    // Service Provider (SP) Settings - Your Application
    'sp' => [
        // Identifier of the SP entity (must be a URI)
        'entityId' => SP_ENTITY_ID,

        // Specifies info about where and how the SAML assertion with the authn response should be returned
        'assertionConsumerService' => [
            // URL to the ACS endpoint
            'url' => ACS_URL,
            // SAML protocol binding to be used
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-POST',
        ],

        // Specifies info about where and how the SAML logout response should be returned
        'singleLogoutService' => [
            // URL to the SLS endpoint
            'url' => SLS_URL,
            // SAML protocol binding to be used
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        // Specifies the constraints on the name identifier to be used
        'NameIDFormat' => NAME_ID_FORMAT,

        // Specifies info about the x.509 certificate (if signing is enabled)
        'x509cert' => !empty(SP_CERTIFICATE) ? SP_CERTIFICATE : (file_exists(SP_CERT_FILE_PATH) ? file_get_contents(SP_CERT_FILE_PATH) : ''),
        'privateKey' => !empty(SP_PRIVATE_KEY) ? SP_PRIVATE_KEY : (file_exists(SP_KEY_FILE_PATH) ? file_get_contents(SP_KEY_FILE_PATH) : ''),
    ],

    // Identity Provider (IdP) Settings - Your SAML Provider
    'idp' => [
        // Identifier of the IdP entity (must be a URI)
        'entityId' => IDP_ENTITY_ID,

        // SSO endpoint info of the IdP
        'singleSignOnService' => [
            // URL Target of the IdP where the Authentication Request should be sent
            'url' => IDP_SSO_URL,
            // SAML protocol binding to be used
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        // SLO endpoint info of the IdP
        'singleLogoutService' => [
            // URL Location of the IdP where the Logout Request should be sent
            'url' => IDP_SLO_URL,
            // SAML protocol binding to be used
            'binding' => 'urn:oasis:names:tc:SAML:2.0:bindings:HTTP-Redirect',
        ],

        // Public x.509 certificate of the IdP (Required for signature validation)
        'x509cert' => !empty(IDP_CERTIFICATE) ? IDP_CERTIFICATE : (file_exists(IDP_CERT_FILE_PATH) ? file_get_contents(IDP_CERT_FILE_PATH) : ''),
    ],

    // Security settings
    'security' => [
        // Indicates that the nameID of the <samlp:logoutRequest> sent by this SP will be encrypted
        'nameIdEncrypted' => WANT_NAME_ID_ENCRYPTED,

        // Indicates whether the <samlp:AuthnRequest> messages sent by this SP will be signed
        'authnRequestsSigned' => SIGN_AUTHN_REQUESTS,

        // Indicates whether the <samlp:logoutRequest> messages sent by this SP will be signed
        'logoutRequestSigned' => SIGN_LOGOUT_REQUESTS,

        // Indicates whether the <samlp:logoutResponse> messages sent by this SP will be signed
        'logoutResponseSigned' => SIGN_LOGOUT_RESPONSES,

        // Sign the Metadata
        'signMetadata' => SIGN_METADATA,

        // Indicates if the SP will validate all received xmls
        'wantAssertionsSigned' => WANT_ASSERTIONS_SIGNED,

        // Indicates if the SP will validate all received xmls
        'wantNameId' => WANT_NAME_ID,

        // Indicates if the SP will validate all received xmls
        'wantAssertionsEncrypted' => WANT_ASSERTIONS_ENCRYPTED,

        // Indicates if the SP will validate all received xmls
        'wantNameIdEncrypted' => WANT_NAME_ID_ENCRYPTED,

        // Algorithm used for signing
        'signatureAlgorithm' => SIGNATURE_ALGORITHM,

        // Algorithm used for digest
        'digestAlgorithm' => DIGEST_ALGORITHM,

        // Lowercase urldecode of the URL
        'lowercaseUrlencoding' => false,

        // Reject unsolicited responses (set to false for debugging)
        'rejectUnsolicitedResponsesWithInResponseTo' => false,
    ],

    // Contact information (optional)
    'contactPerson' => [
        'technical' => [
            'givenName' => 'Technical Support',
            'emailAddress' => 'tech@' . parse_url(BASE_URL, PHP_URL_HOST),
        ],
        'support' => [
            'givenName' => 'Support Team',
            'emailAddress' => 'support@' . parse_url(BASE_URL, PHP_URL_HOST),
        ],
    ],

    // Organization information (optional)
    'organization' => [
        'en-US' => [
            'name' => APP_NAME,
            'displayname' => APP_NAME,
            'url' => BASE_URL,
        ],
    ],
];