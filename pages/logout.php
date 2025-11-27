<?php
/**
 * User Logout
 * Handles user logout and session cleanup
 */

require_once '../config/config.php';

// Destroy session and redirect to login
session_destroy();
redirect('login.php?message=logged_out');
?>

