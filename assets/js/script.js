// SAML Core JavaScript

document.addEventListener('DOMContentLoaded', function() {
    // Initialize the application
    initializeApp();
});

function initializeApp() {
    // Auto-hide notifications after 5 seconds
    setupNotifications();
    
    // Add loading states to buttons
    // setupButtonLoading();
    
    // Add form validation if needed
    setupFormValidation();
    
    // Add smooth scrolling
    setupSmoothScrolling();
    
    // Add keyboard shortcuts
    setupKeyboardShortcuts();
}

// Notification Management
function setupNotifications() {
    const notifications = document.querySelectorAll('.notification');
    
    notifications.forEach(notification => {
        // Auto-hide after 5 seconds
        setTimeout(() => {
            hideNotification(notification);
        }, 5000);
        
        // Add click to close functionality
        const closeBtn = notification.querySelector('.notification-close');
        if (closeBtn) {
            closeBtn.addEventListener('click', (e) => {
                e.preventDefault();
                hideNotification(notification);
            });
        }
        
        // Add click anywhere on notification to close
        notification.addEventListener('click', (e) => {
            if (e.target === notification || e.target.classList.contains('notification-content')) {
                hideNotification(notification);
            }
        });
    });
}

function hideNotification(notification) {
    notification.style.animation = 'slideOutRight 0.3s ease-out forwards';
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 300);
}

function showNotification(message, type = 'success') {
    const notification = document.createElement('div');
    notification.className = `notification ${type}`;
    
    const icon = type === 'success' ? '✅' : '❌';
    
    notification.innerHTML = `
        <div class="notification-content">
            <span class="notification-icon">${icon}</span>
            <span class="notification-message">${message}</span>
            <button class="notification-close">×</button>
        </div>
    `;
    
    document.body.appendChild(notification);
    
    // Auto-hide after 5 seconds
    setTimeout(() => {
        hideNotification(notification);
    }, 5000);
    
    // Add close functionality
    const closeBtn = notification.querySelector('.notification-close');
    closeBtn.addEventListener('click', () => {
        hideNotification(notification);
    });
}

// // Button Loading States
// function setupButtonLoading() {
//     const buttons = document.querySelectorAll('button[type="submit"], .login-btn, .logout-btn');
    
//     buttons.forEach(button => {
//         button.addEventListener('click', function(e) {
//             // Don't add loading state to logout buttons with immediate redirect
//             if (this.classList.contains('logout-btn')) {
//                 return;
//             }
            
//             // Add loading state
//             addLoadingState(this);
            
//             // If it's a form button, let the form submit naturally
//             if (this.type === 'submit') {
//                 return;
//             }
//         });
//     });
// }

// function addLoadingState(button) {
//     const originalText = button.innerHTML;
//     button.innerHTML = '<span class="btn-icon">⏳</span> Processing...';
//     button.disabled = true;
//     button.classList.add('loading');
    
//     // Remove loading state after 30 seconds (fallback)
//     setTimeout(() => {
//         removeLoadingState(button, originalText);
//     }, 30000);
// }

function removeLoadingState(button, originalText) {
    button.innerHTML = originalText;
    button.disabled = false;
    button.classList.remove('loading');
}

// Form Validation
function setupFormValidation() {
    const forms = document.querySelectorAll('form');
    
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            // Basic validation can be added here
            // For now, just ensure we're not submitting multiple times
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && submitBtn.disabled) {
                e.preventDefault();
                return false;
            }
        });
    });
}

