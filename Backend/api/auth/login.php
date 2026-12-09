<!-- 
  REST API authentication for login.
  File: backend/api/auth/login.php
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
$input = json_decode(file_get_contents('php://input'), true);

if (!isset($input['username']) || !isset($input['password'])) {
	http_response_code(400);
	echo json_encode(['message' => 'Username and password are required']);
	exit;
}

$username = $input['username'];
$password = $input['password'];

// Authenticate the user
if (!function_exists('authenticate_user')) {
	http_response_code(500);
	echo json_encode(['message' => 'Authentication helper is unavailable']);
	exit;
}

$user = call_user_func('authenticate_user', $username, $password);
if (!$user) {
	http_response_code(401);
	echo json_encode(['message' => 'Invalid username or password']);
	exit;
}

echo json_encode(['message' => 'Login successful', 'user' => $user]);
exit;
?>



