<?php

/**
 * Validates the HTTP method for the incoming request.
 */

$allowedMethods = ['POST'];
$allowedMethods = array_map('strtoupper', $allowedMethods);

$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? '');

if (!in_array($requestMethod, $allowedMethods, true)) {
    http_response_code(405);
    header('Allow: ' . implode(', ', $allowedMethods));
    header('Content-Type: text/plain; charset=UTF-8');
    exit('Method Not Allowed. Allowed method(s): ' . implode(', ', $allowedMethods) . '.');
}


