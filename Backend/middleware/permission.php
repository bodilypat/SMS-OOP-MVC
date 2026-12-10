<?php
/**
 * Permission-based access control middleware.
 *
 * Requires $requiredPermission (string or array) to be set before including this file.
 * Array values use OR semantics: the user only needs one valid permission.
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/../config/permission.php';

if (!function_exists('hasPermission')) {
    http_response_code(500);
    exit('Permission configuration is missing.');
}

if (empty($_SESSION['user']) && empty($_SESSION['user_id'])) {
    http_response_code(401);
    exit('Authentication required.');
}

if (!isset($requiredPermission)) {
    http_response_code(500);
    exit('No required permission was specified.');
}

$requiredPermissions = is_array($requiredPermission) ? $requiredPermission : [$requiredPermission];
$requiredPermissions = array_values(array_unique(array_filter(array_map(static function ($permission) {
    return is_string($permission) || is_numeric($permission)
        ? trim((string) $permission)
        : '';
}, $requiredPermissions), 'strlen')));

if (empty($requiredPermissions)) {
    http_response_code(500);
    exit('No valid permission was configured.');
}

$authorized = false;
foreach ($requiredPermissions as $permission) {
    if (hasPermission($permission) === true) {
        $authorized = true;
        break;
    }
}

if (!$authorized) {
    http_response_code(403);
    exit('Access denied. Required permission: ' . implode(' or ', $requiredPermissions) . '.');
}
?>