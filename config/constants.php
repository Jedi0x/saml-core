<?php

/**
 * SAML Core Constants Configuration
 * 
 * This file contains all the dynamic variables and constants used throughout the application.
 * Modify these values according to your environment and requirements.
 */

// =====================================================
// ENVIRONMENT CONFIGURATION
// =====================================================

// Environment setting: 'development', 'staging', 'production'
define('SAML_ENVIRONMENT', 'development');

// Debug mode - set to false in production
define('SAML_DEBUG', true);

// =====================================================
// APPLICATION URLS
// =====================================================

// Base URL of your application (without trailing slash)
// Change this to match your domain and installation path
define('BASE_URL', 'http://localhost/saml-core');

// Alternative: Auto-detect base URL (uncomment this and comment above if domain is dynamic)
// define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
//        '://' . $_SERVER['HTTP_HOST'] . 
//        str_replace(basename($_SERVER['SCRIPT_NAME']), '', $_SERVER['SCRIPT_NAME']));

// Alternative: Auto-detect base URL (uncomment if needed)
// define('BASE_URL', (isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http') . 
//        '://' . $_SERVER['HTTP_HOST'] . 
//        rtrim(dirname($_SERVER['SCRIPT_NAME']), '/'));

// SAML Endpoints (automatically generated from BASE_URL)
define('ACS_URL', BASE_URL . '/acs.php');                    // Assertion Consumer Service
define('SLS_URL', BASE_URL . '/sls.php');                    // Single Logout Service  
define('METADATA_URL', BASE_URL . '/metadata.php');          // SP Metadata URL
define('LOGIN_URL', BASE_URL . '/login.php');                // SSO Initiation URL
define('LOGOUT_URL', BASE_URL . '/logout.php');              // SLO Initiation URL

// =====================================================
// IDENTITY PROVIDER SETTINGS
// =====================================================

// Identity Provider Entity ID
define('IDP_ENTITY_ID', 'https://app.onelogin.com/saml/metadata/7b63236d-3ce1-46e5-b496-093631b3845e');

// Identity Provider SSO URL
define('IDP_SSO_URL', 'https://nocdev.onelogin.com/trust/saml2/http-post/sso/7b63236d-3ce1-46e5-b496-093631b3845e');

// Identity Provider SLO URL
define('IDP_SLO_URL', 'https://nocdev.onelogin.com/trust/saml2/http-redirect/slo/4085804');

// Identity Provider Certificate (X.509)
// Replace with your actual IdP certificate (without BEGIN/END lines and newlines)
define('IDP_CERTIFICATE', 'MIID4jCCAsqgAwIBAgIUC6/qT/wloPNe5MoVM5ujZxtFajcwDQYJKoZIhvcNAQEFBQAwRzESMBAGA1UECgwJSG9ib2VUZWNoMRUwEwYDVQQLDAxPbmVMb2dpbiBJZFAxGjAYBgNVBAMMEU9uZUxvZ2luIEFjY291bnQgMB4XDTI1MDgxOTEzMzQ0MFoXDTMwMDgxOTEzMzQ0MFowRzESMBAGA1UECgwJSG9ib2VUZWNoMRUwEwYDVQQLDAxPbmVMb2dpbiBJZFAxGjAYBgNVBAMMEU9uZUxvZ2luIEFjY291bnQgMIIBIjANBgkqhkiG9w0BAQEFAAOCAQ8AMIIBCgKCAQEAppYTTZxFs1IdYrsyntN2HchvjxeQY0QPDOiLbWhYJzXe6elkufwCSkf88dCgRZiLpHm+UYTsrZvrBUnSn5dRcdU8S96+Gdz2yviY5Ho+xWWufcyqaRi12WPDbruG4BXnY3teDSpnrAEYWRyv6ILQTmwjUl81zuKMf5lIcFZseH3xJ0LVrcj3S892k+oGzyFkAUaEiXb+OTPjZmIA9fC39ucNqxiZBDjbehDxywGoXZx4Ug2oHiZjxxbCAw5rkdTaMEG5icDSMXZwGbcfEAXTrkMbVuh1Hk9/G0nf87ywPCyx+dI2h1kFKHcT9EiGsMy9Fz1yXyaYJDLutUG0Trs/ewIDAQABo4HFMIHCMAwGA1UdEwEB/wQCMAAwHQYDVR0OBBYEFOZ+VTvbsqzb9n3/1CmWWW9esq+uMIGCBgNVHSMEezB5gBTmflU727Ks2/Z9/9QplllvXrKvrqFLpEkwRzESMBAGA1UECgwJSG9ib2VUZWNoMRUwEwYDVQQLDAxPbmVMb2dpbiBJZFAxGjAYBgNVBAMMEU9uZUxvZ2luIEFjY291bnQgghQLr+pP/CWg817kyhUzm6NnG0VqNzAOBgNVHQ8BAf8EBAMCBwAwDQYJKoZIhvcNAQEFBQADggEBAE5uBqPfNSrB0tS6/TPkezvJhFy7CEW+i7dBw/qCvPDM2M9BDd8OBHqz/QJO/1Ll0U8l0ws/X+ceNfM6wjBmmN6CrO4WrFxkn4Z9Ykb97XeYgR2VCLo9FvbjcE5i9CdEbwOWjMD/hrwehl8cFlQsCa03culnmLt2uTdvBO8RcJkcg5WtvezYdu84fmSUUSphN7yuEpAg9SKuZCCI9ahwES0+1gMKp+tf8rXIqRmuWNTB1jKLz7Jqqe7J2ndfJ+Tu7PFNC3HpOLEltmUDxhszO516ZsQ/VgQHNuubQ0WMFfcLfjrJHRH3DrfE1LhFqlYTS5DKx7kmZ5y60inoYvGdexs=');

