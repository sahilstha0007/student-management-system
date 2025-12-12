<?php
// backend/public/index.php

// 1. Output Buffering & Error Handling
ob_start();
ini_set("display_errors", 1);
error_reporting(E_ALL);

// 2. Load Composer
require_once __DIR__ . "/../vendor/autoload.php";

// 3. Load Environment (Safe Mode)
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
    $dotenv->safeLoad();
} catch (Throwable $e) {
    // Continue even if .env is missing
}

// 4. Session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// 5. Timezone & Headers
date_default_timezone_set("UTC");
header("X-Frame-Options: DENY");
header("X-XSS-Protection: 1; mode=block");

// 6. Run Application
use App\Core\App;

try {
    $app = new App();
} catch (Throwable $e) {
    // Catch Fatal Errors and display them nicely
    http_response_code(200);
    echo '<div style="font-family:sans-serif; background:#ffebeb; border:1px solid red; padding:20px; margin:20px;">';
    echo '<h2 style="color:red; margin-top:0;">System Error</h2>';
    echo "<p><strong>Message:</strong> " .
        htmlspecialchars($e->getMessage()) .
        "</p>";
    echo "<p><strong>File:</strong> " .
        $e->getFile() .
        " (Line " .
        $e->getLine() .
        ")</p>";
    echo '<pre style="background:white; padding:10px; overflow:auto;">' .
        $e->getTraceAsString() .
        "</pre>";
    echo "</div>";
    error_log($e->getMessage());
}

ob_end_flush();
