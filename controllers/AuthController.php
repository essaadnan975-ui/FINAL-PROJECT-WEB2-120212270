<?php
// clinicdesk/controllers/AuthController.php

class AuthController extends BaseController {
    private $userModel;

    public function __construct() {
        $this->userModel = new UserModel();
    }

    public function login() {
        if (Auth::check()) {
            Helpers::redirect('dashboard');
        }

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            if (!isset($_POST['csrf_token']) || !CSRF::validateToken($_POST['csrf_token'])) {
                Helpers::setFlash('danger', 'Invalid CSRF token.');
                Helpers::redirect('auth/login');
            }

            $email = filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL);
            $password = $_POST['password'] ?? '';

            if (empty($email) || empty($password)) {
                Helpers::setFlash('danger', 'Please enter email and password.');
                Helpers::redirect('auth/login');
            }

            $user = $this->userModel->getUserByEmail($email);

            if ($user && password_verify($password, $user['password'])) {
                if ($user['is_active'] == 1) {
                    Auth::login($user);
                    Helpers::redirect('dashboard');
                } else {
                    Helpers::setFlash('danger', 'Your account is deactivated.');
                }
            } else {
                Helpers::setFlash('danger', 'Invalid email or password.');
            }
        }

        $this->view('auth/login');
    }

    public function logout() {
        Auth::logout();
        Helpers::redirect('auth/login');
    }
}