// =====================================================
// SERVICE PROVIDER SETTINGS
// =====================================================

// Service Provider Entity ID (usually same as BASE_URL)
define('SP_ENTITY_ID', BASE_URL);

// Name ID Format
define('NAME_ID_FORMAT', 'urn:oasis:names:tc:SAML:1.1:nameid-format:unspecified');

// Service Provider Certificate (if signing is enabled)
define('SP_CERTIFICATE', '');

// Service Provider Private Key (if signing is enabled)
define('SP_PRIVATE_KEY', '');

// =====================================================
// SECURITY CONFIGURATION
// =====================================================

// Whether to sign authentication requests
define('SIGN_AUTHN_REQUESTS', false);

// Whether to sign logout requests
define('SIGN_LOGOUT_REQUESTS', false);

// Whether to sign logout responses
define('SIGN_LOGOUT_RESPONSES', false);

// Whether to require signed assertions (set to false for troubleshooting)
define('WANT_ASSERTIONS_SIGNED', false);

// Whether to require signed metadata
define('SIGN_METADATA', false);

// Whether to want NameID in response
define('WANT_NAME_ID', true);

// Whether to want encrypted assertions
define('WANT_ASSERTIONS_ENCRYPTED', false);

// Whether to want encrypted NameID
define('WANT_NAME_ID_ENCRYPTED', false);

// Signature algorithm
define('SIGNATURE_ALGORITHM', 'http://www.w3.org/2001/04/xmldsig-more#rsa-sha256');

// Digest algorithm
define('DIGEST_ALGORITHM', 'http://www.w3.org/2001/04/xmlenc#sha256');

// =====================================================
// SESSION CONFIGURATION
// =====================================================

// Session timeout in seconds (30 minutes)
define('SESSION_TIMEOUT', 1800);

// Session name
define('SESSION_NAME', 'SAML_CORE_SESSION');

// =====================================================
// APPLICATION SETTINGS
// =====================================================

// Application name
define('APP_NAME', 'SAML Core');

// Application version
define('APP_VERSION', '1.0.0');

// Default timezone
define('DEFAULT_TIMEZONE', 'UTC');

// =====================================================
// LOGGING CONFIGURATION
// =====================================================

// Enable error logging
define('ENABLE_ERROR_LOGGING', true);

// Log file path (relative to project root)
define('LOG_FILE_PATH', 'logs/saml.log');

// Log level: 'debug', 'info', 'warning', 'error'
define('LOG_LEVEL', SAML_DEBUG ? 'debug' : 'error');

// =====================================================
// ATTRIBUTE MAPPING
// =====================================================

