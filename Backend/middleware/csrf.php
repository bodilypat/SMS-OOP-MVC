<?php
/**
 * CSRF protection middleware.
 *
 * Ensures that requests include a valid CSRF token to prevent cross-site request forgery attacks.
 */
if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$stateChangingMethods = ['POST', 'PUT', 'PATCH', 'DELETE'];

if (in_array($method, $stateChangingMethods, true)) {
    // Accept a header for API clients, while retaining the existing form field.
    $csrfToken = $_SERVER['HTTP_X_CSRF_TOKEN'] ?? ($_POST['csrf_token'] ?? '');
    $sessionToken = $_SESSION['csrf_token'] ?? '';

    if (!is_string($csrfToken) || $csrfToken === '' ||
        !is_string($sessionToken) || $sessionToken === '' ||
        !hash_equals($sessionToken, $csrfToken)) {
        http_response_code(403);
        exit('Invalid CSRF token.');
    }
}
