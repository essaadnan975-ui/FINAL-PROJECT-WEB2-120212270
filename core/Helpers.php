<?php
// clinicdesk/core/Helpers.php

class Helpers {
    public static function redirect($url) {
        header("Location: " . BASE_URL . $url);
        exit;
    }

    public static function e($string) {
        if ($string === null) return '';
        return htmlspecialchars($string, ENT_QUOTES, 'UTF-8');
    }

    public static function setFlash($type, $message) {
        Auth::startSession();
        $_SESSION['flash'] = [
            'type' => $type, // success, danger, warning, info
            'message' => $message
        ];
    }

    public static function displayFlash() {
        Auth::startSession();
        if (isset($_SESSION['flash'])) {
            $type = $_SESSION['flash']['type'];
            $message = $_SESSION['flash']['message'];
            unset($_SESSION['flash']);
            echo "<div class='alert alert-{$type} alert-dismissible'>
                    <button type='button' class='close' data-dismiss='alert' aria-hidden='true'>&times;</button>
                    " . self::e($message) . "
                  </div>";
        }
    }
}
