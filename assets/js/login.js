/**
 * ============================================
 * FuturePath - Login Page JavaScript
 * Bulacan Polytechnic College
 * ============================================
 */

(function() {
    'use strict';

    // ===========================
    // PASSWORD TOGGLE
    // ===========================
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');

    if (togglePassword && password) {
        // Toggle on click
        togglePassword.addEventListener('click', function() {
            togglePasswordVisibility(password, this);
        });
        
        // Also allow Ctrl+Alt+P to toggle (accessibility)
        password.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.altKey && (e.key === 'p' || e.key === 'P')) {
                e.preventDefault();
                togglePasswordVisibility(password, togglePassword);
            }
        });
    }

    function togglePasswordVisibility(input, icon) {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.classList.toggle('fa-eye-slash');
        
        // Keep focus on input after toggle
        input.focus();
        // Move cursor to end
        const len = input.value.length;
        input.setSelectionRange(len, len);
    }

    // ===========================
    // AUTO-DISMISS ALERTS
    // ===========================
    const alerts = document.querySelectorAll('.alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'all 0.3s ease';
            alert.style.opacity = '0';
            alert.style.transform = 'translateY(-10px)';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // ===========================
    // PREVENT DOUBLE SUBMIT + RESTORE ON ERROR
    // ===========================
    const form = document.querySelector('form');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (!submitBtn || submitBtn.disabled) {
                e.preventDefault();
                return false;
            }
            
            // Save original button content to restore on error
            submitBtn.dataset.originalText = submitBtn.innerHTML;
            submitBtn.disabled = true;
            submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Logging in...';
            
            // Re-enable after 8 seconds as fallback (in case of slow response)
            setTimeout(() => {
                if (submitBtn.disabled) {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.dataset.originalText || 'Login';
                }
            }, 8000);
        });
    }

    // ===========================
    // INPUT FOCUS ANIMATION
    // ===========================
    const inputs = document.querySelectorAll('input[type="email"], input[type="password"]');
    inputs.forEach(input => {
        input.addEventListener('focus', function() {
            this.parentElement.classList.add('input-focused');
        });
        
        input.addEventListener('blur', function() {
            this.parentElement.classList.remove('input-focused');
        });
    });

    // ===========================
    // REMEMBER EMAIL ON PAGE LOAD
    // ===========================
    const emailInput = document.getElementById('email');
    if (emailInput) {
        // Try to restore last used email
        const savedEmail = localStorage.getItem('futurepath_last_email');
        if (savedEmail && !emailInput.value) {
            emailInput.value = savedEmail;
        }
        
        // Save email on form submit
        if (form) {
            form.addEventListener('submit', function() {
                if (emailInput.value) {
                    localStorage.setItem('futurepath_last_email', emailInput.value);
                }
            });
        }
    }

    // ===========================
    // KEYBOARD SHORTCUTS
    // ===========================
    document.addEventListener('keydown', function(e) {
        // Alt+L = focus email
        if (e.altKey && (e.key === 'l' || e.key === 'L')) {
            e.preventDefault();
            const emailField = document.getElementById('email');
            if (emailField) emailField.focus();
        }
        
        // Alt+P = focus password
        if (e.altKey && (e.key === 'p' || e.key === 'P') && !e.ctrlKey) {
            e.preventDefault();
            const passField = document.getElementById('password');
            if (passField) passField.focus();
        }
    });

    // ===========================
    // EMAIL VALIDATION FEEDBACK
    // ===========================
    if (emailInput) {
        emailInput.addEventListener('input', function() {
            const value = this.value.trim();
            if (value === '') {
                this.style.borderColor = '#e5e7eb';
            } else if (isValidEmail(value)) {
                this.style.borderColor = '#10C85A';
            } else {
                this.style.borderColor = '#ef4444';
            }
        });
    }

    function isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    // ===========================
    // LOG READY
    // ===========================
    console.log('%c🎓 FuturePath Login', 'background:#10C85A;color:#fff;padding:8px 16px;border-radius:5px;font-weight:bold;', 'Ready');

})();
