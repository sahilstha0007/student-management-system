<?php
namespace App\Controllers;

use App\Core\Controller;
use App\Models\User;
use App\Models\LoginAttempt;

class AuthController extends Controller
{
    public function __construct()
    {
        parent::__construct();
    }

    public function index()
    {
        if ($this->session->get('user_id')) {
            $this->redirect('/dashboard');
        }
        $this->redirect('/auth/login');
    }

    public function login()
    {
        if ($this->session->get('user_id')) {
            $this->redirect('/dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleLogin();
            return;
        }

        $this->view->render('auth/login');
    }

    private function handleLogin()
    {
        $this->validateCsrfToken();
        
        $email = $_POST['email'] ?? '';
        $password = $_POST['password'] ?? '';
        
        // Validate input
        $errors = $this->validateInput([
            'email' => $email,
            'password' => $password
        ], [
            'email' => 'required|email',
            'password' => 'required|min:8'
        ]);

        $loginAttempt = new LoginAttempt();
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
        
        if ($loginAttempt->isRateLimited($ip)) {
            $this->session->setFlash('error', 'Too many login attempts. Please try again later.');
            $this->view->setData('errors', ['rate_limit' => ['Too many login attempts.']]);
            $this->view->setData('old', ['email' => $email]);
            $this->view->render('auth/login');
            return;
        }

        if (empty($errors)) {
            $userModel = new User();
            $user = $userModel->findByEmail($email);
            
            if ($user && password_verify($password, $user['password'])) {
                // Clear login attempts
                $loginAttempt->clearAttempts($ip);

                // Set session
                $this->session->set('user_id', $user['id']);
                $this->session->set('user_email', $user['email']);
                $this->session->set('user_role', $user['role']);
                $this->session->set('user_name', $user['name']);
                
                $this->session->regenerate();
                $this->session->setFlash('success', 'Login successful!');
                $this->redirect('/dashboard');
                return;
            } else {
                $loginAttempt->recordAttempt($ip, $email, false);
                $this->session->setFlash('error', 'Invalid email or password.');
            }
        }

        $this->view->setData('errors', $errors);
        $this->view->setData('old', ['email' => $email]);
        $this->view->render('auth/login');
    }

    public function logout()
    {
        $this->session->destroy();
        $this->redirect('/auth/login');
    }

    public function changePassword()
    {
        $this->requireAuth();

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            $this->handleChangePassword();
            return;
        }

        $this->view->render('auth/change-password');
    }

    private function handleChangePassword()
    {
        $this->validateCsrfToken();

        $currentPassword = $_POST['current_password'] ?? '';
        $newPassword = $_POST['new_password'] ?? '';
        $confirmPassword = $_POST['confirm_password'] ?? '';

        $errors = $this->validateInput([
            'current_password' => $currentPassword,
            'new_password' => $newPassword,
            'confirm_password' => $confirmPassword
        ], [
            'current_password' => 'required|min:8',
            'new_password' => 'required|min:8',
            'confirm_password' => 'required|min:8'
        ]);

        if ($newPassword !== $confirmPassword) {
            $errors['confirm_password'][] = 'Passwords do not match.';
        }

        if (empty($errors)) {
            $userModel = new User();
            $user = $userModel->findById($this->session->get('user_id'));

            if ($user && password_verify($currentPassword, $user['password'])) {
                if ($userModel->updatePassword($user['id'], $newPassword)) {
                    $this->session->setFlash('success', 'Password changed successfully.');
                    $this->redirect('/dashboard');
                    return;
                } else {
                    $this->session->setFlash('error', 'Failed to change password.');
                }
            } else {
                $errors['current_password'][] = 'Current password is incorrect.';
            }
        }

        $this->view->setData('errors', $errors);
        $this->view->render('auth/change-password');
    }
}