<?php
/**
 * Authentication Modal - Modern Design
 */
?>
<div class="modal-overlay" id="authModal">
    <div class="modal">
        <button class="modal-close" onclick="closeAuthModal()">&times;</button>
        
        <div class="modal-body">
            <div class="modal-brand">
                <span class="brand-icon">🌸</span>
                <h2>LAVENDER</h2>
            </div>
            
            <div class="modal-tabs">
                <button class="modal-tab active" data-tab="login" onclick="switchAuthTab('login')">Sign In</button>
                <button class="modal-tab" data-tab="register" onclick="switchAuthTab('register')">Create Account</button>
            </div>

            <!-- Login Form -->
            <form class="auth-form active" id="loginForm" onsubmit="handleLogin(event)">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <div id="loginError" class="alert alert-error" style="display: none;"></div>

                <div class="form-group">
                    <label for="loginEmail">Email</label>
                    <input type="email" id="loginEmail" name="email" class="form-control" placeholder="your@email.com" required>
                </div>

                <div class="form-group">
                    <label for="loginPassword">Password</label>
                    <input type="password" id="loginPassword" name="password" class="form-control" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn btn-primary">Sign In</button>
                <p class="auth-switch">Don't have an account? <a href="#" onclick="switchAuthTab('register')">Create one</a></p>
            </form>

            <!-- Register Form -->
            <form class="auth-form" id="registerForm" onsubmit="handleRegister(event)">
                <input type="hidden" name="csrf_token" value="<?php echo generateCsrfToken(); ?>">
                <div id="registerError" class="alert alert-error" style="display: none;"></div>
                <div id="registerSuccess" class="alert alert-success" style="display: none;"></div>

                <div class="form-group">
                    <label for="registerName">Full Name</label>
                    <input type="text" id="registerName" name="name" class="form-control" placeholder="John Doe" required>
                </div>

                <div class="form-group">
                    <label for="registerEmail">Email</label>
                    <input type="email" id="registerEmail" name="email" class="form-control" placeholder="your@email.com" required>
                </div>

                <div class="form-group">
                    <label for="registerPhone">Phone (10 digits)</label>
                    <input type="tel" id="registerPhone" name="phone" class="form-control" placeholder="9800000000" pattern="[0-9]{10}" required>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="registerPassword">Password</label>
                        <input type="password" id="registerPassword" name="password" class="form-control" placeholder="••••••••" required minlength="6">
                    </div>
                    <div class="form-group">
                        <label for="registerConfirm">Confirm</label>
                        <input type="password" id="registerConfirm" name="confirm_password" class="form-control" placeholder="••••••••" required>
                    </div>
                </div>

                <button type="submit" class="btn btn-primary">Create Account</button>
                <p class="auth-switch">Already have an account? <a href="#" onclick="switchAuthTab('login')">Sign In</a></p>
            </form>
        </div>
    </div>
</div>