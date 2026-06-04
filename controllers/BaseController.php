<?php
// clinicdesk/controllers/BaseController.php

class BaseController {
    protected function view($view, $data = []) {
        extract($data);
        $viewFile = '../views/' . $view . '.php';
        
        if (file_exists($viewFile)) {
            require_once $viewFile;
        } else {
            die("View does not exist: " . $view);
        }
    }
}
