<!-- 
  REST API authentication for logout.
  File: Backend/api/auth/logout.php
-->
<?php
require_once '../../../config.php';
require_once '../../../helpers.php';

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    exit;
}

// Perform logout by destroying the session or token
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
session_destroy();

echo json_encode(['message' => 'Logout successful']);
exit;
?>

