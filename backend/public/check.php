<?php
// backend/public/check.php
ini_set("display_errors", 1);
error_reporting(E_ALL);

echo '<div style="font-family: monospace; padding: 20px;">';
echo "<h1>System Health Check</h1>";

// 1. Check PHP Version
echo "<strong>1. PHP Version:</strong> " . phpversion() . " ✅<br><br>";

// 2. Load Environment
require_once __DIR__ . "/../vendor/autoload.php";

echo "<strong>2. Environment Loading:</strong><br>";
try {
    if (file_exists(__DIR__ . "/../.env")) {
        $dotenv = Dotenv\Dotenv::createImmutable(__DIR__ . "/../");
        $dotenv->load();
        echo "&nbsp;&nbsp;• .env file found and loaded. ✅<br>";
    } else {
        echo "&nbsp;&nbsp;• <span style='color:orange'>Warning: .env file NOT found.</span> (Relying on Docker Env vars)<br>";
    }
} catch (Throwable $e) {
    echo "&nbsp;&nbsp;• Error loading dotenv: " . $e->getMessage() . "<br>";
}

// Helper to find var
function get_debug_env($key)
{
    if (isset($_ENV[$key])) {
        return "Loaded from .env";
    }
    if (isset($_SERVER[$key])) {
        return "Loaded from Server/Docker";
    }
    if (getenv($key)) {
        return "Loaded from getenv";
    }
    return "<span style='color:red'>MISSING</span>";
}

// Debug specific variables
$dbHost =
    $_ENV["DB_HOST"] ?? ($_SERVER["DB_HOST"] ?? (getenv("DB_HOST") ?? "mysql")); // Default fallback
$dbName =
    $_ENV["DB_NAME"] ??
    ($_SERVER["DB_NAME"] ?? (getenv("DB_NAME") ?? "sms_db"));
$dbUser =
    $_ENV["DB_USER"] ??
    ($_SERVER["DB_USER"] ?? (getenv("DB_USER") ?? "sms_user"));
$dbPass =
    $_ENV["DB_PASSWORD"] ??
    ($_SERVER["DB_PASSWORD"] ??
        (getenv("DB_PASSWORD") ?? "StrongPassword123!"));

echo "&nbsp;&nbsp;• DB_HOST status: " .
    get_debug_env("DB_HOST") .
    " (Value used: $dbHost)<br>";
echo "<br>";

// 3. Test Database Connection
echo "<strong>3. Database Connection:</strong><br>";
try {
    $dsn = "mysql:host=$dbHost;dbname=$dbName;charset=utf8mb4";
    $pdo = new PDO($dsn, $dbUser, $dbPass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "&nbsp;&nbsp;• Connected Successfully! ✅<br><br>";

    // 4. Check Students Table
    echo "<strong>4. Table Structure Check:</strong><br>";
    try {
        $stmt = $pdo->query("SHOW COLUMNS FROM students LIKE 'password'");
        $col = $stmt->fetch();
        if ($col) {
            echo "&nbsp;&nbsp;• 'password' column exists. ✅<br>";
        } else {
            echo "&nbsp;&nbsp;• <span style='color:red'>CRITICAL: 'password' column MISSING.</span> ❌<br>";
        }
    } catch (Exception $e) {
        echo "&nbsp;&nbsp;• Could not check table: " .
            $e->getMessage() .
            "<br>";
    }
} catch (PDOException $e) {
    echo "&nbsp;&nbsp;• <span style='color:red'>Connection Failed:</span> " .
        $e->getMessage() .
        " ❌<br>";
    echo "&nbsp;&nbsp;• Host attempted: $dbHost<br>";
}

echo "</div>";
