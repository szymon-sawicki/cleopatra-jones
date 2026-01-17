<?php
/**
 * Cleopatra Jones - Luxury Experiences Website
 * Main Entry Point / Router
 */

declare(strict_types=1);

// Configuration
define('ROOT_PATH', __DIR__);
define('DATA_PATH', ROOT_PATH . '/data');
define('CACHE_PATH', ROOT_PATH . '/cache');
define('INCLUDES_PATH', ROOT_PATH . '/includes');
define('TEMPLATES_PATH', ROOT_PATH . '/templates');
define('BASE_URL', '/cleopatra-jones/public_html'); // Subfolder path within WordPress

// Supported languages
define('SUPPORTED_LANGUAGES', ['en', 'pl', 'es', 'de']);
define('DEFAULT_LANGUAGE', 'en');

// Start output buffering
ob_start();

// Set UTF-8 encoding
mb_internal_encoding('UTF-8');
header('Content-Type: text/html; charset=UTF-8');

// Error handling - graceful failures
set_exception_handler(function (Throwable $e) {
    error_log($e->getMessage());
    http_response_code(500);
    include TEMPLATES_PATH . '/error.php';
    exit;
});

// Load routing logic
require_once ROOT_PATH . '/routes.php';

// Get the request URI and parse it
$requestUri = $_SERVER['REQUEST_URI'] ?? '/';
$requestUri = strtok($requestUri, '?'); // Remove query string

// Strip the base URL prefix for routing
if (strpos($requestUri, BASE_URL) === 0) {
    $requestUri = substr($requestUri, strlen(BASE_URL));
}
$requestUri = rtrim($requestUri, '/');

// Handle the request
$router = new Router();
$router->dispatch($requestUri);

ob_end_flush();
