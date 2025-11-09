<?php
/**
 * BarCode Generator - Admin Login Page (FIXED VERSION)
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';

$error = '';
$success = '';

// Redirect if already logged in
if (isAdminLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Handle login
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';
    
    if (empty($username) || empty($password)) {
        $error = 'Please enter both username and password';
    } else {
        $result = loginAdmin($username, $password);
        if ($result['success']) {
            header('Location: index.php');
            exit;
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Login - Barcode Generator</title>
    
    <!-- Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        html, body {
            height: 100%;
            width: 100%;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }
        
        .login-container {
            background: #ffffff;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
            overflow: hidden;
            width: 100%;
            max-width: 450px;
            position: relative;
        }
        
        .login-header {
            background: linear-gradient(135deg, #4f46e5 0%, #7c3aed 100%);
            color: white;
            padding: 50px 30px 40px;
            text-align: center;
            position: relative;
            overflow: hidden;
            border-radius: 20px 20px 0 0;
        }
        
        .login-header::before {
            content: '';
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: linear-gradient(90deg, 
                rgba(255,255,255,0) 0%, 
                rgba(255,255,255,0.1) 20%, 
                rgba(255,255,255,0.1) 30%, 
                rgba(255,255,255,0) 50%, 
                rgba(0,0,0,0.1) 70%, 
                rgba(0,0,0,0.1) 80%, 
                rgba(0,0,0,0) 100%
            );
            background-size: 200% 100%;
            animation: barcodeScan 3s linear infinite;
            transform: rotate(30deg);
            pointer-events: none;
        }
        
        @keyframes barcodeScan {
            0% { background-position: 200% 50%; }
            100% { background-position: -100% 50%; }
        }
        
        .login-header i {
            font-size: 4rem;
            margin-bottom: 15px;
            opacity: 0.95;
            text-shadow: 0 4px 6px rgba(0,0,0,0.1);
            position: relative;
            z-index: 1;
            background: rgba(255,255,255,0.15);
            width: 90px;
            height: 90px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 12px;
            backdrop-filter: blur(5px);
            border: 2px solid rgba(255,255,255,0.2);
            transform: rotate(-90deg);
        }
        
        .login-header h1 {
            font-size: 2.2rem;
            font-weight: 800;
            margin-bottom: 8px;
            position: relative;
            z-index: 1;
            text-shadow: 0 2px 4px rgba(0,0,0,0.1);
            letter-spacing: 1px;
            font-family: 'Courier New', monospace;
            text-transform: uppercase;
        }
        
        .login-header p {
            opacity: 0.95;
            font-size: 1.05rem;
            max-width: 320px;
            margin: 0 auto;
            position: relative;
            z-index: 1;
            font-weight: 400;
        }
        
        .login-form {
            padding: 40px 30px 30px;
            background: white;
        }
        
        .alert {
            padding: 16px;
            border-radius: 12px;
            margin-bottom: 25px;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border: 1px solid #fecaca;
        }
        
        .alert-success {
            background: #dcfce7;
            color: #16a34a;
            border: 1px solid #bbf7d0;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
            position: relative;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 0.5rem;
            color: #4a5568;
            font-weight: 500;
            font-size: 0.95rem;
        }
        
        .input-container {
            position: relative;
            width: 100%;
        }
        
        .form-control {
            width: 100%;
            padding: 0.75rem 1rem;
            border: 2px solid #e2e8f0;
            border-radius: 0.75rem;
            font-size: 1rem;
            transition: all 0.3s ease;
            background-color: #f8fafc;
        }
        
        .form-control:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            outline: none;
            background-color: #fff;
        }
        
        .password-input-wrapper {
            position: relative;
        }
        
        .toggle-password {
            position: absolute;
            right: 12px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #94a3b8;
            transition: color 0.2s;
            background: none;
            border: none;
            padding: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
        }
        
        .toggle-password:hover {
            color: #6366f1;
            background-color: #f1f5f9;
        }
        
        .form-control::placeholder {
            color: #9ca3af;
        }
        
        .input-icon {
            position: absolute;
            right: 16px;
            top: 50%;
            transform: translateY(-50%);
            color: #9ca3af;
            font-size: 1.1rem;
            pointer-events: none;
        }
        
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #5D5CDE 0%, #4A49B8 100%);
            color: white;
            border: none;
            padding: 18px 20px;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: all 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin-top: 10px;
        }
        
        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(93, 92, 222, 0.3);
        }
        
        .btn-login:active {
            transform: translateY(0);
        }
        
        .btn-login:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }
        
        .default-creds {
            background: linear-gradient(135deg, #f8fafc 0%, #e2e8f0 100%);
            border: 1px solid #e2e8f0;
            padding: 20px;
            border-radius: 12px;
            margin-top: 25px;
            font-size: 0.85rem;
        }
        
        .default-creds h4 {
            color: #374151;
            margin-bottom: 15px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .cred-row {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 10px 0;
            padding: 8px 0;
            border-bottom: 1px solid rgba(203, 213, 225, 0.5);
        }
        
        .cred-row:last-child {
            border-bottom: none;
        }
        
        .cred-label {
            color: #64748b;
            font-weight: 500;
        }
        
        .cred-value {
            color: #1e293b;
            font-weight: 700;
            font-family: 'Courier New', monospace;
            background: #e5e7eb;
            padding: 4px 8px;
            border-radius: 6px;
            font-size: 0.8rem;
        }
        
        .login-footer {
            padding: 25px 30px;
            background: #f9fafb;
            text-align: center;
            font-size: 0.85rem;
            color: #6b7280;
            border-top: 1px solid #e5e7eb;
        }
        
        .warning-note {
            background: #fef3c7;
            color: #d97706;
            padding: 12px;
            border-radius: 8px;
            margin-top: 12px;
            font-size: 0.8rem;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Responsive */
        @media (max-width: 480px) {
            .login-container {
                margin: 10px;
                max-width: none;
            }
            
            .login-header {
                padding: 30px 20px 25px;
            }
            
            .login-form {
                padding: 30px 20px 25px;
            }
            
            .login-footer {
                padding: 20px;
            }
        }
        
        /* Force visibility */
        input[type="text"], 
        input[type="password"] {
            -webkit-appearance: none !important;
            -moz-appearance: none !important;
            appearance: none !important;
            opacity: 1 !important;
            visibility: visible !important;
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Header -->
        <div class="login-header">
            <i class="fas fa-barcode"></i>
            <h1>Admin Panel</h1>
            <p>Professional Barcode Generator</p>
        </div>
        
        <!-- Login Form -->
        <div class="login-form">
            <!-- Error/Success Messages -->
            <?php if ($error): ?>
                <div class="alert alert-error">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span><?php echo htmlspecialchars($error, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php endif; ?>
            
            <?php if ($success): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle"></i>
                    <span><?php echo htmlspecialchars($success, ENT_QUOTES, 'UTF-8'); ?></span>
                </div>
            <?php endif; ?>
            
            <!-- Login Form -->
            <form method="POST" action="" id="loginForm">
                <!-- Username Field -->
                <div class="form-group">
                    <label for="username">Username or Email</label>
                    <div class="input-container">
                        <input 
                            type="text" 
                            id="username" 
                            name="username" 
                            class="form-control"
                            value="<?php echo htmlspecialchars($_POST['username'] ?? '', ENT_QUOTES, 'UTF-8'); ?>"
                            placeholder="Enter your username or email"
                            required
                            autocomplete="username"
                            autofocus>
                        <i class="fas fa-user input-icon"></i>
                    </div>
                </div>
                
                <!-- Password Field -->
                <div class="form-group">
                    <label for="password">Password</label>
                    <div class="password-input-wrapper">
                        <input 
                            type="password" 
                            id="password" 
                            name="password" 
                            class="form-control"
                            placeholder="Enter your password"
                            required
                            autocomplete="current-password">
                        <i class="fas fa-lock input-icon"></i>
                        <button type="button" class="toggle-password" aria-label="Toggle password visibility">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                </div>
                
                <!-- Remember Me -->
                <div class="form-group remember-me">
                    <label class="checkbox-container">
                        <input type="checkbox" name="remember_me" value="1" id="remember_me">
                        <span class="checkmark"></span>
                        <span class="remember-text">Remember me</span>
                    </label>
                </div>
                
                <!-- Login Button -->
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="fas fa-sign-in-alt"></i>
                    <span id="btnText">Login to Dashboard</span>
                </button>
            </form>
            
            <!-- Default Credentials -->
            <div class="default-creds">
                <h4>
                    <i class="fas fa-info-circle"></i>
                    Default Login Credentials
                </h4>
                
                <div class="cred-row">
                    <span class="cred-label">Username:</span>
                    <span class="cred-value">QRCG</span>
                </div>
                
                <div class="cred-row">
                    <span class="cred-label">Password:</span>
                    <span class="cred-value">MasumAhmed@10</span>
                </div>
                
                <div class="cred-row">
                    <span class="cred-label">Email:</span>
                    <span class="cred-value">msa.masum.bd@gmail.com</span>
                </div>
                
                <div class="warning-note">
                    <i class="fas fa-exclamation-triangle"></i>
                    <span>Change these credentials after first login!</span>
                </div>
            </div>
        </div>
        
        <!-- Footer -->
        <div class="login-footer">
            <p>&copy; 2025 Barcode Generator. All rights reserved.</p>
        </div>
    </div>
    
    <!-- JavaScript -->
    <script>
        // Auto-focus username field and setup password toggle
        document.addEventListener('DOMContentLoaded', function() {
            const usernameField = document.getElementById('username');
            const passwordField = document.getElementById('password');
            const togglePassword = document.querySelector('.toggle-password');
            
            // Auto-focus username field
            if (usernameField) {
                usernameField.focus();
            }
            
            // Toggle password visibility if elements exist
            if (togglePassword && passwordField) {
                const toggleIcon = togglePassword.querySelector('i');
                
                togglePassword.addEventListener('click', function(e) {
                    e.preventDefault();
                    const type = passwordField.type === 'password' ? 'text' : 'password';
                    passwordField.type = type;
                    
                    // Toggle icon
                    toggleIcon.classList.toggle('fa-eye');
                    toggleIcon.classList.toggle('fa-eye-slash');
                    
                    // Add focus to password field
                    passwordField.focus();
                });
            }
        });
        
        // Form submission with loading state
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const btn = document.getElementById('loginBtn');
            const btnText = document.getElementById('btnText');
            const btnIcon = btn.querySelector('i');
            
            // Disable button and show loading
            btn.disabled = true;
            btnIcon.className = 'fas fa-spinner fa-spin';
            btnText.textContent = 'Logging in...';
            
            // Re-enable if form validation fails
            setTimeout(() => {
                if (document.getElementById('username')) {
                    btn.disabled = false;
                    btnIcon.className = 'fas fa-sign-in-alt';
                    btnText.textContent = 'Login to Dashboard';
                }
            }, 3000);
        });
        
        // Quick fill for development (Ctrl+Shift+Q)
        document.addEventListener('keydown', function(e) {
            if (e.ctrlKey && e.shiftKey && e.key === 'Q') {
                document.getElementById('username').value = 'QRCG';
                document.getElementById('password').value = 'MasumAhmed@10';
                e.preventDefault();
            }
        });
        
        // Debug logging
        console.log('Login page loaded successfully');
        console.log('Username input:', document.getElementById('username'));
        console.log('Password input:', document.getElementById('password'));
        console.log('Login button:', document.getElementById('loginBtn'));
    </script>
</body>
</html>