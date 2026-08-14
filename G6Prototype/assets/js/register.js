/**
 * FuturePath - Registration Page JavaScript
 */

(function() {
    'use strict';

    // ===========================
    // PASSWORD TOGGLES
    // ===========================
    const togglePassword = document.getElementById('togglePassword');
    const password = document.getElementById('password');
    const toggleConfirm = document.getElementById('toggleConfirm');
    const confirmPassword = document.getElementById('confirm_password');

    if (togglePassword && password) {
        togglePassword.addEventListener('click', function() {
            toggleField(password, this);
        });
    }

    if (toggleConfirm && confirmPassword) {
        toggleConfirm.addEventListener('click', function() {
            toggleField(confirmPassword, this);
        });
    }

    function toggleField(input, icon) {
        const type = input.getAttribute('type') === 'password' ? 'text' : 'password';
        input.setAttribute('type', type);
        icon.classList.toggle('fa-eye-slash');
        input.focus();
    }

    // ===========================
    // PASSWORD STRENGTH METER
    // ===========================
    const strengthBox = document.getElementById('passwordStrength');
    if (password && strengthBox) {
        password.addEventListener('input', function() {
            const val = this.value;
            const strength = checkPasswordStrength(val);
            
            strengthBox.innerHTML = `
                <div class="strength-bar">
                    <div class="strength-fill strength-${strength.level}" 
                         style="width: ${strength.percent}%"></div>
                </div>
                <small class="strength-text">${strength.text}</small>
            `;
        });
    }

    function checkPasswordStrength(password) {
        let score = 0;
        if (password.length >= 8) score++;
        if (password.length >= 12) score++;
        if (/[a-z]/.test(password) && /[A-Z]/.test(password)) score++;
        if (/\d/.test(password)) score++;
        if (/[^A-Za-z0-9]/.test(password)) score++;

        const levels = [
            { level: 0, percent: 20, text: 'Very Weak' },
            { level: 1, percent: 40, text: 'Weak' },
            { level: 2, percent: 60, text: 'Fair' },
            { level: 3, percent: 80, text: 'Good' },
            { level: 4, percent: 100, text: 'Strong' }
        ];
        
        return levels[Math.min(score, 4)];
    }

    // ===========================
    // PASSWORD MATCH VALIDATOR
    // ===========================
    if (confirmPassword && password) {
        confirmPassword.addEventListener('input', function() {
            if (this.value && this.value !== password.value) {
                this.style.borderColor = '#ef4444';
            } else if (this.value && this.value === password.value) {
                this.style.borderColor = '#10C85A';
            } else {
                this.style.borderColor = '#e5e7eb';
            }
        });
    }

    // ===========================
    // PREVENT DOUBLE SUBMIT
    // ===========================
    const form = document.getElementById('registerForm');
    if (form) {
        form.addEventListener('submit', function(e) {
            const submitBtn = this.querySelector('button[type="submit"]');
            if (submitBtn && !submitBtn.disabled) {
                submitBtn.dataset.originalText = submitBtn.innerHTML;
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fa-solid fa-spinner fa-spin"></i> Creating Account...';
                
                setTimeout(() => {
                    submitBtn.disabled = false;
                    submitBtn.innerHTML = submitBtn.dataset.originalText;
                }, 10000);
            }
        });
    }

    // ===========================
    // AUTO-DISMISS ALERTS
    // ===========================
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'all 0.3s ease';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 300);
        }, 5000);
    });

    // ===========================
    // EMAIL VALIDATION
    // ===========================
    const emailInput = document.getElementById('email');
    if (emailInput) {
        emailInput.addEventListener('blur', function() {
            if (this.value && !/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(this.value)) {
                this.style.borderColor = '#ef4444';
            } else {
                this.style.borderColor = '#e5e7eb';
            }
        });
    }

})();
