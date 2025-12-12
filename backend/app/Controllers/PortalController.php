<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;

class PortalController extends Controller
{
    public function index()
    {
        if (!$this->session->get("student_id")) {
            $this->redirect("/portal/login");
        }

        $studentModel = new Student();
        $student = $studentModel->findById($this->session->get("student_id"));

        $this->view
            ->setData("student", $student)
            ->setData("title", "My Profile")
            ->render("portal/dashboard");
    }

    public function login()
    {
        if ($this->session->get("student_id")) {
            $this->redirect("/portal");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->handleLogin();
            return;
        }

        $this->view->setData("noLayout", true)->render("portal/login");
    }

    private function handleLogin()
    {
        $email = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";

        // --- DEBUG START (Temporary) ---
        // Uncomment the lines below if you are still stuck to see why!
        /*
        echo "<pre>";
        echo "Trying to login with: " . htmlspecialchars($email) . "<br>";
        $studentModel = new Student();
        $student = $studentModel->findByEmail($email);
        if (!$student) {
            die("User not found in database.");
        }
        echo "User found. Hash in DB: " . $student['password'] . "<br>";
        echo "Password verification result: " . (password_verify($password, $student['password']) ? 'TRUE' : 'FALSE');
        die();
        */
        // --- DEBUG END ---

        $studentModel = new Student();
        $student = $studentModel->findByEmail($email);

        if ($student && password_verify($password, $student["password"])) {
            $this->session->set("student_id", $student["id"]);
            $this->session->set("student_name", $student["name"]);
            $this->redirect("/portal");
        } else {
            $this->session->setFlash("error", "Invalid email or password.");
            $this->view->setData("noLayout", true)->render("portal/login");
        }
    }

    public function register()
    {
        if ($this->session->get("student_id")) {
            $this->redirect("/portal");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->handleRegister();
            return;
        }

        $departments = Student::getDepartmentsList();
        $this->view
            ->setData("departments", $departments)
            ->setData("noLayout", true)
            ->render("portal/register");
    }

    private function handleRegister()
    {
        $data = [
            "name" => $_POST["name"] ?? "",
            "email" => $_POST["email"] ?? "",
            "password" => $_POST["password"] ?? "",
            "phone" => $_POST["phone"] ?? "",
            "department" => $_POST["department"] ?? "",
            "address" => "",
            "notes" => "",
        ];

        $errors = [];
        if (strlen($data["name"]) < 2) {
            $errors[] = "Name is required.";
        }
        if (!filter_var($data["email"], FILTER_VALIDATE_EMAIL)) {
            $errors[] = "Valid email required.";
        }
        if (strlen($data["password"]) < 6) {
            $errors[] = "Password must be at least 6 chars.";
        }
        if (empty($data["department"])) {
            $errors[] = "Department is required.";
        }

        $studentModel = new Student();
        if ($studentModel->findByEmail($data["email"])) {
            $errors[] = "Email already registered.";
        }

        if (empty($errors)) {
            if ($studentModel->create($data)) {
                $this->session->setFlash(
                    "success",
                    "Registration successful! Please login.",
                );
                $this->redirect("/portal/login");
                return;
            } else {
                $errors[] = "System error during registration.";
            }
        }

        $departments = Student::getDepartmentsList();
        $this->view
            ->setData("error", implode("<br>", $errors))
            ->setData("departments", $departments)
            ->setData("old", $data)
            ->setData("noLayout", true)
            ->render("portal/register");
    }

    public function logout()
    {
        $this->session->remove("student_id");
        $this->session->remove("student_name");
        $this->redirect("/portal/login");
    }
}