// Smooth Scrolling
function setupSmoothScrolling() {
    const links = document.querySelectorAll('a[href^="#"]');
    
    links.forEach(link => {
        link.addEventListener('click', function(e) {
            const href = this.getAttribute('href');
            if (href === '#') return;
            
            const target = document.querySelector(href);
            if (target) {
                e.preventDefault();
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });
}

// Keyboard Shortcuts
function setupKeyboardShortcuts() {
    document.addEventListener('keydown', function(e) {
        // Ctrl/Cmd + L for logout (on dashboard)
        if ((e.ctrlKey || e.metaKey) && e.key === 'l') {
            const logoutBtn = document.querySelector('.logout-btn');
            if (logoutBtn) {
                e.preventDefault();
                logoutBtn.click();
            }
        }
        
        // Escape to close notifications
        if (e.key === 'Escape') {
            const notifications = document.querySelectorAll('.notification');
            notifications.forEach(notification => {
                hideNotification(notification);
            });
        }
        
        // Enter to submit login form
        if (e.key === 'Enter' && document.querySelector('.login-card')) {
            const loginBtn = document.querySelector('.login-btn');
            if (loginBtn && !loginBtn.disabled) {
                e.preventDefault();
                loginBtn.click();
            }
        }
    });
}

// Utility Functions
function formatDateTime(timestamp) {
    const date = new Date(timestamp * 1000);
    return date.toLocaleString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit',
        second: '2-digit'
    });
}

function copyToClipboard(text) {
    if (navigator.clipboard && window.isSecureContext) {
        navigator.clipboard.writeText(text).then(() => {
            showNotification('Copied to clipboard!', 'success');
        }).catch(() => {
            fallbackCopyToClipboard(text);
        });
    } else {
        fallbackCopyToClipboard(text);
    }
}

function fallbackCopyToClipboard(text) {
    const textArea = document.createElement('textarea');
    textArea.value = text;
    textArea.style.position = 'fixed';
    textArea.style.left = '-999999px';
    textArea.style.top = '-999999px';
    document.body.appendChild(textArea);
    textArea.focus();
    textArea.select();
    
    try {
        document.execCommand('copy');
        showNotification('Copied to clipboard!', 'success');
    } catch (err) {
        showNotification('Failed to copy to clipboard', 'error');
    }
    
    document.body.removeChild(textArea);
}

// Add click-to-copy functionality for session information
document.addEventListener('DOMContentLoaded', function() {
    const sessionItems = document.querySelectorAll('.session-item span');
    
    sessionItems.forEach(item => {
        item.style.cursor = 'pointer';
        item.title = 'Click to copy';
        
        item.addEventListener('click', function() {
            copyToClipboard(this.textContent);
        });
    });
});

// Add copy functionality for SAML attributes
document.addEventListener('DOMContentLoaded', function() {
    const attrValues = document.querySelectorAll('.attr-value');
    
    attrValues.forEach(value => {
        value.style.cursor = 'pointer';
        value.title = 'Click to copy';
        
        value.addEventListener('click', function() {
            copyToClipboard(this.textContent);
        });
    });
});

// Session timeout warning (optional)
function setupSessionTimeout() {
    const SESSION_TIMEOUT = 30 * 60 * 1000; // 30 minutes
    const WARNING_TIME = 5 * 60 * 1000; // 5 minutes before timeout
    
    let sessionTimer;
    let warningShown = false;
    
    function resetSessionTimer() {
        clearTimeout(sessionTimer);
        warningShown = false;
        
        sessionTimer = setTimeout(() => {
            if (!warningShown) {
                showSessionWarning();
                warningShown = true;
            }
        }, SESSION_TIMEOUT - WARNING_TIME);
    }
    
    function showSessionWarning() {
        if (confirm('Your session will expire in 5 minutes. Do you want to extend it?')) {
            // Make a request to keep session alive
            fetch('dashboard.php', { method: 'HEAD' })
                .then(() => {
                    resetSessionTimer();
                    showNotification('Session extended successfully', 'success');
                })
                .catch(() => {
                    showNotification('Failed to extend session', 'error');
                });
        }
    }
    
    // Reset timer on user activity
    document.addEventListener('click', resetSessionTimer);
    document.addEventListener('keypress', resetSessionTimer);
    document.addEventListener('mousemove', resetSessionTimer);
    
    // Initialize timer
    resetSessionTimer();
}

// Initialize session timeout on dashboard pages
if (document.querySelector('.dashboard-container')) {
    setupSessionTimeout();
}

// Add CSS animations keyframes via JavaScript
const style = document.createElement('style');
style.textContent = `
    @keyframes slideOutRight {
        from {
            opacity: 1;
            transform: translateX(0);
        }
        to {
            opacity: 0;
            transform: translateX(100%);
        }
    }
`;
document.head.appendChild(style);
