<?php
/**
 * Barcode Generator - Admin Setup & Validation
 * Use this file to validate and fix admin login issues
 */

require_once '../includes/config.php';

// Prevent running in production (optional security)
$allowSetup = true; // Set to false after setup is complete

if (!$allowSetup) {
    die("Setup disabled for security. Edit this file to enable.");
}

$message = '';
$error = '';
$debugInfo = [];

// Default admin credentials
$defaultUsername = 'QRCG';
$defaultPassword = 'MasumAhmed@10';
$defaultEmail = 'msa.masum.bd@gmail.com';

// Function to check admin user
function checkAdminUser($username) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE username = ? OR email = ?");
        $stmt->execute([$username, $username]);
        return $stmt->fetch();
    } catch(Exception $e) {
        return false;
    }
}

// Function to create/update admin user
function createAdminUser($username, $email, $password) {
    global $pdo;
    try {
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);
        
        // Check if user exists
        $existing = checkAdminUser($username);
        
        if ($existing) {
            // Update existing user
            $stmt = $pdo->prepare("UPDATE admin_users SET email = ?, password = ?, is_active = 1, login_attempts = 0 WHERE username = ?");
            $result = $stmt->execute([$email, $hashedPassword, $username]);
            return ['success' => $result, 'action' => 'updated', 'user_id' => $existing['id']];
        } else {
            // Create new user
            $stmt = $pdo->prepare("INSERT INTO admin_users (username, email, password, is_active) VALUES (?, ?, ?, 1)");
            $result = $stmt->execute([$username, $email, $hashedPassword]);
            return ['success' => $result, 'action' => 'created', 'user_id' => $pdo->lastInsertId()];
        }
    } catch(Exception $e) {
        return ['success' => false, 'error' => $e->getMessage()];
    }
}

// Function to test login
function testLogin($username, $password) {
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM admin_users WHERE (username = ? OR email = ?) AND is_active = 1");
        $stmt->execute([$username, $username]);
        $user = $stmt->fetch();
        
        if (!$user) {
            return ['success' => false, 'message' => 'User not found or inactive'];
        }
        
        if (password_verify($password, $user['password'])) {
            return ['success' => true, 'message' => 'Login successful', 'user' => $user];
        } else {
            return ['success' => false, 'message' => 'Password verification failed'];
        }
    } catch(Exception $e) {
        return ['success' => false, 'message' => 'Database error: ' . $e->getMessage()];
    }
}

// Handle form submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';
    
    switch ($action) {
        case 'check_user':
            $username = trim($_POST['username'] ?? $defaultUsername);
            $user = checkAdminUser($username);
            
            if ($user) {
                $debugInfo[] = "✓ User found in database";
                $debugInfo[] = "ID: " . $user['id'];
                $debugInfo[] = "Username: " . $user['username'];
                $debugInfo[] = "Email: " . $user['email'];
                $debugInfo[] = "Active: " . ($user['is_active'] ? 'Yes' : 'No');
                $debugInfo[] = "Login Attempts: " . $user['login_attempts'];
                $debugInfo[] = "Last Login: " . ($user['last_login'] ?: 'Never');
                $debugInfo[] = "Password Hash: " . substr($user['password'], 0, 20) . "...";
                $message = "User information retrieved successfully";
            } else {
                $error = "User not found in database";
            }
            break;
            
        case 'create_user':
            $username = trim($_POST['username'] ?? $defaultUsername);
            $email = trim($_POST['email'] ?? $defaultEmail);
            $password = $_POST['password'] ?? $defaultPassword;
            
            $result = createAdminUser($username, $email, $password);
            
            if ($result['success']) {
                $message = "Admin user {$result['action']} successfully! User ID: {$result['user_id']}";
                $debugInfo[] = "✓ User {$result['action']} with ID: {$result['user_id']}";
                $debugInfo[] = "✓ Password hashed and stored";
                $debugInfo[] = "✓ Account activated";
            } else {
                $error = "Failed to create/update user" . (isset($result['error']) ? ": " . $result['error'] : "");
            }
            break;
            
        case 'test_login':
            $username = trim($_POST['username'] ?? $defaultUsername);
            $password = $_POST['password'] ?? $defaultPassword;
            
            $result = testLogin($username, $password);
            
            if ($result['success']) {
                $message = "✓ Login test successful! You can now login normally.";
                $debugInfo[] = "✓ User found and active";
                $debugInfo[] = "✓ Password verification passed";
                $debugInfo[] = "✓ Login should work now";
            } else {
                $error = "✗ Login test failed: " . $result['message'];
                $debugInfo[] = "✗ Login test failed";
                $debugInfo[] = "Reason: " . $result['message'];
            }
            break;
            
        case 'reset_attempts':
            $username = trim($_POST['username'] ?? $defaultUsername);
            try {
                $stmt = $pdo->prepare("UPDATE admin_users SET login_attempts = 0 WHERE username = ? OR email = ?");
                $result = $stmt->execute([$username, $username]);
                
                if ($result) {
                    $message = "Login attempts reset successfully";
                } else {
                    $error = "Failed to reset login attempts";
                }
            } catch(Exception $e) {
                $error = "Error resetting attempts: " . $e->getMessage();
            }
            break;
    }
}

