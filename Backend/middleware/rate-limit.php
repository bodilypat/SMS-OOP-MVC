<?php
/**
 * Rate limiting middleware.
 *
 * Restricts the number of requests a client can make within a sliding time window.
 */

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

$clientIp = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$rateLimit = 100;
$timeWindow = 3600;
$currentTime = time();

if (!isset($_SESSION['rate_limit']) || !is_array($_SESSION['rate_limit'])) {
    $_SESSION['rate_limit'] = [];
}

// Keep timestamps for this IP only and remove entries outside the window.
$timestamps = $_SESSION['rate_limit'][$clientIp] ?? [];
$timestamps = array_values(array_filter($timestamps, static function ($timestamp) use ($currentTime, $timeWindow) {
    return is_int($timestamp) && ($currentTime - $timestamp) >= 0 && ($currentTime - $timestamp) < $timeWindow;
}));

if (count($timestamps) >= $rateLimit) {
    $retryAfter = max(1, $timeWindow - ($currentTime - $timestamps[0]));

    http_response_code(429);
    header('Retry-After: ' . $retryAfter);
    exit('Rate limit exceeded. Please try again later.');
}

timestamps[] = $currentTime;
$_SESSION['rate_limit'][$clientIp] = $timestamps;
?>
