<?php
/**
 * Role-based access control middleware.
 *
 * Defaults to the admin role. Set $requiredRole (string or array) before
 * including this file to require a different role or one of several roles.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/role.php';

if (!function_exists('hasRole')) {
    http_response_code(500);
    exit('Role configuration is missing.');
}

if (empty($_SESSION['user']) && empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Authentication required.');
}

if (!isset($requiredRole)) {
    $requiredRole = 'admin';
}

$requiredRoles = is_array($requiredRole) ? $requiredRole : [$requiredRole];
$requiredRoles = array_filter(array_map('strval', $requiredRoles), 'strlen');

if (empty($requiredRoles)) {
    http_response_code(500);
    exit('No valid role was configured.');
}

$authorized = false;
foreach ($requiredRoles as $role) {
    if (hasRole($role)) {
        $authorized = true;
        break;
    }
}

if (!$authorized) {
    http_response_code(403);
    exit('Access denied. Required role: ' . implode(' or ', $requiredRoles) . '.');
}

