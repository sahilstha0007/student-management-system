<?php
// Start output buffering
ob_start();

// Load Composer autoloader
require_once __DIR__ . "/../vendor/autoload.php";

// Load environment variables
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
    $dotenv->load();
} catch (Throwable $e) {
    // If .env is missing, continue (environment might be set via Docker)
}

// Helper to get env vars reliably (checks $_ENV, $_SERVER, and getenv)
function env($key, $default = null)
{
    return $_ENV[$key] ?? ($_SERVER[$key] ?? getenv($key)) ?: $default;
}

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Error reporting - Force ON for debugging right now
error_reporting(E_ALL);
ini_set("display_errors", 1);

// Set timezone
date_default_timezone_set("UTC");

// Security headers
header("X-Frame-Options: DENY");
header("X-Content-Type-Options: nosniff");
header("X-XSS-Protection: 1; mode=block");
header("Referrer-Policy: strict-origin-when-cross-origin");

// Start application
use App\Core\App;

try {
    $app = new App();
} catch (Throwable $e) {
    http_response_code(500);

    echo '<div style="font-family:sans-serif; padding:20px; background:#ffebeb; border: 1px solid #ffcccc;">';
    echo "<h3>Application Error</h3>";
    echo "<p><strong>Message:</strong> " .
        htmlspecialchars($e->getMessage()) .
        "</p>";

    // Debug Info
    echo "<hr>";
    echo "<h4>Debug Information:</h4>";
    echo "<ul>";
    echo "<li><strong>APP_ENV:</strong> " .
        htmlspecialchars(env("APP_ENV", "Not Set")) .
        "</li>";
    echo "<li><strong>DB_HOST:</strong> " .
        htmlspecialchars(env("DB_HOST", "Not Set")) .
        "</li>";
    echo "<li><strong>DB_NAME:</strong> " .
        htmlspecialchars(env("DB_NAME", "Not Set")) .
        "</li>";
    echo "</ul>";
    echo "</div>";

    error_log("Application error: " . $e->getMessage());
}

// Flush output buffer
ob_end_flush();
