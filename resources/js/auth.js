/**
 * Authentication Form Component
 * Alpine.js component for login form with validation and submission handling
 */

export default function authForm() {
    return {
        isLoading: false,
        form: {
            email: '',
            password: '',
            remember: false,
        },
        errors: {
            email: null,
            password: null,
            general: null,
        },

        /**
         * Handle form submission
         */
        async handleLogin() {
            this.isLoading = true;
            this.errors.general = null;

            try {
                // Validate form
                if (!this.validateForm()) {
                    this.isLoading = false;
                    return;
                }

                // Submit login request
                const response = await fetch('/login', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        email: this.form.email,
                        password: this.form.password,
                        remember: this.form.remember,
                    }),
                });

                const data = await response.json();

                if (!response.ok) {
                    // Handle validation errors
                    if (response.status === 422 && data.errors) {
                        Object.keys(data.errors).forEach(field => {
                            this.errors[field] = data.errors[field][0];
                        });
                    } else if (data.message) {
                        this.errors.general = data.message;
                    } else {
                        this.errors.general = 'An error occurred. Please try again.';
                    }
                    this.isLoading = false;
                    return;
                }

                // Success - redirect
                if (data.success && data.redirect) {
                    // Optional: Add smooth transition before redirect
                    await this.showSuccessMessage();
                    window.location.href = data.redirect;
                } else {
                    this.errors.general = data.message || 'Login failed. Please try again.';
                }
            } catch (error) {
                console.error('Login error:', error);
                this.errors.general = 'Network error. Please check your connection and try again.';
            } finally {
                this.isLoading = false;
            }
        },

        /**
         * Validate form inputs
         */
        validateForm() {
            let isValid = true;

            // Reset errors
            this.errors.email = null;
            this.errors.password = null;

            // Validate email
            if (!this.form.email) {
                this.errors.email = 'Email is required';
                isValid = false;
            } else if (!this.isValidEmail(this.form.email)) {
                this.errors.email = 'Please enter a valid email address';
                isValid = false;
            }

            // Validate password
            if (!this.form.password) {
                this.errors.password = 'Password is required';
                isValid = false;
            } else if (this.form.password.length < 6) {
                this.errors.password = 'Password must be at least 6 characters';
                isValid = false;
            }

            return isValid;
        },

        /**
         * Email validation helper
         */
        isValidEmail(email) {
            const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
            return emailRegex.test(email);
        },

        /**
         * Clear error for specific field
         */
        clearFieldError(field) {
            this.errors[field] = null;
        },

        /**
         * Show success message with animation
         */
        async showSuccessMessage() {
            return new Promise(resolve => {
                setTimeout(resolve, 500);
            });
        },

        /**
         * Handle form reset
         */
        resetForm() {
            this.form = {
                email: '',
                password: '',
                remember: false,
            };
            this.errors = {
                email: null,
                password: null,
                general: null,
            };
        },

        /**
         * Handle password visibility toggle
         */
        togglePasswordVisibility(fieldId) {
            const field = document.getElementById(fieldId);
            if (field) {
                field.type = field.type === 'password' ? 'text' : 'password';
            }
        },

        /**
         * Handle form input changes
         */
        handleInputChange(field) {
            this.errors[field] = null;
        },

        /**
         * Handle remember me checkbox
         */
        toggleRemember() {
            this.form.remember = !this.form.remember;
        },

        /**
         * Initialize form with auto-focus
         */
        init() {
            // Auto-focus email field
            setTimeout(() => {
                const emailField = document.getElementById('email');
                if (emailField) {
                    emailField.focus();
                }
            }, 100);

            // Handle Enter key for form submission
            this.$el.addEventListener('keypress', (e) => {
                if (e.key === 'Enter' && !this.isLoading) {
                    this.handleLogin();
                }
            });
        },
    };
}
