<?php
/**
 * Main Entry Point
 * Redirects users to appropriate page based on login status
 */

require_once 'config/config.php';

// Redirect based on login status
if (isLoggedIn()) {
    redirect('pages/dashboard.php');
} else {
    redirect('pages/login.php');
}
?>
