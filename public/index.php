<?php
// clinicdesk/public/index.php

require_once '../config/config.php';
require_once '../core/Database.php';
require_once '../core/Auth.php';
require_once '../core/CSRF.php';
require_once '../core/Helpers.php';
require_once '../core/Paginator.php'; // We'll create this next
require_once '../core/Router.php';

// Base Controller
require_once '../controllers/BaseController.php';

// Base Model
require_once '../models/Model.php';

Auth::startSession();
Router::route();
