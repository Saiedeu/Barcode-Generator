<?php
/**
 * Authentication Functions
 */

// Check if admin is logged in
function isAdminLoggedIn() {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Check if session is valid
    if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
        // Verify session security
        if ($_SESSION['user_agent'] !== ($_SERVER['HTTP_USER_AGENT'] ?? '') || 
            $_SESSION['ip_address'] !== ($_SERVER['REMOTE_ADDR'] ?? '')) {
            // Security check failed - possible session hijacking
            session_unset();
            session_destroy();
            return false;
        }
        return true;
    }
    
    // Check for remember me cookie
    if (empty($_SESSION['admin_logged_in']) && !empty($_COOKIE['remember_token'])) {
        return validateRememberMeToken();
    }
    
    return false;
}

// Validate remember me token
function validateRememberMeToken() {
    global $pdo;
    
    if (empty($_COOKIE['remember_token'])) {
        return false;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE remember_token = ? AND token_expires > NOW() AND is_active = 1");
        $stmt->execute([$_COOKIE['remember_token']]);
        $user = $stmt->fetch();
        
        if ($user) {
            // Start session
            if (session_status() === PHP_SESSION_NONE) {
                session_start();
            }
            
            // Regenerate session ID
            session_regenerate_id(true);
            
            // Set session data
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_email'] = $user['email'];
            $_SESSION['admin_login_time'] = time();
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
            
            // Update last login
            $stmt = $pdo->prepare("UPDATE admin_users SET last_login = CURRENT_TIMESTAMP, last_ip = ? WHERE id = ?");
            $stmt->execute([$_SERVER['REMOTE_ADDR'] ?? 'unknown', $user['id']]);
            
            return true;
        }
    } catch (Exception $e) {
        error_log("Remember me token validation failed: " . $e->getMessage());
    }
    
    // Clear invalid cookie
    setcookie('remember_token', '', time() - 3600, '/');
    return false;
}

// Get current admin user
function getCurrentAdmin() {
    if (!isAdminLoggedIn()) {
        return null;
    }
    
    return [
        'id' => $_SESSION['admin_id'] ?? 0,
        'username' => $_SESSION['admin_username'] ?? '',
        'email' => $_SESSION['admin_email'] ?? ''
    ];
}

// Login admin user
function loginAdmin($username, $password) {
    global $pdo;
    
    try {
        // Start session if not already started
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        
        // Check login attempts
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
        // Check login attempts
        if ($user['login_attempts'] >= MAX_LOGIN_ATTEMPTS) {
            return ['success' => false, 'message' => 'Account locked due to too many failed attempts'];
        }
        
        // Verify password
        if (password_verify($password, $user['password'])) {
            // Regenerate session ID to prevent session fixation
            session_regenerate_id(true);
            
            // Reset login attempts and update last login
            $stmt = $pdo->prepare("UPDATE admin_users SET login_attempts = 0, last_login = CURRENT_TIMESTAMP, last_ip = ? WHERE id = ?");
            $stmt->execute([$_SERVER['REMOTE_ADDR'] ?? 'unknown', $user['id']]);
            
            // Set session data
            $_SESSION = []; // Clear existing session data
            $_SESSION['admin_logged_in'] = true;
            $_SESSION['admin_id'] = $user['id'];
            $_SESSION['admin_username'] = $user['username'];
            $_SESSION['admin_email'] = $user['email'];
            $_SESSION['admin_login_time'] = time();
            $_SESSION['user_agent'] = $_SERVER['HTTP_USER_AGENT'] ?? '';
            $_SESSION['ip_address'] = $_SERVER['REMOTE_ADDR'] ?? '';
            
            // Set a persistent cookie if requested
            if (isset($_POST['remember_me']) && $_POST['remember_me'] === '1') {
                $token = bin2hex(random_bytes(32));
                $expires = time() + (30 * 24 * 60 * 60); // 30 days
                
                // Store the token in the database
                $stmt = $pdo->prepare("UPDATE admin_users SET remember_token = ?, token_expires = ? WHERE id = ?");
                $stmt->execute([$token, date('Y-m-d H:i:s', $expires), $user['id']]);
                
                // Set the cookie
                setcookie(
                    'remember_token',
                    $token,
                    [
                        'expires' => $expires,
                        'path' => '/',
                        'domain' => $_SERVER['HTTP_HOST'] ?? '',
                        'secure' => isset($_SERVER['HTTPS']),
                        'httponly' => true,
                        'samesite' => 'Lax'
                    ]
                );
            }
            
            return ['success' => true, 'message' => 'Login successful'];
        } else {
            // Increment login attempts
            $stmt = $pdo->prepare("UPDATE admin_users SET login_attempts = login_attempts + 1, last_attempt = CURRENT_TIMESTAMP WHERE id = ?");
            $stmt->execute([$user['id']]);
            
            return ['success' => false, 'message' => 'Invalid credentials'];
        }
        
    } catch(Exception $e) {
        error_log("loginAdmin error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Login error occurred'];
    }
}

// Logout admin user
function logoutAdmin() {
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Clear remember me token if exists
    if (!empty($_COOKIE['remember_token'])) {
        global $pdo;
        try {
            $pdo->prepare("UPDATE admin_users SET remember_token = NULL, token_expires = NULL WHERE id = ?")
                ->execute([$_SESSION['admin_id'] ?? 0]);
        } catch (Exception $e) {
            error_log("Error clearing remember token: " . $e->getMessage());
        }
        
        // Clear the cookie
        setcookie('remember_token', '', time() - 3600, '/', $_SERVER['HTTP_HOST'] ?? '', isset($_SERVER['HTTPS']), true);
    }
    
    // Clear session data
    $_SESSION = [];
    
    // Delete the session cookie
    if (ini_get("session.use_cookies")) {
        $params = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000,
            $params["path"], $params["domain"],
            $params["secure"], $params["httponly"]
        );
    }
    
    // Destroy the session
    session_unset();
    session_destroy();
    
    return true;
}

// Check session timeout
function checkSessionTimeout() {
    if (!isAdminLoggedIn()) {
        return false;
    }
    
    $loginTime = $_SESSION['admin_login_time'] ?? 0;
    $currentTime = time();
    
    // Check if session has timed out
    if (($currentTime - $loginTime) > SESSION_TIMEOUT) {
        logoutAdmin();
        return false;
    }
    
    // Update session time if more than 5 minutes have passed
    if (($currentTime - $loginTime) > 300) {
        $_SESSION['admin_login_time'] = $currentTime;
    }
    
    return true;
}

// Require admin login
function requireAdminLogin() {
    if (!checkSessionTimeout() || !isAdminLoggedIn()) {
        header('Location: login.php');
        exit;
    }
}
?>