// Map SAML attributes to user fields
define('ATTRIBUTE_MAPPING', [
    'email' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/emailaddress',
    'firstName' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/givenname',
    'lastName' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/surname',
    'displayName' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/name',
    'groups' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/groups',
    'department' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/department',
    'title' => 'http://schemas.xmlsoap.org/ws/2005/05/identity/claims/title',
]);

// =====================================================
// REDIRECT URLS
// =====================================================

// Default redirect after successful login
define('DEFAULT_SUCCESS_URL', BASE_URL . '/dashboard.php');

// Default redirect after logout
define('DEFAULT_LOGOUT_URL', BASE_URL . '/index.php?message=' . urlencode('Successfully logged out'));

// Default redirect on error
define('DEFAULT_ERROR_URL', BASE_URL . '/index.php?error=' . urlencode('Authentication failed'));

// =====================================================
// CERTIFICATE PATHS (if using file-based certificates)
// =====================================================

// SP Certificate file path (relative to project root)
define('SP_CERT_FILE_PATH', 'certs/sp.crt');

// SP Private Key file path (relative to project root)
define('SP_KEY_FILE_PATH', 'certs/sp.key');

// IdP Certificate file path (relative to project root)
define('IDP_CERT_FILE_PATH', 'certs/idp.crt');

// =====================================================
// VALIDATION RULES
// =====================================================

// Maximum time drift allowed in seconds (for timestamp validation)
define('MAX_TIME_DRIFT', 300);

// Maximum session duration in seconds (24 hours)
define('MAX_SESSION_DURATION', 86400);

// =====================================================
// DEVELOPMENT/TESTING SETTINGS
// =====================================================

if (SAML_ENVIRONMENT === 'development') {
    // Disable HTTPS requirement in development
    define('REQUIRE_HTTPS', false);

    // Allow self-signed certificates in development
    define('ALLOW_SELF_SIGNED_CERTS', true);

    // Enable detailed error messages
    define('SHOW_DETAILED_ERRORS', true);
} else {
    // Production settings
    define('REQUIRE_HTTPS', true);
    define('ALLOW_SELF_SIGNED_CERTS', false);
    define('SHOW_DETAILED_ERRORS', false);
}

// =====================================================
// HELPER FUNCTIONS
// =====================================================

/**
 * Get configuration value with fallback
 * 
 * @param string $key Configuration key
 * @param mixed $default Default value if key doesn't exist
 * @return mixed Configuration value
 */
function saml_config($key, $default = null)
{
    return defined($key) ? constant($key) : $default;
}

/**
 * Check if running in production environment
 * 
 * @return bool True if production environment
 */
function is_production()
{
    return SAML_ENVIRONMENT === 'production';
}

/**
 * Check if debug mode is enabled
 * 
 * @return bool True if debug mode is enabled
 */
function is_debug_mode()
{
    return SAML_DEBUG === true;
}

/**
 * Get full URL for a path
 * 
 * @param string $path Path to append to base URL
 * @return string Full URL
 */
function saml_url($path = '')
{
    return BASE_URL . '/' . ltrim($path, '/');
}

/**
 * Log message if logging is enabled
 * 
 * @param string $message Log message
 * @param string $level Log level
 */
function saml_log($message, $level = 'info')
{
    if (!ENABLE_ERROR_LOGGING) {
        return;
    }

    $levels = ['debug' => 0, 'info' => 1, 'warning' => 2, 'error' => 3];
    $currentLevel = $levels[LOG_LEVEL] ?? 1;
    $messageLevel = $levels[$level] ?? 1;

    if ($messageLevel >= $currentLevel) {
        $timestamp = date('Y-m-d H:i:s');
        $logMessage = "[$timestamp] [$level] $message" . PHP_EOL;

        // Ensure log directory exists
        $logDir = dirname(LOG_FILE_PATH);
        if (!is_dir($logDir)) {
            mkdir($logDir, 0755, true);
        }

        file_put_contents(LOG_FILE_PATH, $logMessage, FILE_APPEND | LOCK_EX);
    }
}

// Set default timezone
if (function_exists('date_default_timezone_set')) {
    date_default_timezone_set(DEFAULT_TIMEZONE);
}