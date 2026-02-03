<?php
/**
 * Site Configuration
 */

// Error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Site settings
define('SITE_NAME', 'Flower Shop');
define('SITE_URL', '/port-flower/public/');
define('ADMIN_URL', '/port-flower/admin/');

// Paths
define('ROOT_PATH', dirname(__DIR__) . '/');
define('CONFIG_PATH', ROOT_PATH . 'config/');
define('INCLUDES_PATH', ROOT_PATH . 'includes/');
define('PUBLIC_PATH', ROOT_PATH . 'public/');
define('ASSETS_PATH', '/port-flower/assets/');

// Currency
define('CURRENCY_SYMBOL', 'Rs. ');

// Include required files
require_once CONFIG_PATH . 'database.php';
require_once INCLUDES_PATH . 'functions.php';
