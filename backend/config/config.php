<?php
// Security & Configuration Settings

define('SITE_URL', 'http://localhost');
define('API_URL', SITE_URL . '/backend/api');
define('ADMIN_PANEL_URL', SITE_URL . '/admin');

// Secret Key for Password Hashing
define('SECRET_KEY', 'your-secret-key-change-this');

// Enable error reporting (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// CORS Headers
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');
header('Content-Type: application/json; charset=utf-8');

// Session Configuration
session_start();
session_set_cookie_params(array(
    'lifetime' => 86400 * 7, // 7 days
    'path' => '/',
    'httponly' => true,
    'secure' => false, // Set to true in production with HTTPS
    'samesite' => 'Strict'
));
?>