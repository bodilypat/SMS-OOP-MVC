<!-- 
  REST API authentication for retrieving the current user's information.
  File: Backend/api/auth/me.php
-->
<?php
require_once '../../../config.php';
require_once '../../../helpers.php';

header('Content-Type: application/json');
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['message' => 'Method Not Allowed']);
    exit;
}

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!isset($_SESSION['user'])) {
    http_response_code(401);
    echo json_encode(['message' => 'Unauthorized']);
    exit;
}

echo json_encode(['user' => $_SESSION['user']]);
exit;
?>

