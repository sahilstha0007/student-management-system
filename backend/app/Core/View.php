<?php
namespace App\Core;

class View
{
    protected $data = [];
    protected $layout = "default";

    public function render($view, $data = [])
    {
        $this->data = array_merge($this->data, $data);

        // Extract data to variables
        extract($this->data);

        // Start output buffering
        ob_start();

        // Include the view file
        // Note: We use __DIR__ to find the path relative to Core
        $viewFile =
            __DIR__ . "/../views/" . str_replace(".", "/", $view) . ".php";

        if (!file_exists($viewFile)) {
            // Stop buffering and throw error
            ob_end_clean();
            throw new \Exception("View file not found: $viewFile");
        }

        require $viewFile;

        // Get the view content
        $content = ob_get_clean();

        // Include layout
        $layoutFile = __DIR__ . "/../views/layouts/" . $this->layout . ".php";

        if (isset($noLayout) && $noLayout) {
            echo $content;
        } elseif (file_exists($layoutFile)) {
            require $layoutFile;
        } else {
            echo $content;
        }
    }

    public function setLayout($layout)
    {
        $this->layout = $layout;
        return $this;
    }

    public function setData($key, $value = null)
    {
        if (is_array($key)) {
            $this->data = array_merge($this->data, $key);
        } else {
            $this->data[$key] = $value;
        }
        return $this;
    }

    public function escape($string)
    {
        return htmlspecialchars($string ?? "", ENT_QUOTES, "UTF-8");
    }

    public function csrfField()
    {
        $session = Session::getInstance();
        $token = $session->get("csrf_token");

        if (!$token) {
            return "";
        }

        return '<input type="hidden" name="csrf_token" value="' .
            $this->escape($token) .
            '">';
    }

    public function old($field, $default = "")
    {
        $session = Session::getInstance();
        $oldData = $session->getFlash("old_data");

        return $this->escape($oldData[$field] ?? $default);
    }

    public function flash($type = null)
    {
        $session = Session::getInstance();
        $flashes = $session->getFlash("flashes");

        if ($type) {
            return $flashes[$type] ?? [];
        }

        return $flashes;
    }
}
