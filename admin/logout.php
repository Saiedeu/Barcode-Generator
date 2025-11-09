<?php
/**
 * Admin Logout Handler
 */

require_once '../includes/config.php';
require_once '../includes/auth.php';

// Perform logout
logoutAdmin();

// Redirect to login page
header('Location: login.php?message=logged_out');
exit;
?>