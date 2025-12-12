<?php
require __DIR__ . "/vendor/autoload.php";

use App\Core\Database;
use App\Models\Student;

// Setup Environment
try {
    $dotenv = Dotenv\Dotenv::createImmutable(__DIR__);
    $dotenv->safeLoad();
    $db = Database::getInstance()->getConnection();
} catch (Exception $e) {
    die("Error: " . $e->getMessage() . "\n");
}

echo "Generating 50 random students...\n";

// Data Arrays
$firstNames = [
    "James",
    "Mary",
    "John",
    "Patricia",
    "Robert",
    "Jennifer",
    "Michael",
    "Linda",
    "David",
    "Sarah",
];
$lastNames = [
    "Smith",
    "Johnson",
    "Williams",
    "Brown",
    "Jones",
    "Garcia",
    "Miller",
    "Davis",
    "Rodriguez",
];
$domains = ["gmail.com", "yahoo.com", "outlook.com", "student.sms.edu"];
$departments = Student::getDepartmentsList();
$passwordHash = password_hash("Student@123", PASSWORD_DEFAULT);

// Loop to create students
for ($i = 0; $i < 50; $i++) {
    $firstName = $firstNames[array_rand($firstNames)];
    $lastName = $lastNames[array_rand($lastNames)];
    $name = "$firstName $lastName";
    $email = strtolower(
        $firstName .
            "." .
            $lastName .
            rand(10, 999) .
            "@" .
            $domains[array_rand($domains)],
    );
    $dept = $departments[array_rand($departments)];
    $phone =
        "+1 " . rand(200, 999) . " " . rand(100, 999) . " " . rand(1000, 9999);

    try {
        $sql = "INSERT INTO students (name, email, password, phone, department, created_at)
                VALUES (:name, :email, :password, :phone, :dept, NOW())";
        $stmt = $db->prepare($sql);
        $stmt->execute([
            ":name" => $name,
            ":email" => $email,
            ":password" => $passwordHash,
            ":phone" => $phone,
            ":dept" => $dept,
        ]);
        echo ".";
    } catch (Exception $e) {
        echo "x";
    } // Skip duplicates
}

echo "\nDone! Added 50 students.\n";
