<?php
// clinicdesk/core/Auth.php

class Auth {
    public static function startSession() {
        if (session_status() == PHP_SESSION_NONE) {
            session_start();
        }
    }

    public static function login($user) {
        self::startSession();
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_role'] = $user['role'];
        $_SESSION['user_name'] = $user['name'];
        $_SESSION['user_avatar'] = $user['avatar'];
    }

    public static function logout() {
        self::startSession();
        $_SESSION = array();
        session_destroy();
    }

    public static function check() {
        self::startSession();
        return isset($_SESSION['user_id']);
    }

    public static function user() {
        self::startSession();
        if (self::check()) {
            return [
                'id' => $_SESSION['user_id'],
                'role' => $_SESSION['user_role'],
                'name' => $_SESSION['user_name'],
                'avatar' => $_SESSION['user_avatar']
            ];
        }
        return null;
    }

    public static function requireLogin() {
        if (!self::check()) {
            Helpers::redirect('auth/login');
        }
    }

    public static function requireRole($role) {
        self::requireLogin();
        $user = self::user();
        if ($user['role'] !== $role) {
            // Or redirect to an unauthorized page
            Helpers::redirect('dashboard');
        }
    }
}
