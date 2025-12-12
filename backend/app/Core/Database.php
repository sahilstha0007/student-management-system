<?php
namespace App\Core;

use PDO;
use PDOException;
use Dotenv\Dotenv;

class Database
{
    private static $instance = null;
    private $connection;
    private $config;

    private function __construct()
    {
        // 1. Load .env if available
        try {
            if (class_exists(Dotenv::class)) {
                $dotenv = Dotenv::createImmutable(__DIR__ . "/../../");
                $dotenv->safeLoad();
            }
        } catch (\Exception $e) {
            // Ignore missing .env
        }

        // 2. Helper to find variables
        $env = function ($key, $default) {
            return $_ENV[$key] ?? ($_SERVER[$key] ?? getenv($key)) ?: $default;
        };

        // 3. Config with Hardcoded Fallbacks (Matches Docker Compose)
        $this->config = [
            "host" => $env("DB_HOST", "mysql"),
            "port" => $env("DB_PORT", "3306"),
            "dbname" => $env("DB_NAME", "sms_db"),
            "username" => $env("DB_USER", "sms_user"),
            "password" => $env("DB_PASSWORD", "StrongPassword123!"),
            "charset" => "utf8mb4",
        ];

        $this->connect();
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    private function connect()
    {
        try {
            $dsn = "mysql:host={$this->config["host"]};port={$this->config["port"]};dbname={$this->config["dbname"]};charset={$this->config["charset"]}";

            $this->connection = new PDO(
                $dsn,
                $this->config["username"],
                $this->config["password"],
                [
                    PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                    PDO::ATTR_EMULATE_PREPARES => false,
                    PDO::ATTR_PERSISTENT => false,
                ],
            );
        } catch (PDOException $e) {
            die(
                "<div style='color:red;padding:20px;border:2px solid red;'>
                <h1>Database Connection Failed</h1>
                <p><strong>Host:</strong> {$this->config["host"]}</p>
                <p><strong>Error:</strong> " .
                    $e->getMessage() .
                    "</p>
                </div>"
            );
        }
    }

    public function getConnection()
    {
        return $this->connection;
    }

    public function prepare($sql)
    {
        return $this->connection->prepare($sql);
    }
    public function query($sql)
    {
        return $this->connection->query($sql);
    }
    public function lastInsertId()
    {
        return $this->connection->lastInsertId();
    }
    public function beginTransaction()
    {
        return $this->connection->beginTransaction();
    }
    public function commit()
    {
        return $this->connection->commit();
    }
    public function rollBack()
    {
        return $this->connection->rollBack();
    }

    private function __clone() {}
    public function __wakeup() {}
}
