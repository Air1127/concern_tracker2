// Form Validation JavaScript
document.addEventListener('DOMContentLoaded', function() {
    // Login form validation
    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        setupLoginValidation();
    }

    // Registration form validation
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        setupRegisterValidation();
    }

    function setupLoginValidation() {
        const studentIdEmailInput = document.getElementById('student_id_email');
        const passwordInput = document.getElementById('password');
        const studentIdEmailError = document.getElementById('student_id_email_error');
        const passwordError = document.getElementById('password_error');

        // Real-time validation
        studentIdEmailInput.addEventListener('input', () => validateStudentIdEmail(studentIdEmailInput, studentIdEmailError));
        passwordInput.addEventListener('input', () => validatePassword(passwordInput, passwordError));
        studentIdEmailInput.addEventListener('blur', () => validateStudentIdEmail(studentIdEmailInput, studentIdEmailError));
        passwordInput.addEventListener('blur', () => validatePassword(passwordInput, passwordError));

        // Form submission validation
        loginForm.addEventListener('submit', function(e) {
            const isStudentIdEmailValid = validateStudentIdEmail(studentIdEmailInput, studentIdEmailError);
            const isPasswordValid = validatePassword(passwordInput, passwordError);

            if (!isStudentIdEmailValid || !isPasswordValid) {
                e.preventDefault();
                showNotification('Please fix the errors before submitting.', 'error');
            }
        });
    }

    function setupRegisterValidation() {
        const studentIdInput = document.getElementById('student_id');
        const emailInput = document.getElementById('email');
        const courseInput = document.getElementById('course');
        const passwordInput = document.getElementById('password');
        const confirmPasswordInput = document.getElementById('confirm_password');
        const studentIdError = document.getElementById('student_id_error');
        const emailError = document.getElementById('email_error');
        const courseError = document.getElementById('course_error');
        const passwordError = document.getElementById('password_error');
        const confirmPasswordError = document.getElementById('confirm_password_error');

        // Real-time validation
        studentIdInput.addEventListener('input', () => validateStudentId(studentIdInput, studentIdError));
        emailInput.addEventListener('input', () => validateEmail(emailInput, emailError));
        courseInput.addEventListener('change', () => validateCourse(courseInput, courseError));
        passwordInput.addEventListener('input', () => validatePassword(passwordInput, passwordError));
        confirmPasswordInput.addEventListener('input', () => validateConfirmPassword(passwordInput, confirmPasswordInput, confirmPasswordError));

        studentIdInput.addEventListener('blur', () => validateStudentId(studentIdInput, studentIdError));
        emailInput.addEventListener('blur', () => validateEmail(emailInput, emailError));
        courseInput.addEventListener('blur', () => validateCourse(courseInput, courseError));
        passwordInput.addEventListener('blur', () => validatePassword(passwordInput, passwordError));
        confirmPasswordInput.addEventListener('blur', () => validateConfirmPassword(passwordInput, confirmPasswordInput, confirmPasswordError));

        // Form submission validation
        registerForm.addEventListener('submit', function(e) {
            const isStudentIdValid = validateStudentId(studentIdInput, studentIdError);
            const isEmailValid = validateEmail(emailInput, emailError);
            const isCourseValid = validateCourse(courseInput, courseError);
            const isPasswordValid = validatePassword(passwordInput, passwordError);
            const isConfirmPasswordValid = validateConfirmPassword(passwordInput, confirmPasswordInput, confirmPasswordError);

            if (!isStudentIdValid || !isEmailValid || !isCourseValid || !isPasswordValid || !isConfirmPasswordValid) {
                e.preventDefault();
                showNotification('Please fix the errors before submitting.', 'error');
            }
        });
    }

