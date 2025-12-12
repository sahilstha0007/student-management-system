<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class User
{
    private $db;
    private $table = "users";

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([":email" => $email]);
        return $stmt->fetch();
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch();
    }

    public function updatePassword($userId, $newPassword)
    {
        $sql = "UPDATE {$this->table} SET password = :password, updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":password" => password_hash($newPassword, PASSWORD_DEFAULT),
            ":id" => $userId,
        ]);
    }
}
