<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\Student;

class StudentController extends Controller
{
    private $studentModel;

    public function __construct()
    {
        parent::__construct();
        $this->requireAuth(); // Must be logged in

        // NEW: Check if role is admin
        if ($this->session->get("user_role") !== "admin") {
            $this->session->setFlash("error", "Access Denied: Admins only.");
            $this->redirect("/dashboard");
        }

        $this->studentModel = new Student();
    }

    public function index()
    {
        $page = $_GET["page"] ?? 1;
        $search = $_GET["search"] ?? "";
        $department = $_GET["department"] ?? "";

        $perPage = 10;
        $offset = ($page - 1) * $perPage;

        $students = $this->studentModel->getAll(
            $perPage,
            $offset,
            $search,
            $department,
        );
        $total = $this->studentModel->countAll($search, $department);
        $totalPages = ceil($total / $perPage);

        // Pass the fixed list to the view
        $departments = Student::getDepartmentsList();

        $this->view
            ->setData([
                "students" => $students,
                "currentPage" => $page,
                "totalPages" => $totalPages,
                "search" => $search,
                "department" => $department,
                "departments" => $departments,
                "title" => "Student List",
            ])
            ->render("students/index");
    }

    public function create()
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->handleCreate();
            return;
        }

        $departments = Student::getDepartmentsList();
        $this->view
            ->setData("departments", $departments)
            ->setData("title", "Add Student")
            ->render("students/create");
    }

    private function handleCreate()
    {
        $this->validateCsrfToken();

        $data = [
            "name" => $_POST["name"] ?? "",
            "email" => $_POST["email"] ?? "",
            "password" => $_POST["password"] ?? "", // Capture password
            "phone" => $_POST["phone"] ?? "",
            "department" => $_POST["department"] ?? "",
            "address" => $_POST["address"] ?? "",
            "notes" => $_POST["notes"] ?? "",
        ];

        // Validate Password (Required)
        $errors = $this->validateInput($data, [
            "name" => "required|min:2",
            "email" => "required|email",
            "password" => "required|min:6",
            "phone" => "required",
            "department" => "required",
        ]);

        if (empty($errors["email"])) {
            if ($this->studentModel->findByEmail($data["email"])) {
                $errors["email"][] = "Email already exists.";
            }
        }

        if (empty($errors)) {
            if ($this->studentModel->create($data)) {
                $this->session->setFlash(
                    "success",
                    "Student created successfully.",
                );
                $this->redirect("/students");
                return;
            }
            $this->session->setFlash("error", "Database error occurred.");
        }

        $departments = Student::getDepartmentsList();
        $this->session->setFlash("old_data", $data);
        $this->view
            ->setData("errors", $errors)
            ->setData("departments", $departments)
            ->render("students/create");
    }

    public function edit($id)
    {
        $student = $this->studentModel->findById($id);

        if (!$student) {
            $this->session->setFlash("error", "Student not found.");
            $this->redirect("/students");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->handleEdit($id);
            return;
        }

        $departments = Student::getDepartmentsList();
        $this->session->setFlash("old_data", $student);

        $this->view
            ->setData("student", $student)
            ->setData("departments", $departments)
            ->setData("title", "Edit Student")
            ->render("students/edit");
    }

    private function handleEdit($id)
    {
        $this->validateCsrfToken();

        $data = [
            "name" => $_POST["name"] ?? "",
            "email" => $_POST["email"] ?? "",
            "password" => $_POST["password"] ?? "", // Capture password
            "phone" => $_POST["phone"] ?? "",
            "department" => $_POST["department"] ?? "",
            "address" => $_POST["address"] ?? "",
            "notes" => $_POST["notes"] ?? "",
        ];

        // Password is NOT required on edit (only if changing)
        $rules = [
            "name" => "required|min:2",
            "email" => "required|email",
            "phone" => "required",
            "department" => "required",
        ];

        if (!empty($data["password"])) {
            $rules["password"] = "min:6";
        }

        $errors = $this->validateInput($data, $rules);

        if (empty($errors)) {
            if ($this->studentModel->update($id, $data)) {
                $this->session->setFlash(
                    "success",
                    "Student updated successfully.",
                );
                $this->redirect("/students");
                return;
            }
        }

        $departments = Student::getDepartmentsList();
        $this->session->setFlash("old_data", $data);
        $this->view
            ->setData("errors", $errors)
            ->setData("departments", $departments)
            ->setData("student", array_merge(["id" => $id], $data))
            ->render("students/edit");
    }

    public function delete($id)
    {
        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->validateCsrfToken();
            $this->studentModel->delete($id);
            $this->session->setFlash("success", "Student deleted.");
        }
        $this->redirect("/students");
    }
}
