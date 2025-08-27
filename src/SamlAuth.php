<?php

namespace SamlCore;

use OneLogin\Saml2\Auth;
use OneLogin\Saml2\Settings;
use OneLogin\Saml2\Utils;

/**
 * SAML Authentication Handler
 */
class SamlAuth
{
    private $auth;
    private $settings;

    public function __construct()
    {
        $this->settings = include __DIR__ . '/../config/saml_settings.php';
        $this->auth = new Auth($this->settings);
    }

    /**
     * Initiate SAML SSO Login
     */
    public function login($returnTo = null)
    {
        $this->auth->login($returnTo);
    }

    /**
     * Process SAML Response (ACS - Assertion Consumer Service)
     */
    public function processResponse()
    {
        // Check if we have a SAML response
        if (!isset($_POST['SAMLResponse']) && !isset($_GET['SAMLResponse'])) {
            throw new \Exception('No SAML Response found in request');
        }

        $this->auth->processResponse();

        $errors = $this->auth->getErrors();

        if (!empty($errors)) {
            // Log detailed error information
            error_log('SAML Response Errors: ' . print_r($errors, true));
            error_log('SAML Last Error Reason: ' . $this->auth->getLastErrorReason());

            // Try to get and log the XML response if available
            try {
                $xmlResponse = $this->auth->getLastResponseXML();
                if ($xmlResponse) {
                    error_log('SAML XML Response: ' . $xmlResponse);
                }
            } catch (Exception $e) {
                error_log('Could not retrieve XML response: ' . $e->getMessage());
            }

            // Provide more specific error handling
            $errorString = implode(', ', $errors);
            $reason = $this->auth->getLastErrorReason();

            if (in_array('invalid_response', $errors)) {
                if (strpos($reason, 'Signature validation failed') !== false) {
                    throw new \Exception('SAML Response signature validation failed. Check IdP certificate configuration.');
                } elseif (strpos($reason, 'Destination URL') !== false) {
                    throw new \Exception('SAML Response destination URL mismatch. Check ACS URL configuration.');
                } elseif (strpos($reason, 'InResponseTo') !== false) {
                    throw new \Exception('SAML Response InResponseTo validation failed. Possible timing or session issue.');
                } elseif (strpos($reason, 'NotBefore') !== false || strpos($reason, 'NotOnOrAfter') !== false) {
                    throw new \Exception('SAML Response time validation failed. Check server clock synchronization.');
                } else {
                    throw new \Exception('SAML Response invalid: ' . $reason);
                }
            }

            throw new \Exception('SAML Response Error: ' . $errorString . '. Reason: ' . $reason);
        }

        if (!$this->auth->isAuthenticated()) {
            throw new \Exception('Authentication failed');
        }

        // Get user attributes
        $attributes = $this->auth->getAttributes();
        $nameId = $this->auth->getNameId();
        $nameIdFormat = $this->auth->getNameIdFormat();
        $sessionIndex = $this->auth->getSessionIndex();

        // Start PHP session and store user data
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $_SESSION['saml_authenticated'] = true;
        $_SESSION['saml_nameid'] = $nameId;
        $_SESSION['saml_nameid_format'] = $nameIdFormat;
        $_SESSION['saml_session_index'] = $sessionIndex;
        $_SESSION['saml_attributes'] = $attributes;
        $_SESSION['user_email'] = $nameId; // Assuming nameId is email

        // Extract user info from attributes
        $_SESSION['user_name'] = $this->getAttributeValue($attributes, 'firstName') . ' ' . $this->getAttributeValue($attributes, 'lastName');
        $_SESSION['login_time'] = time();

        return [
            'nameId' => $nameId,
            'attributes' => $attributes,
            'sessionIndex' => $sessionIndex
        ];
    }

    /**
     * Initiate SAML SLO Logout
     */
    public function logout($returnTo = null)
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $nameId = $_SESSION['saml_nameid'] ?? null;
        $sessionIndex = $_SESSION['saml_session_index'] ?? null;
        $nameIdFormat = $_SESSION['saml_nameid_format'] ?? null;

        $this->auth->logout($returnTo, [], $nameId, $sessionIndex, false, $nameIdFormat);
    }

    /**
     * Process SAML Logout Response (SLS - Single Logout Service)
     */
    public function processSLO($keepLocalSession = false, $retrieveParametersFromServer = false)
    {
        $url = $this->auth->processSLO($keepLocalSession, null, $retrieveParametersFromServer);

        $errors = $this->auth->getErrors();

        if (!empty($errors)) {
            throw new \Exception('SAML SLO Error: ' . implode(', ', $errors));
        }

        // Clear PHP session
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        session_destroy();

        return $url;
    }

    /**
     * Check if user is authenticated
     */
    public function isAuthenticated()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return isset($_SESSION['saml_authenticated']) && $_SESSION['saml_authenticated'] === true;
    }

    /**
     * Get SAML Metadata
     */
    public function getMetadata()
    {
        $settings = new Settings($this->settings);
        $metadata = $settings->getSPMetadata();
        $errors = $settings->validateMetadata($metadata);

        if (empty($errors)) {
            return $metadata;
        } else {
            throw new \Exception('Invalid metadata: ' . implode(', ', $errors));
        }
    }

    /**
     * Get user attributes
     */
    public function getUserAttributes()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        return $_SESSION['saml_attributes'] ?? [];
    }

    /**
     * Get specific attribute value
     */
    private function getAttributeValue($attributes, $key)
    {
        return isset($attributes[$key]) && !empty($attributes[$key]) ? $attributes[$key][0] : '';
    }

    /**
     * Get last error message
     */
    public function getLastErrorMessage()
    {
        return $this->auth->getLastErrorReason();
    }
}
