<?php
// Application configuration.
// Update these values to match your local MySQL/XAMPP installation.
define('DB_HOST', 'localhost');
define('DB_NAME', 'road_maintenance_portal');
define('DB_USER', 'root');
define('DB_PASS', '');
define('APP_NAME', 'Road Maintenance Request Portal');
define('BASE_URL', '/road-maintenance-portal');

date_default_timezone_set('Asia/Kathmandu');

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
