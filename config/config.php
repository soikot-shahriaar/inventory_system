<?php
/**
 * Application Configuration
 * Contains general application settings and constants
 */

// Start session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Application constants
define('APP_NAME', 'Inventory Management System');
define('APP_VERSION', '1.0.0');

// Auto-detect base path from script location
$script_path = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
$path_parts = array_values(array_filter(explode('/', $script_path), function($part) {
    return !empty($part);
}));

// Detect if we're in inventory_system subdirectory
$base_path = '';
if (in_array('inventory_system', $path_parts)) {
    // Find inventory_system in path and get everything up to and including it
    $inventory_index = array_search('inventory_system', $path_parts);
    if ($inventory_index !== false) {
        $base_parts = array_slice($path_parts, 0, $inventory_index + 1);
        $base_path = '/' . implode('/', $base_parts);
    }
}
// If not found, base_path remains empty (root level)

// Remove trailing slashes
$base_path = rtrim($base_path, '/');

// Set base path constant
define('BASE_PATH', $base_path);

// Construct APP_URL
$protocol = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
// Remove port from host if present (to avoid localhost:8080)
$host = preg_replace('/:\d+$/', '', $host);
define('APP_URL', $protocol . '://' . $host . $base_path);

// Security settings
define('PASSWORD_MIN_LENGTH', 6);
define('SESSION_TIMEOUT', 3600); // 1 hour in seconds

// Pagination settings
define('PRODUCTS_PER_PAGE', 10);

// File upload settings
define('MAX_FILE_SIZE', 2097152); // 2MB in bytes
define('ALLOWED_IMAGE_TYPES', ['jpg', 'jpeg', 'png', 'gif']);

// Include database configuration
require_once __DIR__ . '/database.php';

/**
 * Check if user is logged in
 * @return bool Returns true if user is logged in, false otherwise
 */
function isLoggedIn() {
    return isset($_SESSION['user_id']) && !empty($_SESSION['user_id']);
}

/**
 * Get base URL for redirects
 * @param string $path Relative path from project root
 * @return string Full URL path
 */
function baseUrl($path = '') {
    $path = ltrim($path, '/\\');
    $base = BASE_PATH;
    
    if (empty($path)) {
        return $base;
    }
    
    // If path already includes pages/, use it as is
    if (strpos($path, 'pages/') === 0) {
        return $base . '/' . $path;
    }
    
    // Check current script location to determine context
    $current_script = str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME']));
    
    // If we're in pages directory, the path is relative to pages/
    if (strpos($current_script, '/pages') !== false || strpos($current_script, 'pages/') !== false) {
        // Path is relative to pages directory
        return $base . '/pages/' . $path;
    } else {
        // Path is relative to project root
        return $base . '/' . $path;
    }
}

/**
 * Redirect to a page
 * @param string $path Relative path to redirect to
 */
function redirect($path) {
    $url = baseUrl($path);
    header('Location: ' . $url);
    exit();
}

/**
 * Redirect to login page if user is not logged in
 */
function requireLogin() {
    if (!isLoggedIn()) {
        redirect('pages/login.php');
        exit();
    }
}

/**
 * Get current user information
 * @return array|null Returns user data array or null if not logged in
 */
function getCurrentUser() {
    if (!isLoggedIn()) {
        return null;
    }
    
    $pdo = getDBConnection();
    if (!$pdo) {
        return null;
    }
    
    try {
        $stmt = $pdo->prepare("SELECT id, username, email, first_name, last_name FROM users WHERE id = ?");
        $stmt->execute([$_SESSION['user_id']]);
        return $stmt->fetch();
    } catch (PDOException $e) {
        error_log("Error fetching current user: " . $e->getMessage());
        return null;
    }
}

/**
 * Sanitize input data
 * @param string $data Input data to sanitize
 * @return string Sanitized data
 */
function sanitizeInput($data) {
    $data = trim($data);
    $data = stripslashes($data);
    $data = htmlspecialchars($data);
    return $data;
}

/**
 * Generate CSRF token
 * @return string CSRF token
 */
function generateCSRFToken() {
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify CSRF token
 * @param string $token Token to verify
 * @return bool Returns true if token is valid, false otherwise
 */
function verifyCSRFToken($token) {
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Format currency
 * @param float $amount Amount to format
 * @return string Formatted currency string
 */
function formatCurrency($amount) {
    return '$' . number_format($amount, 2);
}

/**
 * Format date
 * @param string $date Date string to format
 * @return string Formatted date string
 */
function formatDate($date) {
    return date('M j, Y', strtotime($date));
}
?>

