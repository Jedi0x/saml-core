# 🔐 SAML Core - Professional PHP SAML SSO/SLO Implementation

[![PHP Version](https://img.shields.io/badge/PHP-%3E%3D%207.4-blue.svg)](https://php.net/)
[![SAML Version](https://img.shields.io/badge/SAML-2.0-green.svg)](https://saml.xml.org/saml-specifications)
[![License](https://img.shields.io/badge/License-MIT-yellow.svg)](LICENSE)
[![PRs Welcome](https://img.shields.io/badge/PRs-welcome-brightgreen.svg)](CONTRIBUTING.md)

A complete, production-ready SAML 2.0 Single Sign-On (SSO) and Single Logout (SLO) implementation using PHP and the OneLogin PHP-SAML package. This project provides a secure, configurable, and modern SAML Service Provider (SP) with an intuitive web interface.

## 🌟 Key Features

### Authentication & Security
- ✅ **SAML 2.0 SSO** - Industry-standard Single Sign-On authentication
- ✅ **SAML 2.0 SLO** - Complete Single Logout functionality
- ✅ **Digital Signatures** - Support for signed requests and responses
- ✅ **Encryption Support** - Assertion and NameID encryption capabilities
- ✅ **Session Management** - Secure PHP session handling with configurable timeouts
- ✅ **CSRF Protection** - Built-in protection against cross-site request forgery

### User Experience
- ✅ **Modern UI/UX** - Responsive, mobile-friendly interface with clean design
- ✅ **User Dashboard** - Comprehensive user information and session details display
- ✅ **Real-time Feedback** - Interactive notifications and error handling
- ✅ **Accessibility** - WCAG compliant interface with keyboard navigation support

### Technical Excellence
- ✅ **Modular Architecture** - Clean separation of concerns with PSR-4 autoloading
- ✅ **Configuration Management** - Centralized constants with environment-specific settings
- ✅ **SP Metadata Generation** - Automatic Service Provider metadata XML generation
- ✅ **Comprehensive Logging** - Detailed logging with configurable levels
- ✅ **Error Handling** - Robust error handling with user-friendly messages

## 📋 Requirements

### System Requirements
- **PHP**: 7.4 or higher (8.0+ recommended)
- **Web Server**: Apache 2.4+ or Nginx 1.18+
- **SSL Certificate**: Required for production environments

### PHP Extensions
- **Required**: `openssl`, `dom`, `xmlreader`, `session`, `json`, `curl`
- **Recommended**: `mbstring`, `intl`, `opcache`

### External Dependencies
- **Composer**: For dependency management
- **OneLogin PHP-SAML**: v4.0+ (installed via Composer)

## 🚀 Quick Start

### 1. Download and Setup

```bash
# Clone or download the project
git clone https://github.com/Jedi0x/saml-core.git
cd saml-core

# Install dependencies
composer install --no-dev --optimize-autoloader

# Set proper permissions
chmod 755 config/
chmod 644 config/*.php
```

### 2. Basic Configuration

1. **Configure Constants**: Edit `config/constants.php`
   ```php
   // Update these basic settings
   define('BASE_URL', 'https://your-domain.com/saml-core');
   define('IDP_ENTITY_ID', 'https://your-idp.example.com');
   define('IDP_SSO_URL', 'https://your-idp.example.com/sso');
   define('IDP_CERTIFICATE', 'your-idp-certificate-here');
   ```

2. **Web Server Setup**: Point your web server to the project directory

3. **Test Installation**: Visit `/install.php` for guided setup

### 3. Quick Test

1. Visit your application URL
2. Click "Sign in with SAML SSO"
3. Complete authentication at your IdP
4. View the dashboard with user information

## 📁 Project Structure

```
saml-core/
├── 📁 src/                     # Core application classes
│   └── SamlAuth.php           # Main SAML authentication handler
├── 📁 config/                 # Configuration files
│   ├── constants.php          # Application constants and settings
│   └── saml_settings.php      # SAML-specific configuration
├── 📁 assets/                 # Frontend assets
│   ├── 📁 css/
│   │   └── style.css          # Modern responsive styles
│   └── 📁 js/
│       └── script.js          # Interactive functionality
├── 📁 logs/                   # Application logs (auto-created)
├── 📁 certs/                  # SSL certificates (optional)
├── 📄 index.php               # Login page with modern UI
├── 📄 login.php               # SSO initiation endpoint
├── 📄 acs.php                 # Assertion Consumer Service
├── 📄 logout.php              # SLO initiation endpoint
├── 📄 sls.php                 # Single Logout Service
├── 📄 dashboard.php           # User dashboard
├── 📄 metadata.php            # SP metadata endpoint
├── 📄 install.php             # Installation wizard
├── 📄 composer.json           # Dependencies
├── 📄 .gitignore              # Git ignore rules
└── 📄 README.md               # This file
```

## ⚙️ Configuration

### Environment Setup

The application uses a centralized configuration system in `config/constants.php`:

```php
// Basic Application Settings
define('BASE_URL', 'https://your-domain.com/saml-core');
define('SAML_ENVIRONMENT', 'production'); // development, staging, production
define('SAML_DEBUG', false); // Set to true for development

// Identity Provider Configuration
define('IDP_ENTITY_ID', 'https://your-idp.example.com');
define('IDP_SSO_URL', 'https://your-idp.example.com/sso');
define('IDP_SLO_URL', 'https://your-idp.example.com/slo');
define('IDP_CERTIFICATE', 'MIICertificateContentHere...');

// Security Settings (Enable for production)
define('SIGN_AUTHN_REQUESTS', true);
define('WANT_ASSERTIONS_SIGNED', true);
define('SIGN_METADATA', true);
```

### SAML Endpoints Reference

| Endpoint | Purpose | URL | HTTP Method |
|----------|---------|-----|-------------|
| **SSO Initiation** | Start authentication | `/login.php` | GET/POST |
| **ACS** | Process SAML response | `/acs.php` | POST |
| **SLO Initiation** | Start logout | `/logout.php` | GET |
| **SLS** | Process logout | `/sls.php` | GET/POST |
| **Metadata** | SP metadata XML | `/metadata.php` | GET |

## 🔧 Identity Provider Integration

### Azure AD (Entra ID)
1. Create new Enterprise Application
2. Configure SAML SSO with your metadata
3. Add required claims:
   - `firstName` → `user.givenname`
   - `lastName` → `user.surname`
   - `email` → `user.mail`

### Okta
1. Create new SAML 2.0 app
2. Upload SP metadata or configure manually
3. Add attribute statements:
   - `firstName` → `user.firstName`
   - `lastName` → `user.lastName`
   - `email` → `user.email`

### Google Workspace
1. Go to Admin Console → Apps → SAML apps
2. Create new SAML app
3. Upload metadata and configure attributes

## 🛡️ Security Configuration

### Production Security Checklist

- [ ] **HTTPS Only**: Ensure all URLs use HTTPS
- [ ] **Certificate Validation**: Enable signature verification
- [ ] **Secure Sessions**: Configure secure session parameters
- [ ] **Request Signing**: Enable authentication request signing
- [ ] **Response Validation**: Require signed assertions
- [ ] **Metadata Signing**: Sign SP metadata
- [ ] **Error Handling**: Disable detailed error messages
- [ ] **Logging**: Enable comprehensive audit logging

### Generate Certificates

```bash
# Generate private key
openssl genpkey -algorithm RSA -out certs/sp.key -pkcs8

# Generate certificate
openssl req -new -x509 -key certs/sp.key -out certs/sp.crt -days 365
```

## 🔧 Troubleshooting

### Common Issues

#### 1. "Invalid SAML Response" Error
**Solutions**:
- Verify IdP certificate in `constants.php`
- Check ACS URL matches IdP configuration
- Synchronize server time with NTP
- Verify signature validation settings

#### 2. "Authentication Failed" Error
**Solutions**:
- Check user permissions in IdP
- Verify required attributes are sent
- Ensure NameID format matches
- Clear browser cookies/cache

#### 3. "Logout Failed" Error
**Solutions**:
- Verify SLO URL in IdP configuration
- Check session index handling
- Verify SLO binding configuration

### Debug Mode

Enable debug mode in `config/constants.php`:

```php
define('SAML_DEBUG', true);
define('SHOW_DETAILED_ERRORS', true);
```

### Log Analysis

```bash
# Monitor real-time logs
tail -f logs/saml.log

# Search for errors
grep "error" logs/saml.log
```

## 🚀 Deployment

### Apache Configuration
```apache
<VirtualHost *:443>
    ServerName your-domain.com
    DocumentRoot /var/www/saml-core
    
    SSLEngine on
    SSLCertificateFile /path/to/ssl.crt
    SSLCertificateKeyFile /path/to/ssl.key
    
    # Security headers
    Header always set Strict-Transport-Security "max-age=31536000"
    Header always set X-Frame-Options "SAMEORIGIN"
    Header always set X-Content-Type-Options "nosniff"
</VirtualHost>
```

### Nginx Configuration
```nginx
server {
    listen 443 ssl http2;
    server_name your-domain.com;
    root /var/www/saml-core;
    index index.php;

    ssl_certificate /path/to/ssl.crt;
    ssl_certificate_key /path/to/ssl.key;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.1-fpm.sock;
        fastcgi_index index.php;
        include fastcgi_params;
    }
}
```

## 📚 API Reference

### SamlAuth Class Methods

```php
// Authentication Methods
public function login($returnTo = null): void              // Initiate SSO
public function processResponse(): array                   // Process SAML response
public function logout($returnTo = null): void             // Initiate SLO
public function processSLO($keepLocalSession = false): string // Process SLO

// Utility Methods
public function isAuthenticated(): bool                    // Check auth status
public function getUserAttributes(): array                 // Get user attributes
public function getMetadata(): string                      // Generate SP metadata
public function getLastErrorMessage(): string              // Get error message
```

### Configuration Functions

```php
saml_config('KEY_NAME', 'default'): mixed    // Get configuration value
is_production(): bool                         // Check if production
is_debug_mode(): bool                        // Check if debug mode
saml_url('/path'): string                    // Generate full URL
saml_log('message', 'level'): void           // Log message
```

## 🧪 Testing

### Manual Testing Checklist

#### SSO Flow
- [ ] Login page loads correctly
- [ ] SSO initiation redirects to IdP
- [ ] Successful authentication redirects to dashboard
- [ ] User attributes display correctly

#### SLO Flow
- [ ] Logout button initiates SLO
- [ ] IdP logout page appears
- [ ] Return to application shows logged out state
- [ ] Local session is properly cleared

#### Security
- [ ] HTTPS enforcement
- [ ] CSRF protection
- [ ] Session security
- [ ] Certificate validation

## 🤝 Contributing

We welcome contributions! Please:

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

### Development Setup

```bash
git clone https://github.com/Jedi0x/saml-core.git
cd saml-core
composer install
php -S localhost:8000
```

## 📄 License

This project is licensed under the MIT License - see the [LICENSE](LICENSE) file for details.

## 🙏 Acknowledgments

- [OneLogin PHP-SAML](https://github.com/onelogin/php-saml) - Core SAML library
- [SAML 2.0 Specification](https://docs.oasis-open.org/security/saml/v2.0/) - Technical specifications
- Community contributors and testers

## 📞 Support

### Documentation
- [SAML 2.0 Specification](https://docs.oasis-open.org/security/saml/v2.0/)
- [OneLogin PHP-SAML Documentation](https://github.com/onelogin/php-saml)

### Community Support
- [GitHub Issues](https://github.com/Jedi0x/saml-core/issues) - Bug reports
- [GitHub Discussions](https://github.com/Jedi0x/saml-core/discussions) - Community support
- [Stack Overflow](https://stackoverflow.com/questions/tagged/saml) - Technical questions

---

<div align="center">

**Built with ❤️ for the SAML community**

[⭐ Star this repository](https://github.com/Jedi0x/saml-core) | [🐛 Report Issues](https://github.com/Jedi0x/saml-core/issues) | [💡 Request Features](https://github.com/Jedi0x/saml-core/discussions)

</div>
