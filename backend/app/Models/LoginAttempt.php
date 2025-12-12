<?php
namespace App\Models;

use App\Core\Database;

class LoginAttempt
{
    private $db;
    private $table = "login_attempts";

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function recordAttempt($ip, $username, $success)
    {
        $sql = "INSERT INTO {$this->table} (ip_address, username, success, attempted_at)
                VALUES (:ip, :username, :success, NOW())";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":ip" => $ip,
            ":username" => $username,
            ":success" => $success ? 1 : 0,
        ]);
    }

    public function isRateLimited($ip, $maxAttempts = 5, $timeWindow = 900)
    {
        $sql = "SELECT COUNT(*) as attempts
                FROM {$this->table}
                WHERE ip_address = :ip
                AND success = 0
                AND attempted_at > DATE_SUB(NOW(), INTERVAL :window SECOND)";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":ip" => $ip,
            ":window" => $timeWindow,
        ]);

        $result = $stmt->fetch();
        return $result["attempts"] >= $maxAttempts;
    }

    public function clearAttempts($ip)
    {
        $sql = "DELETE FROM {$this->table} WHERE ip_address = :ip";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([":ip" => $ip]);
    }
}
