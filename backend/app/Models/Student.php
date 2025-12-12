<?php
namespace App\Models;

use App\Core\Database;
use PDO;

class Student
{
    private $db;
    private $table = "students";

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function getAll(
        $limit = 10,
        $offset = 0,
        $search = "",
        $department = "",
    ) {
        $sql = "SELECT * FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .=
                " AND (name LIKE :search OR email LIKE :search OR phone LIKE :search)";
            $params[":search"] = "%{$search}%";
        }

        if (!empty($department)) {
            $sql .= " AND department = :department";
            $params[":department"] = $department;
        }

        $sql .= " ORDER BY created_at DESC";

        if ($limit > 0) {
            $sql .= " LIMIT :limit OFFSET :offset";
            $params[":limit"] = $limit;
            $params[":offset"] = $offset;
        }

        $stmt = $this->db->prepare($sql);

        foreach ($params as $key => $value) {
            $type = is_int($value) ? PDO::PARAM_INT : PDO::PARAM_STR;
            $stmt->bindValue($key, $value, $type);
        }

        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function findById($id)
    {
        $sql = "SELECT * FROM {$this->table} WHERE id = :id LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([":id" => $id]);
        return $stmt->fetch();
    }

    public function findByEmail($email)
    {
        $sql = "SELECT * FROM {$this->table} WHERE email = :email LIMIT 1";
        $stmt = $this->db->prepare($sql);
        $stmt->execute([":email" => $email]);
        return $stmt->fetch();
    }

    public function create($data)
    {
        $sql = "INSERT INTO {$this->table} (name, email, phone, department, address, notes, created_at)
                VALUES (:name, :email, :phone, :department, :address, :notes, NOW())";

        $stmt = $this->db->prepare($sql);
        $stmt->execute([
            ":name" => $data["name"],
            ":email" => $data["email"],
            ":phone" => $data["phone"],
            ":department" => $data["department"],
            ":address" => $data["address"] ?? null,
            ":notes" => $data["notes"] ?? null,
        ]);

        return $this->db->lastInsertId();
    }

    public function update($id, $data)
    {
        $sql = "UPDATE {$this->table} SET
                name = :name,
                email = :email,
                phone = :phone,
                department = :department,
                address = :address,
                notes = :notes,
                updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->db->prepare($sql);
        return $stmt->execute([
            ":id" => $id,
            ":name" => $data["name"],
            ":email" => $data["email"],
            ":phone" => $data["phone"],
            ":department" => $data["department"],
            ":address" => $data["address"] ?? null,
            ":notes" => $data["notes"] ?? null,
        ]);
    }

    public function delete($id)
    {
        $sql = "DELETE FROM {$this->table} WHERE id = :id";
        $stmt = $this->db->prepare($sql);
        return $stmt->execute([":id" => $id]);
    }

    public function countAll($search = "", $department = "", $date = "")
    {
        $sql = "SELECT COUNT(*) as count FROM {$this->table} WHERE 1=1";
        $params = [];

        if (!empty($search)) {
            $sql .=
                " AND (name LIKE :search OR email LIKE :search OR phone LIKE :search)";
            $params[":search"] = "%{$search}%";
        }
        if (!empty($department)) {
            $sql .= " AND department = :department";
            $params[":department"] = $department;
        }
        if (!empty($date)) {
            $sql .= " AND DATE(created_at) = :date";
            $params[":date"] = $date;
        }

        $stmt = $this->db->prepare($sql);
        foreach ($params as $key => $value) {
            $stmt->bindValue($key, $value);
        }
        $stmt->execute();
        $result = $stmt->fetch();
        return $result["count"];
    }

    public function getDepartments()
    {
        $sql = "SELECT DISTINCT department FROM {$this->table} ORDER BY department";
        $stmt = $this->db->query($sql);
        return $stmt->fetchAll(PDO::FETCH_COLUMN);
    }
}
