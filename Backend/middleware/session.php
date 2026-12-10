<!-- 
 * Session management middleware.
 *
 * Ensures that a PHP session is started for the current request with secure defaults.
 -->
<?php
// Start sessions with secure defaults before any output is sent.
if (session_status() !== PHP_SESSION_ACTIVE) {
  ini_set('session.use_only_cookies', '1');
  ini_set('session.use_strict_mode', '1');
  ini_set('session.use_trans_sid', '0');

  $isHttps = isset($_SERVER['HTTPS'])
    && $_SERVER['HTTPS'] !== ''
    && strtolower((string) $_SERVER['HTTPS']) !== 'off';

  session_set_cookie_params([
    'lifetime' => 0,
    'path' => '/',
    'secure' => $isHttps,
    'httponly' => true,
    'samesite' => 'Lax',
  ]);

    session_start();
}
?>

