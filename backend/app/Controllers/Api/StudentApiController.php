<?php
namespace App\Controllers\Api;

use App\Core\Controller;
use App\Models\Student;

class StudentApiController extends Controller
{
    private $studentModel;

    public function __construct()
    {
        parent::__construct();
        // For API, we usually use tokens, but for simplicity here
        // we will check if the user is logged in via session
        // OR checks for a simple API Key header
        $this->requireApiAuth();
        $this->studentModel = new Student();
    }

    private function requireApiAuth()
    {
        // 1. Allow if logged in via Browser
        if ($this->session->get("user_id")) {
            return;
        }

        // 2. Or check for a hardcoded API Key (for testing)
        $headers = getallheaders();
        $apiKey = $headers["X-API-Key"] ?? ($_SERVER["HTTP_X_API_KEY"] ?? "");

        if ($apiKey === "secret_api_key_123") {
            return;
        }

        // Failed
        $this->jsonResponse(["error" => "Unauthorized"], 401);
    }

    public function index()
    {
        // GET /api/students
        $students = $this->studentModel->getAll(100, 0); // Get up to 100 students
        $this->jsonResponse(["data" => $students]);
    }

    public function get($id)
    {
        // GET /api/students/1
        $student = $this->studentModel->findById($id);
        if (!$student) {
            $this->jsonResponse(["error" => "Student not found"], 404);
        }
        $this->jsonResponse(["data" => $student]);
    }

    public function post()
    {
        // POST /api/students (Create)
        $input = json_decode(file_get_contents("php://input"), true);

        if (!$input) {
            $this->jsonResponse(["error" => "Invalid JSON"], 400);
        }

        // Basic Validation
        if (empty($input["name"]) || empty($input["email"])) {
            $this->jsonResponse(
                ["error" => "Name and Email are required"],
                422,
            );
        }

        // Check Email
        if ($this->studentModel->findByEmail($input["email"])) {
            $this->jsonResponse(["error" => "Email already exists"], 409);
        }

        $id = $this->studentModel->create([
            "name" => $input["name"],
            "email" => $input["email"],
            "phone" => $input["phone"] ?? "",
            "department" => $input["department"] ?? "General",
            "address" => $input["address"] ?? "",
            "notes" => $input["notes"] ?? "",
        ]);

        if ($id) {
            $this->jsonResponse(
                ["message" => "Student created", "id" => $id],
                201,
            );
        } else {
            $this->jsonResponse(["error" => "Database error"], 500);
        }
    }

    public function delete($id)
    {
        // DELETE /api/students/1
        $student = $this->studentModel->findById($id);
        if (!$student) {
            $this->jsonResponse(["error" => "Student not found"], 404);
        }

        $this->studentModel->delete($id);
        $this->jsonResponse(["message" => "Student deleted"]);
    }

    // Helper for JSON output
    protected function jsonResponse($data, $status = 200)
    {
        http_response_code($status);
        echo json_encode($data);
        exit();
    }
}
