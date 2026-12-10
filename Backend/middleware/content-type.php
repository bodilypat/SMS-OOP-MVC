<?php

/**
 * Validates that the request has the expected media type.
 */

$expectedContentType = 'application/json';
$requestMethod = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');

// GET and HEAD requests do not require a request body.
if (!in_array($requestMethod, ['GET', 'HEAD'], true)) {
    $contentType = trim($_SERVER['CONTENT_TYPE'] ?? '');

    // Ignore parameters such as charset when comparing media types.
    $mediaType = strtolower(trim(explode(';', $contentType, 2)[0]));

    if ($mediaType !== strtolower($expectedContentType)) {
        http_response_code(415);
        header('Content-Type: application/json; charset=UTF-8');
        exit(json_encode([
            'success' => false,
            'message' => 'Unsupported Media Type',
            'expected' => $expectedContentType,
        ], JSON_UNESCAPED_SLASHES));
    }
}


