<?php
namespace App\Core;

use App\Core\View;
use App\Core\Session;

class Controller
{
    protected $view;
    protected $session;
    protected $db;

    public function __construct()
    {
        $this->view = new View();
        $this->session = Session::getInstance();

        try {
            $this->db = Database::getInstance()->getConnection();
        } catch (\Exception $e) {
            $this->db = null;
        }

        $this->generateCsrfToken();
    }

    protected function generateCsrfToken()
    {
        if (!$this->session->get("csrf_token")) {
            $token = bin2hex(random_bytes(32));
            $this->session->set("csrf_token", $token);
            $this->session->set("csrf_token_time", time());
        }
    }

    protected function validateCsrfToken()
    {
        $token = $_POST["csrf_token"] ?? "";
        $sessionToken = $this->session->get("csrf_token");

        if (!$token || !$sessionToken || !hash_equals($sessionToken, $token)) {
            $this->session->setFlash("error", "Invalid CSRF token.");
            $this->redirect("/auth/login");
        }
    }

    protected function redirect($url)
    {
        header("Location: " . $url);
        exit();
    }

    protected function validateInput($data, $rules)
    {
        $errors = [];
        foreach ($rules as $field => $ruleSet) {
            $value = $data[$field] ?? "";
            $rulesArray = explode("|", $ruleSet);
            foreach ($rulesArray as $rule) {
                if ($rule === "required" && empty(trim($value))) {
                    $errors[$field][] = ucfirst($field) . " is required.";
                }
                if (
                    $rule === "email" &&
                    !filter_var($value, FILTER_VALIDATE_EMAIL)
                ) {
                    $errors[$field][] = "Valid email required.";
                }
                if (strpos($rule, "min:") === 0) {
                    $min = (int) str_replace("min:", "", $rule);
                    if (strlen($value) < $min) {
                        $errors[$field][] = "Min $min chars.";
                    }
                }
            }
        }
        return $errors;
    }

    protected function sanitize($data)
    {
        if (is_array($data)) {
            return array_map([$this, "sanitize"], $data);
        }
        return htmlspecialchars(trim($data), ENT_QUOTES, "UTF-8");
    }

    protected function requireAuth()
    {
        if (!$this->session->get("user_id")) {
            $this->redirect("/auth/login");
        }
    }
}
