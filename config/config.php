<?php
// clinicdesk/config/config.php

define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'clinicdesk');

define('APP_NAME', 'ClinicDesk');
// Assuming it runs on localhost:8000 or similar during dev
$protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
$domain = $_SERVER['HTTP_HOST'];
define('BASE_URL', $protocol . "://" . $domain . "/");
