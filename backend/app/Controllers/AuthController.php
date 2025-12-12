<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\LoginAttempt;

class AuthController extends Controller
{
    public function index()
    {
        if ($this->session->get("user_id")) {
            $this->redirect("/dashboard");
        }
        $this->redirect("/auth/login");
    }

    public function login()
    {
        if ($this->session->get("user_id")) {
            $this->redirect("/dashboard");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->handleLogin();
            return;
        }

        $this->view->render("auth/login");
    }

    private function handleLogin()
    {
        $this->validateCsrfToken();

        $email = $_POST["email"] ?? "";
        $password = $_POST["password"] ?? "";

        // Validation
        $errors = $this->validateInput(
            ["email" => $email, "password" => $password],
            [
                "email" => "required", // Removed strict email check to allow 'sahil@sms' if that's what is in DB
                "password" => "required|min:6",
            ],
        );

        // Rate Limiting
        $loginAttempt = new LoginAttempt();
        $ip = $_SERVER["REMOTE_ADDR"] ?? "unknown";

        if ($loginAttempt->isRateLimited($ip)) {
            $this->session->setFlash(
                "error",
                "Too many login attempts. Please try again later.",
            );
            $this->view
                ->setData("errors", ["rate_limit" => ["Blocked"]])
                ->setData("old", ["email" => $email])
                ->render("auth/login");
            return;
        }

        if (empty($errors)) {
            $userModel = new User();
            $user = $userModel->findByEmail($email);

            if ($user && password_verify($password, $user["password"])) {
                // Success
                $loginAttempt->clearAttempts($ip);

                $this->session->set("user_id", $user["id"]);
                $this->session->set("user_email", $user["email"]);
                $this->session->set("user_role", $user["role"]);
                $this->session->set("user_name", $user["name"]);

                $this->session->regenerate();
                $this->session->setFlash("success", "Login successful!");
                $this->redirect("/dashboard");
                return;
            } else {
                // Fail
                $loginAttempt->recordAttempt($ip, $email, false);
                $this->session->setFlash("error", "Invalid email or password.");
            }
        }

        $this->view
            ->setData("errors", $errors)
            ->setData("old", ["email" => $email])
            ->render("auth/login");
    }

    public function register()
    {
        if ($this->session->get("user_id")) {
            $this->redirect("/dashboard");
        }

        if ($_SERVER["REQUEST_METHOD"] === "POST") {
            $this->handleRegister();
            return;
        }

        $this->view->render("auth/register");
    }

    private function handleRegister()
    {
        $this->validateCsrfToken();

        $data = [
            "name" => $_POST["name"] ?? "",
            "email" => $_POST["email"] ?? "",
            "password" => $_POST["password"] ?? "",
            "confirm_password" => $_POST["confirm_password"] ?? "",
        ];

        $errors = $this->validateInput($data, [
            "name" => "required|min:2",
            "email" => "required",
            "password" => "required|min:6",
        ]);

        if ($data["password"] !== $data["confirm_password"]) {
            $errors["confirm_password"][] = "Passwords do not match.";
        }

        $userModel = new User();
        if ($userModel->findByEmail($data["email"])) {
            $errors["email"][] = "Email already registered.";
        }

        if (empty($errors)) {
            // Create User (Role = user)
            $userData = [
                "name" => $data["name"],
                "email" => $data["email"],
                "password" => $data["password"],
                "role" => "user",
            ];

            if ($userModel->create($userData)) {
                $this->session->setFlash(
                    "success",
                    "Registration successful! Please login.",
                );
                $this->redirect("/auth/login");
                return;
            } else {
                $this->session->setFlash(
                    "error",
                    "System error during registration.",
                );
            }
        }

        $this->view
            ->setData("errors", $errors)
            ->setData("old", $data)
            ->render("auth/register");
    }

    public function logout()
    {
        $this->session->destroy();
        $this->redirect("/auth/login");
    }
}