function validateStudentIdEmail(input, errorElement) {
        const value = input.value.trim();

        if (value === '') {
            showError(errorElement, 'Student ID or email is required');
            return false;
        }

        if (value.length < 3) {
            showError(errorElement, 'Must be at least 3 characters long');
            return false;
        }

        // Basic email validation if it contains @
        if (value.includes('@')) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            if (!emailRegex.test(value)) {
                showError(errorElement, 'Please enter a valid email address');
                return false;
            }
        } else {
            // Student ID validation: YYYY-MM-NNNNN format
            const studentIdRegex = /^\d{4}-\d{2}-\d{5}$/;
            if (!studentIdRegex.test(value)) {
                showError(errorElement, 'Student ID must be in format: YYYY-MM-NNNNN (e.g., 2024-08-01132)');
                return false;
            }
        }

        hideError(errorElement);
        return true;
    }

    function validatePassword(input, errorElement) {
        const value = input.value;

        if (value === '') {
            showError(errorElement, 'Password is required');
            return false;
        }

        if (value.length < 6) {
            showError(errorElement, 'Password must be at least 6 characters long');
            return false;
        }

        hideError(errorElement);
        return true;
    }

    function validateStudentId(input, errorElement) {
        const value = input.value.trim();

        if (value === '') {
            showError(errorElement, 'Student ID is required');
            return false;
        }

        // Check format: YYYY-MM-NNNNN (e.g., 2024-08-01132)
        const studentIdRegex = /^\d{4}-\d{2}-\d{5}$/;
        if (!studentIdRegex.test(value)) {
            showError(errorElement, 'Student ID must be in format: YYYY-MM-NNNNN (e.g., 2024-08-01132)');
            return false;
        }

        hideError(errorElement);
        return true;
    }

    function validateEmail(input, errorElement) {
        const value = input.value.trim();

        if (value === '') {
            showError(errorElement, 'Email is required');
            return false;
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(value)) {
            showError(errorElement, 'Please enter a valid email address');
            return false;
        }

        hideError(errorElement);
        return true;
    }

    function validateCourse(input, errorElement) {
        const value = input.value;

        if (value === '') {
            showError(errorElement, 'Please select a course');
            return false;
        }

        const validCourses = ['BSIT', 'BSBA', 'BSED'];
        if (!validCourses.includes(value)) {
            showError(errorElement, 'Please select a valid course');
            return false;
        }

        hideError(errorElement);
        return true;
    }

    function validateConfirmPassword(passwordInput, confirmInput, errorElement) {
        const passwordValue = passwordInput.value;
        const confirmValue = confirmInput.value;

        if (confirmValue === '') {
            showError(errorElement, 'Please confirm your password');
            return false;
        }

        if (passwordValue !== confirmValue) {
            showError(errorElement, 'Passwords do not match');
            return false;
        }

        hideError(errorElement);
        return true;
    }

    function showError(element, message) {
        element.textContent = message;
        element.style.display = 'block';
        element.parentElement.querySelector('input').classList.add('error');
    }

    function hideError(element) {
        element.textContent = '';
        element.style.display = 'none';
        element.parentElement.querySelector('input').classList.remove('error');
    }

    // Notification system
    function showNotification(message, type = 'info') {
        // Remove existing notifications
        const existingNotifications = document.querySelectorAll('.notification');
        existingNotifications.forEach(notification => notification.remove());

        // Create new notification
        const notification = document.createElement('div');
        notification.className = `notification ${type}`;
        notification.textContent = message;
        
        // Add styles
        notification.style.cssText = `
            position: fixed;
            top: 20px;
            right: 20px;
            padding: 15px 20px;
            border-radius: 8px;
            color: white;
            font-weight: 500;
            z-index: 1000;
            max-width: 300px;
            word-wrap: break-word;
            animation: slideIn 0.3s ease-out;
        `;
        
        // Set background color based on type
        switch(type) {
            case 'error':
                notification.style.background = '#ff4757';
                break;
            case 'success':
                notification.style.background = '#00b894';
                break;
            case 'warning':
                notification.style.background = '#fdcb6e';
                notification.style.color = '#333';
                break;
            default:
                notification.style.background = '#667eea';
        }
        
        document.body.appendChild(notification);
        
        // Auto remove after 5 seconds
        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.parentNode.removeChild(notification);
                }
            }, 300);
        }, 5000);
    }

    // Add CSS animations
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }
        
        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }
        
        .form-group input.error {
            border-color: #ff4757 !important;
            box-shadow: 0 0 0 3px rgba(255, 71, 87, 0.1) !important;
        }
        
        .form-group input.valid {
            border-color: #00b894 !important;
            box-shadow: 0 0 0 3px rgba(0, 184, 148, 0.1) !important;
        }
    `;
    document.head.appendChild(style);

    // Add loading state for form submission
    if (loginForm) {
        loginForm.addEventListener('submit', function() {
            const submitBtn = loginForm.querySelector('.login-btn');
            if (submitBtn) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Logging in...';
            }
        });
    }

    if (registerForm) {
        registerForm.addEventListener('submit', function() {
            const submitBtn = registerForm.querySelector('.login-btn');
            if (submitBtn) {
                submitBtn.classList.add('loading');
                submitBtn.disabled = true;
                submitBtn.textContent = 'Registering...';
            }
        });
    }

    // Password strength indicator (optional enhancement)
    if (passwordInput) {
        passwordInput.addEventListener('input', function() {
            const value = this.value;
            let strength = 0;

            if (value.length >= 8) strength++;
            if (value.length >= 12) strength++;
            if (/[a-z]/.test(value) && /[A-Z]/.test(value)) strength++;
            if (/[0-9]/.test(value)) strength++;
            if (/[^a-zA-Z0-9]/.test(value)) strength++;

            // You can uncomment this if you want to show password strength
            // showPasswordStrength(strength);
        });
    }

    // Auto-focus first input field
    if (loginForm) {
        const studentIdEmailInput = document.getElementById('student_id_email');
        const passwordInput = document.getElementById('password');
        if (studentIdEmailInput && studentIdEmailInput.value === '') {
            studentIdEmailInput.focus();
        } else if (passwordInput && passwordInput.value === '') {
            passwordInput.focus();
        }
    }

    if (registerForm) {
        const studentIdInput = document.getElementById('student_id');
        if (studentIdInput && studentIdInput.value === '') {
            studentIdInput.focus();
        }
    }

    // Remember me functionality
    const rememberCheckbox = document.getElementById('remember');
    if (rememberCheckbox) {
        // Check if username was remembered
        const rememberedUsername = getCookie('remember_username');
        if (rememberedUsername) {
            rememberCheckbox.checked = true;
        }
    }

    // Helper function to get cookies
    function getCookie(name) {
        const value = `; ${document.cookie}`;
        const parts = value.split(`; ${name}=`);
        if (parts.length === 2) return parts.pop().split(';').shift();
        return null;
    }

    // Add keyboard navigation
    document.addEventListener('keydown', function(e) {
        if (loginForm) {
            const studentIdEmailInput = document.getElementById('student_id_email');
            const passwordInput = document.getElementById('password');

            // Enter key to submit form when on any input
            if (e.key === 'Enter' && (e.target === usernameEmailInput || e.target === passwordInput)) {
                const isValid = validateStudentIdEmail(studentIdEmailInput, document.getElementById('student_id_email_error')) &&
                               validatePassword(passwordInput, document.getElementById('password_error'));
                if (isValid) {
                    loginForm.submit();
                }
            }

            // Escape key to clear form
            if (e.key === 'Escape') {
                studentIdEmailInput.value = '';
                passwordInput.value = '';
                hideError(document.getElementById('student_id_email_error'));
                hideError(document.getElementById('password_error'));
            }
        }

        if (registerForm) {
            const studentIdInput = document.getElementById('student_id');
            const emailInput = document.getElementById('email');
            const courseInput = document.getElementById('course');
            const passwordInput = document.getElementById('password');
            const confirmPasswordInput = document.getElementById('confirm_password');

            // Enter key to submit form when on any input
            if (e.key === 'Enter' && (e.target === studentIdInput || e.target === emailInput ||
                e.target === courseInput || e.target === passwordInput || e.target === confirmPasswordInput)) {
                const isValid = validateStudentId(studentIdInput, document.getElementById('student_id_error')) &&
                               validateEmail(emailInput, document.getElementById('email_error')) &&
                               validateCourse(courseInput, document.getElementById('course_error')) &&
                               validatePassword(passwordInput, document.getElementById('password_error')) &&
                               validateConfirmPassword(passwordInput, confirmPasswordInput, document.getElementById('confirm_password_error'));
                if (isValid) {
                    registerForm.submit();
                }
            }

            // Escape key to clear form
            if (e.key === 'Escape') {
                studentIdInput.value = '';
                emailInput.value = '';
                courseInput.value = '';
                passwordInput.value = '';
                confirmPasswordInput.value = '';
                hideError(document.getElementById('student_id_error'));
                hideError(document.getElementById('email_error'));
                hideError(document.getElementById('course_error'));
                hideError(document.getElementById('password_error'));
                hideError(document.getElementById('confirm_password_error'));
            }
        }
    });

    // Add smooth scroll behavior
    document.querySelectorAll('a[href^="#"]').forEach(anchor => {
        anchor.addEventListener('click', function (e) {
            e.preventDefault();
            const target = document.querySelector(this.getAttribute('href'));
            if (target) {
                target.scrollIntoView({
                    behavior: 'smooth',
                    block: 'start'
                });
            }
        });
    });

    // Initialize tooltips (if any)
    initializeTooltips();
});

function initializeTooltips() {
    // Simple tooltip implementation
    const tooltipElements = document.querySelectorAll('[data-tooltip]');
    
    tooltipElements.forEach(element => {
        element.addEventListener('mouseenter', function(e) {
            const tooltip = document.createElement('div');
            tooltip.className = 'tooltip';
            tooltip.textContent = this.getAttribute('data-tooltip');
            tooltip.style.cssText = `
                position: absolute;
                background: #333;
                color: white;
                padding: 5px 10px;
                border-radius: 4px;
                font-size: 12px;
                z-index: 1000;
                pointer-events: none;
                white-space: nowrap;
            `;
            
            document.body.appendChild(tooltip);
            
            const rect = this.getBoundingClientRect();
            tooltip.style.left = rect.left + (rect.width / 2) - (tooltip.offsetWidth / 2) + 'px';
            tooltip.style.top = rect.top - tooltip.offsetHeight - 5 + 'px';
            
            this.tooltip = tooltip;
        });
        
        element.addEventListener('mouseleave', function() {
            if (this.tooltip) {
                this.tooltip.remove();
                this.tooltip = null;
            }
        });
    });
}

// Export functions for potential use in other scripts
window.ValidationHelper = {
    showNotification: function(message, type) {
        // Reuse the notification function
        const event = new CustomEvent('showNotification', { detail: { message, type } });
        document.dispatchEvent(event);
    },
    
    validateEmail: function(email) {
        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        return emailRegex.test(email);
    },
    
    validateStudentId: function(studentId) {
        const studentIdRegex = /^\d{4}-\d{2}-\d{5}$/;
        return studentIdRegex.test(studentId);
    }
};
