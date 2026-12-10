<!-- 
 * Response helper functions.
 *
 * Provides utility functions for sending standardized HTTP responses.
 -->
<?php
function sendJsonResponse(array $data, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
}

function sendErrorResponse(string $message, int $statusCode = 400): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => false,
        'message' => $message,
    ], JSON_UNESCAPED_SLASHES);
}

function sendSuccessResponse(string $message, int $statusCode = 200): void {
    http_response_code($statusCode);
    header('Content-Type: application/json; charset=UTF-8');
    echo json_encode([
        'success' => true,
        'message' => $message,
    ], JSON_UNESCAPED_SLASHES);
}


?>