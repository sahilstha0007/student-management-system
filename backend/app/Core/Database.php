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
        // Load environment variables safely
        try {
            // Check if Dotenv class exists before using it
            if (class_exists(Dotenv::class)) {
                $dotenv = Dotenv::createImmutable(__DIR__ . "/../../");
                $dotenv->safeLoad();
            }
        } catch (\Exception $e) {
            // Ignore if already loaded or file missing
        }

        // Helper to get env vars reliably across Docker/Local
        $env = function ($key, $default = "") {
            return $_ENV[$key] ?? ($_SERVER[$key] ?? getenv($key)) ?: $default;
        };

        $this->config = [
            "host" => $env("DB_HOST", "mysql"),
            "port" => $env("DB_PORT", "3306"),
            "dbname" => $env("DB_NAME", "sms_db"),
            "charset" => "utf8mb4",
            "username" => $env("DB_USER", "sms_user"),
            "password" => $env("DB_PASSWORD", ""),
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
            // Log error properly
            error_log("Database connection failed: " . $e->getMessage());
            // Rethrow specific message so the UI can catch it
            throw new \Exception(
                "Database connection failed: " . $e->getMessage(),
            );
        }
    }

    public function getConnection()
    {
        return $this->connection;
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

    public function executeQuery($sql, $params = [])
    {
        try {
            $stmt = $this->connection->prepare($sql);

            foreach ($params as $key => $value) {
                $type = $this->getPdoType($value);
                $stmt->bindValue($key, $value, $type);
            }

            $stmt->execute();
            return $stmt;
        } catch (PDOException $e) {
            error_log("Query execution failed: " . $e->getMessage());
            throw new \Exception("Database query failed.");
        }
    }

    private function getPdoType($value)
    {
        if (is_int($value)) {
            return PDO::PARAM_INT;
        } elseif (is_bool($value)) {
            return PDO::PARAM_BOOL;
        } elseif (is_null($value)) {
            return PDO::PARAM_NULL;
        } else {
            return PDO::PARAM_STR;
        }
    }

    private function __clone() {}
    public function __wakeup() {}
}
