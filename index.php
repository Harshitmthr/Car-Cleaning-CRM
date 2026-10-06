<?php

/**
 * Doorstep Car Cleaning CRM
 * Main entry point
 */

date_default_timezone_set('Asia/Kolkata');

// Autoloader setup (simple custom autoloader since no composer is allowed)
spl_autoload_register(function ($class) {
    // Convert namespace separators to directory separators
    $classPath = str_replace('\\', DIRECTORY_SEPARATOR, $class);
    $file = __DIR__ . DIRECTORY_SEPARATOR . $classPath . '.php';

    if (file_exists($file)) {
        require_once $file;
    }
});

// Determine dynamic base URL
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? 'https' : 'http';
if (isset($_SERVER['HTTP_X_FORWARDED_PROTO'])) {
    $protocol = $_SERVER['HTTP_X_FORWARDED_PROTO'];
}
$host = $_SERVER['HTTP_HOST'] ?? 'localhost';
$scriptName = dirname($_SERVER['SCRIPT_NAME']);
// Normalize path to not have trailing slash unless it's root
$scriptName = ($scriptName === '/' || $scriptName === '\\') ? '' : str_replace('\\', '/', $scriptName);
$baseUrl = $protocol . '://' . $host . $scriptName;

define('BASE_URL', $baseUrl);
define('ROOT_DIR', __DIR__);

// Error reporting for dev (should be disabled in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);

// Load the configuration file if it exists (created by install.php)
if (file_exists(__DIR__ . '/config.php')) {
    require_once __DIR__ . '/config.php';
} else {
    // If not installed, redirect to installer if it exists
    if (file_exists(__DIR__ . '/install.php')) {
        // Prevent infinite loop if already on install.php or being loaded via router
        $currentFile = basename($_SERVER['SCRIPT_FILENAME'] ?? '');
        $requestUri = $_SERVER['REQUEST_URI'] ?? '';

        if ($currentFile !== 'install.php' && strpos($requestUri, 'install.php') === false) {
            header('Location: ' . BASE_URL . '/install.php');
            exit;
        }
    } else {
        die("System not configured and installer not found.");
    }
}

// Start the application
use app\Core\Application;

$app = new Application();
$app->run();
