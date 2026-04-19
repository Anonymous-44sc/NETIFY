{{-- resources/js/auth-modal.js --}}
class AuthModal {
    constructor() {
        this.modal = document.getElementById('authModalOverlay');
        this.closeBtn = document.getElementById('authModalClose');
        this.form = document.getElementById('authForm');
        this.submitBtn = document.getElementById('submitBtn');
        this.switchLinks = document.querySelectorAll('.switch-link');
        
        this.isRegisterMode = false;
        
        this.init();
    }
    
    init() {
        // Close modal events
        this.closeBtn.addEventListener('click', () => this.close());
        this.modal.addEventListener('click', (e) => {
            if (e.target === this.modal) this.close();
        });
        
        // Escape key to close
        document.addEventListener('keydown', (e) => {
            if (e.key === 'Escape' && this.modal.classList.contains('active')) {
                this.close();
            }
        });
        
        // Switch between login/register
        this.switchLinks.forEach(link => {
            link.addEventListener('click', (e) => {
                e.preventDefault();
                this.toggleMode();
            });
        });
        
        // Form submission
        this.form.addEventListener('submit', async (e) => {
            e.preventDefault();
            await this.handleSubmit();
        });
    }
    
    open(mode = 'login') {
        if (mode === 'register') {
            this.isRegisterMode = true;
            this.updateUI();
        }
        
        document.body.style.overflow = 'hidden';
        this.modal.classList.add('active');
        
        // Focus first input
        setTimeout(() => {
            const firstInput = this.form.querySelector('input');
            if (firstInput) firstInput.focus();
        }, 300);
    }
    
    close() {
        document.body.style.overflow = '';
        this.modal.classList.remove('active');
        
        // Reset to login mode
        if (this.isRegisterMode) {
            this.isRegisterMode = false;
            this.updateUI();
        }
    }
    
    toggleMode() {
        this.isRegisterMode = !this.isRegisterMode;
        this.updateUI();
    }
    
    updateUI() {
        const title = document.getElementById('authModalTitle');
        const subtitle = document.getElementById('authModalSubtitle');
        const emailLabel = document.getElementById('emailLabel');
        const submitBtn = document.getElementById('submitBtn');
        const switchText = document.getElementById('switchText');
        const nameField = document.getElementById('nameField');
        const confirmField = document.getElementById('confirmField');
        
        if (this.isRegisterMode) {
            // Register mode
            title.textContent = 'REGISTER TO';
            subtitle.textContent = 'Welcome to Netify Company!';
            emailLabel.textContent = 'Email Address';
            submitBtn.textContent = 'REGISTER';
            switchText.innerHTML = 'Already have an account? <a href="#" class="switch-link" data-mode="login">Login</a>';
            
            // Show extra fields
            nameField.style.display = 'block';
            confirmField.style.display = 'block';
            
            // Update placeholders
            const emailInput = this.form.querySelector('input[type="email"]');
            if (emailInput) emailInput.placeholder = 'you@example.com';
            
            // Update form action
            this.form.action = '/register';
            
        } else {
            // Login mode
            title.textContent = 'LOGIN TO';
            subtitle.textContent = 'Welcome back!';
            emailLabel.textContent = 'Username';
            submitBtn.textContent = 'LOGIN';
            switchText.innerHTML = 'Don\'t have an account? <a href="#" class="switch-link" data-mode="register">Register Now</a>';
            
            // Hide extra fields
            nameField.style.display = 'none';
            confirmField.style.display = 'none';
            
            // Update placeholders
            const emailInput = this.form.querySelector('input[type="email"]');
            if (emailInput) emailInput.placeholder = 'Enter your username';
            
            // Update form action
            this.form.action = '/login';
        }
    }
    
    async handleSubmit() {
        const formData = new FormData(this.form);
        this.submitBtn.disabled = true;
        this.submitBtn.textContent = this.isRegisterMode ? 'CREATING ACCOUNT...' : 'LOGGING IN...';
        this.submitBtn.style.opacity = '0.8';
        
        try {
            const response = await fetch(this.form.action, {
                method: 'POST',
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                },
                body: formData
            });
            
            const data = await response.json();
            
            if (response.ok) {
                // Success
                if (data.redirect) {
                    window.location.href = data.redirect;
                } else {
                    // Refresh page atau update UI
                    window.location.reload();
                }
            } else {
                // Show errors
                this.showErrors(data.errors || {});
                this.resetSubmitButton();
            }
            
        } catch (error) {
            console.error('Error:', error);
            this.resetSubmitButton();
        }
    }
    
    showErrors(errors) {
        // Remove existing error messages
        document.querySelectorAll('.error-message').forEach(el => el.remove());
        document.querySelectorAll('.form-input').forEach(el => el.classList.remove('error'));
        
        // Add new error messages
        for (const [field, messages] of Object.entries(errors)) {
            const input = this.form.querySelector(`[name="${field}"]`);
            if (input) {
                input.classList.add('error');
                const errorDiv = document.createElement('div');
                errorDiv.className = 'error-message';
                errorDiv.textContent = messages[0];
                errorDiv.style.color = '#ef4444';
                errorDiv.style.fontSize = '12px';
                errorDiv.style.marginTop = '4px';
                input.parentNode.appendChild(errorDiv);
            }
        }
    }
    
    resetSubmitButton() {
        this.submitBtn.disabled = false;
        this.submitBtn.textContent = this.isRegisterMode ? 'REGISTER' : 'LOGIN';
        this.submitBtn.style.opacity = '1';
    }
}

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    window.authModal = new AuthModal();
    
    // Example: Add login button to navbar
    const loginBtn = document.getElementById('loginButton');
    if (loginBtn) {
        loginBtn.addEventListener('click', (e) => {
            e.preventDefault();
            authModal.open('login');
        });
    }
    
    // Example: Add register button
    const registerBtn = document.getElementById('registerButton');
    if (registerBtn) {
        registerBtn.addEventListener('click', (e) => {
            e.preventDefault();
            authModal.open('register');
        });
    }
});