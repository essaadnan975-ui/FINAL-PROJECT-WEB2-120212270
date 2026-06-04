<?php
// clinicdesk/core/Router.php

class Router {
    public static function route() {
        $url = isset($_GET['url']) ? rtrim($_GET['url'], '/') : 'dashboard';
        $url = filter_var($url, FILTER_SANITIZE_URL);
        $urlParts = explode('/', $url);

        $controllerName = 'DashboardController';
        $methodName = 'index';
        $params = [];

        if (isset($urlParts[0]) && !empty($urlParts[0])) {
            $controllerName = ucfirst($urlParts[0]) . 'Controller';
        }

        if (isset($urlParts[1]) && !empty($urlParts[1])) {
            $methodName = $urlParts[1];
        }

        if (count($urlParts) > 2) {
            $params = array_slice($urlParts, 2);
        }

        $controllerFile = '../controllers/' . $controllerName . '.php';

        if (file_exists($controllerFile)) {
            require_once $controllerFile;
            $controller = new $controllerName();

            if (method_exists($controller, $methodName)) {
                call_user_func_array([$controller, $methodName], $params);
            } else {
                self::notFound();
            }
        } else {
            self::notFound();
        }
    }

    public static function notFound() {
        http_response_code(404);
        echo "404 Not Found";
        exit;
    }
}