// Get current admin users
try {
    $stmt = $pdo->prepare("SELECT id, username, email, is_active, login_attempts, last_login, created_at FROM admin_users ORDER BY id");
    $stmt->execute();
    $allUsers = $stmt->fetchAll();
} catch(Exception $e) {
    $allUsers = [];
    $debugInfo[] = "Error fetching users: " . $e->getMessage();
}

// Check database tables
try {
    $stmt = $pdo->prepare("SHOW TABLES LIKE 'admin_users'");
    $stmt->execute();
    $tableExists = $stmt->fetch() ? true : false;
} catch(Exception $e) {
    $tableExists = false;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Setup & Validation - Barcode Generator</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: #f5f7fa; 
            color: #2d3748; 
            line-height: 1.6;
        }
        .container { 
            max-width: 1000px; 
            margin: 20px auto; 
            padding: 0 20px; 
        }
        .header {
            background: linear-gradient(135deg, #5D5CDE 0%, #4A49B8 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            text-align: center;
        }
        .card {
            background: white;
            border-radius: 12px;
            padding: 25px;
            margin-bottom: 20px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            border: 1px solid #e2e8f0;
        }
        .card h3 {
            color: #2d3748;
            margin-bottom: 20px;
            font-size: 1.3rem;
            font-weight: 600;
        }
        .alert {
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
            font-weight: 500;
        }
        .alert-success {
            background: #f0fff4;
            color: #22543d;
            border: 1px solid #9ae6b4;
        }
        .alert-error {
            background: #fed7d7;
            color: #c53030;
            border: 1px solid #feb2b2;
        }
        .form-group {
            margin-bottom: 20px;
        }
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
            color: #4a5568;
        }
        .form-control {
            width: 100%;
            padding: 12px 15px;
            border: 2px solid #e2e8f0;
            border-radius: 8px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
        }
        .form-control:focus {
            outline: none;
            border-color: #5D5CDE;
            box-shadow: 0 0 0 3px rgba(93, 92, 222, 0.1);
        }
        .btn {
            padding: 12px 24px;
            border: none;
            border-radius: 8px;
            font-size: 1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            margin-right: 10px;
            margin-bottom: 10px;
        }
        .btn-primary {
            background: #5D5CDE;
            color: white;
        }
        .btn-primary:hover {
            background: #4A49B8;
            transform: translateY(-1px);
        }
        .btn-success {
            background: #38a169;
            color: white;
        }
        .btn-success:hover {
            background: #2f855a;
        }
        .btn-warning {
            background: #d69e2e;
            color: white;
        }
        .btn-warning:hover {
            background: #b7791f;
        }
        .btn-danger {
            background: #e53e3e;
            color: white;
        }
        .btn-danger:hover {
            background: #c53030;
        }
        .debug-info {
            background: #f7fafc;
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            padding: 15px;
            margin-top: 15px;
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
        }
        .debug-info div {
            margin: 5px 0;
            padding: 3px 0;
        }
        .table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table th, .table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #e2e8f0;
        }
        .table th {
            background: #f7fafc;
            font-weight: 600;
            color: #4a5568;
        }
        .status-active { color: #38a169; font-weight: 600; }
        .status-inactive { color: #e53e3e; font-weight: 600; }
        .grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        @media (max-width: 768px) {
            .grid { grid-template-columns: 1fr; }
            .container { padding: 0 15px; }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1><i class="fas fa-tools"></i> Barcode Generator - Admin Setup</h1>
            <p>Diagnose and fix admin login issues</p>
        </div>

        <!-- Messages -->
        <?php if ($message): ?>
            <div class="alert alert-success">
                <i class="fas fa-check-circle"></i> <?php echo htmlspecialchars($message); ?>
            </div>
        <?php endif; ?>

        <?php if ($error): ?>
            <div class="alert alert-error">
                <i class="fas fa-exclamation-triangle"></i> <?php echo htmlspecialchars($error); ?>
            </div>
        <?php endif; ?>

        <!-- Database Status -->
        <div class="card">
            <h3><i class="fas fa-database"></i> Database Status</h3>
            <div class="debug-info">
                <div><strong>Database Connection:</strong> <?php echo $pdo ? '✓ Connected' : '✗ Failed'; ?></div>
                <div><strong>Admin Users Table:</strong> <?php echo $tableExists ? '✓ Exists' : '✗ Missing'; ?></div>
                <div><strong>Database Host:</strong> <?php echo DB_HOST; ?></div>
                <div><strong>Database Name:</strong> <?php echo DB_NAME; ?></div>
                <div><strong>Total Admin Users:</strong> <?php echo count($allUsers); ?></div>
            </div>
        </div>

        <div class="grid">
            <!-- User Management -->
            <div class="card">
                <h3><i class="fas fa-user-cog"></i> User Management</h3>
                
                <!-- Check User Form -->
                <form method="POST" style="margin-bottom: 20px;">
                    <input type="hidden" name="action" value="check_user">
                    <div class="form-group">
                        <label>Check Username/Email:</label>
                        <input type="text" name="username" class="form-control" value="<?php echo $defaultUsername; ?>" placeholder="Enter username or email">
                    </div>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-search"></i> Check User
                    </button>
                </form>

                <!-- Create/Update User Form -->
                <form method="POST" style="margin-bottom: 20px;">
                    <input type="hidden" name="action" value="create_user">
                    <div class="form-group">
                        <label>Username:</label>
                        <input type="text" name="username" class="form-control" value="<?php echo $defaultUsername; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Email:</label>
                        <input type="email" name="email" class="form-control" value="<?php echo $defaultEmail; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="text" name="password" class="form-control" value="<?php echo $defaultPassword; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-user-plus"></i> Create/Update Admin
                    </button>
                </form>
            </div>

            <!-- Login Testing -->
            <div class="card">
                <h3><i class="fas fa-sign-in-alt"></i> Login Testing</h3>
                
                <!-- Test Login Form -->
                <form method="POST" style="margin-bottom: 20px;">
                    <input type="hidden" name="action" value="test_login">
                    <div class="form-group">
                        <label>Username/Email:</label>
                        <input type="text" name="username" class="form-control" value="<?php echo $defaultUsername; ?>" required>
                    </div>
                    <div class="form-group">
                        <label>Password:</label>
                        <input type="text" name="password" class="form-control" value="<?php echo $defaultPassword; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-key"></i> Test Login
                    </button>
                </form>

                <!-- Reset Login Attempts -->
                <form method="POST">
                    <input type="hidden" name="action" value="reset_attempts">
                    <div class="form-group">
                        <label>Reset Login Attempts for:</label>
                        <input type="text" name="username" class="form-control" value="<?php echo $defaultUsername; ?>" required>
                    </div>
                    <button type="submit" class="btn btn-danger">
                        <i class="fas fa-undo"></i> Reset Attempts
                    </button>
                </form>
            </div>
        </div>

        <!-- Debug Information -->
        <?php if (!empty($debugInfo)): ?>
            <div class="card">
                <h3><i class="fas fa-bug"></i> Debug Information</h3>
                <div class="debug-info">
                    <?php foreach ($debugInfo as $info): ?>
                        <div><?php echo htmlspecialchars($info); ?></div>
                    <?php endforeach; ?>
                </div>
            </div>
        <?php endif; ?>

        <!-- Current Users -->
        <?php if (!empty($allUsers)): ?>
            <div class="card">
                <h3><i class="fas fa-users"></i> Current Admin Users</h3>
                <table class="table">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Username</th>
                            <th>Email</th>
                            <th>Status</th>
                            <th>Login Attempts</th>
                            <th>Last Login</th>
                            <th>Created</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($allUsers as $user): ?>
                            <tr>
                                <td><?php echo $user['id']; ?></td>
                                <td><strong><?php echo htmlspecialchars($user['username']); ?></strong></td>
                                <td><?php echo htmlspecialchars($user['email']); ?></td>
                                <td class="<?php echo $user['is_active'] ? 'status-active' : 'status-inactive'; ?>">
                                    <?php echo $user['is_active'] ? 'Active' : 'Inactive'; ?>
                                </td>
                                <td><?php echo $user['login_attempts']; ?></td>
                                <td><?php echo $user['last_login'] ?: 'Never'; ?></td>
                                <td><?php echo date('Y-m-d H:i', strtotime($user['created_at'])); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>

        <!-- Quick Actions -->
        <div class="card">
            <h3><i class="fas fa-rocket"></i> Quick Actions</h3>
            <a href="login.php" class="btn btn-primary">
                <i class="fas fa-sign-in-alt"></i> Go to Login Page
            </a>
            <a href="index.php" class="btn btn-success">
                <i class="fas fa-tachometer-alt"></i> Go to Dashboard
            </a>
        </div>

        <!-- Footer -->
        <div style="text-align: center; margin: 40px 0; color: #718096;">
            <p><strong>Security Notice:</strong> Delete or disable this file after setup is complete!</p>
            <p>© 2025 Barcode Generator - Admin Setup Tool</p>
        </div>
    </div>
</body>
</html>