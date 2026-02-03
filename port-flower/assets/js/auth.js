/**
 * Authentication JavaScript
 * Handles login/register modals and AJAX authentication
 */

// Open auth modal
function openAuthModal(tab = 'login') {
    const modal = document.getElementById('authModal');
    if (modal) {
        modal.classList.add('active');
        switchAuthTab(tab);
        document.body.style.overflow = 'hidden';
    }
}

// Close auth modal
function closeAuthModal() {
    const modal = document.getElementById('authModal');
    if (modal) {
        modal.classList.remove('active');
        document.body.style.overflow = '';
        
        // Clear error messages
        const loginErr = document.getElementById('loginError');
        const regErr = document.getElementById('registerError');
        const regSuccess = document.getElementById('registerSuccess');
        if (loginErr) { loginErr.style.display = 'none'; loginErr.textContent = ''; }
        if (regErr) { regErr.style.display = 'none'; regErr.textContent = ''; }
        if (regSuccess) { regSuccess.style.display = 'none'; regSuccess.textContent = ''; }
    }
}

// Switch between login and register tabs
function switchAuthTab(tab) {
    document.querySelectorAll('.modal-tab').forEach(t => {
        t.classList.toggle('active', t.dataset.tab === tab);
    });
    document.querySelectorAll('.auth-form').forEach(f => {
        f.classList.toggle('active', f.id === tab + 'Form');
    });
}

// Handle login form submission
async function handleLogin(event) {
    event.preventDefault();
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const errorDiv = document.getElementById('loginError');

    const email = document.getElementById('loginEmail').value;
    const password = document.getElementById('loginPassword').value;
    const csrfToken = form.querySelector('input[name="csrf_token"]').value;

    submitBtn.disabled = true;
    submitBtn.textContent = 'Signing in...';
    errorDiv.style.display = 'none';

    try {
        const response = await fetch('/port-flower/public/api/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'login', email, password, csrf_token: csrfToken })
        });
        
        // Check if response is ok
        if (!response.ok) {
            throw new Error('Server error: ' + response.status);
        }
        
        const text = await response.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('Invalid JSON response:', text);
            throw new Error('Server returned invalid response');
        }

        if (data.success) {
            // Close modal first, then reload
            closeAuthModal();
            submitBtn.textContent = 'Success! Redirecting...';
            setTimeout(() => {
                window.location.href = window.location.href.split('?')[0];
            }, 500);
        } else {
            errorDiv.textContent = data.message || 'Login failed';
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Sign In';
        }
    } catch (error) {
        console.error('Login error:', error);
        errorDiv.textContent = error.message || 'An error occurred. Please try again.';
        errorDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.textContent = 'Sign In';
    }
}

// Handle register form submission
async function handleRegister(event) {
    event.preventDefault();
    const form = event.target;
    const submitBtn = form.querySelector('button[type="submit"]');
    const errorDiv = document.getElementById('registerError');
    const successDiv = document.getElementById('registerSuccess');

    const name = document.getElementById('registerName').value;
    const email = document.getElementById('registerEmail').value;
    const phone = document.getElementById('registerPhone').value;
    const password = document.getElementById('registerPassword').value;
    const confirm = document.getElementById('registerConfirm').value;
    const csrfToken = form.querySelector('input[name="csrf_token"]').value;

    errorDiv.style.display = 'none';
    successDiv.style.display = 'none';

    // Validation
    if (!/^[0-9]{10}$/.test(phone)) {
        errorDiv.textContent = 'Phone must be exactly 10 digits';
        errorDiv.style.display = 'block';
        return;
    }
    if (password.length < 6) {
        errorDiv.textContent = 'Password must be at least 6 characters';
        errorDiv.style.display = 'block';
        return;
    }
    if (password !== confirm) {
        errorDiv.textContent = 'Passwords do not match';
        errorDiv.style.display = 'block';
        return;
    }

    submitBtn.disabled = true;
    submitBtn.textContent = 'Creating account...';

    try {
        const response = await fetch('/port-flower/public/api/auth.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify({ action: 'register', name, email, phone, password, csrf_token: csrfToken })
        });
        
        if (!response.ok) {
            throw new Error('Server error: ' + response.status);
        }
        
        const text = await response.text();
        let data;
        try {
            data = JSON.parse(text);
        } catch (e) {
            console.error('Invalid JSON response:', text);
            throw new Error('Server returned invalid response');
        }

        if (data.success) {
            successDiv.textContent = 'Account created! Redirecting...';
            successDiv.style.display = 'block';
            closeAuthModal();
            setTimeout(() => window.location.reload(), 1000);
        } else {
            errorDiv.textContent = data.message || 'Registration failed';
            errorDiv.style.display = 'block';
            submitBtn.disabled = false;
            submitBtn.textContent = 'Create Account';
        }
    } catch (error) {
        console.error('Register error:', error);
        errorDiv.textContent = error.message || 'An error occurred. Please try again.';
        errorDiv.style.display = 'block';
        submitBtn.disabled = false;
        submitBtn.textContent = 'Create Account';
    }
}

// Close modal on overlay click or escape
document.addEventListener('DOMContentLoaded', function () {
    const modal = document.getElementById('authModal');
    if (modal) {
        modal.addEventListener('click', e => { if (e.target === modal) closeAuthModal(); });
    }
    document.addEventListener('keydown', e => { if (e.key === 'Escape') closeAuthModal(); });
});
