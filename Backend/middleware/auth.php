<?php
// Authentication middleware

require_once __DIR__ . '/../config/auth.php';

if (!function_exists('isAuthenticated')) {
    http_response_code(500);
    exit('Authentication configuration is missing.');
}

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if (!isAuthenticated()) {
    session_unset();
    session_destroy();

    header('Cache-Control: no-store, no-cache, must-revalidate');
    header('Location: ../login.php');
    http_response_code(302);
    exit();
}


