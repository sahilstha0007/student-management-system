<?php
namespace App\Core;

class App
{
    protected $controller = "AuthController";
    protected $method = "index";
    protected $params = [];

    public function __construct()
    {
        $url = $this->parseUrl();

        if (isset($url[0]) && $url[0] === "api") {
            array_shift($url);
            $this->routeApi($url);
            return;
        }

        $this->routeWeb($url);
    }

    private function parseUrl()
    {
        $requestUri = $_SERVER["REQUEST_URI"] ?? "/";
        if (false !== ($pos = strpos($requestUri, "?"))) {
            $requestUri = substr($requestUri, 0, $pos);
        }
        $url = trim($requestUri, "/");
        if (!empty($url)) {
            return explode("/", filter_var($url, FILTER_SANITIZE_URL));
        }
        return [];
    }

    private function routeWeb($url)
    {
        if (isset($url[0])) {
            $urlName = ucfirst($url[0]);

            // 1. Try exact match (e.g. Dashboard -> DashboardController)
            $potentialController =
                "App\\Controllers\\" . $urlName . "Controller";

            if (class_exists($potentialController)) {
                $this->controller = $potentialController;
                unset($url[0]);
            }
            // 2. FIX: Try singular match (e.g. Students -> StudentController)
            elseif (substr($urlName, -1) === "s") {
                $singularName = rtrim($urlName, "s");
                $singularController =
                    "App\\Controllers\\" . $singularName . "Controller";

                if (class_exists($singularController)) {
                    $this->controller = $singularController;
                    unset($url[0]);
                } else {
                    // Not found, use default
                    $this->controller =
                        "App\\Controllers\\" . $this->controller;
                }
            } else {
                // Not found, use default
                $this->controller = "App\\Controllers\\" . $this->controller;
            }
        } else {
            $this->controller = "App\\Controllers\\" . $this->controller;
        }

        $this->controller = new $this->controller();

        if (isset($url[1])) {
            if (method_exists($this->controller, $url[1])) {
                $this->method = $url[1];
                unset($url[1]);
            }
        }

        $this->params = $url ? array_values($url) : [];

        call_user_func_array([$this->controller, $this->method], $this->params);
    }

    private function routeApi($url)
    {
        header("Content-Type: application/json");

        if ($_SERVER["REQUEST_METHOD"] === "OPTIONS") {
            exit(0);
        }

        if (empty($url[0])) {
            http_response_code(404);
            echo json_encode(["error" => "API endpoint not found"]);
            return;
        }

        // Try exact match
        $name = ucfirst($url[0]);
        $controllerName = "App\\Controllers\\Api\\" . $name . "ApiController";

        // Try singular match for API too
        if (!class_exists($controllerName) && substr($name, -1) === "s") {
            $name = rtrim($name, "s");
            $controllerName =
                "App\\Controllers\\Api\\" . $name . "ApiController";
        }

        if (!class_exists($controllerName)) {
            http_response_code(404);
            echo json_encode(["error" => "API endpoint not found"]);
            return;
        }

        $controller = new $controllerName();
        $method = strtolower($_SERVER["REQUEST_METHOD"]);

        if (isset($url[1]) && method_exists($controller, $url[1])) {
            $method = $url[1];
            unset($url[1]);
        } elseif (!method_exists($controller, $method)) {
            if ($method === "get" && method_exists($controller, "index")) {
                $method = "index";
            } else {
                http_response_code(405);
                echo json_encode(["error" => "Method $method not supported"]);
                return;
            }
        }

        unset($url[0]);
        $params = $url ? array_values($url) : [];

        try {
            call_user_func_array([$controller, $method], $params);
        } catch (\Exception $e) {
            http_response_code(500);
            echo json_encode(["error" => $e->getMessage()]);
        }
    }
}
