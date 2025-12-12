<?php
namespace App\Core;

class Session
{
    private static $instance = null;

    private function __construct()
    {
        if (session_status() === PHP_SESSION_NONE) {
            session_set_cookie_params([
                "lifetime" => 1440,
                "path" => "/",
                "domain" => "",
                "secure" => false,
                "httponly" => true,
                "samesite" => "Strict",
            ]);
            session_start();
        }
    }

    public static function getInstance()
    {
        if (self::$instance === null) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function set($key, $value)
    {
        $_SESSION[$key] = $value;
    }

    public function get($key, $default = null)
    {
        return $_SESSION[$key] ?? $default;
    }

    public function has($key)
    {
        return isset($_SESSION[$key]);
    }

    public function remove($key)
    {
        unset($_SESSION[$key]);
    }

    public function destroy()
    {
        session_destroy();
    }

    public function setFlash($key, $value)
    {
        $_SESSION["_flash"][$key] = $value;
    }

    public function getFlash($key, $default = null)
    {
        $value = $_SESSION["_flash"][$key] ?? $default;
        unset($_SESSION["_flash"][$key]);
        return $value;
    }

    public function regenerate($deleteOld = true)
    {
        session_regenerate_id($deleteOld);
    }
}
