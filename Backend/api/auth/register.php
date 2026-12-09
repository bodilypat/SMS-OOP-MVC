<!-- 
  REST API authentication for user registration.
  File: Backend/api/auth/register.php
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

if (!is_array($input) || empty(trim((string) ($input['username'] ?? ''))) || empty($input['password'])) {
    http_response_code(400);
    echo json_encode(['message' => 'Username and password are required']);
    exit;
}

$username = trim((string) $input['username']);
$password = (string) $input['password'];

if (!function_exists('register_user')) {
    function register_user(string $username, string $password) {
        global $pdo;

        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        try {
            $statement = $pdo->prepare('INSERT INTO users (username, password) VALUES (?, ?)');
            $statement->execute([$username, $hashedPassword]);

            $id = $pdo->lastInsertId();

            return ['id' => $id, 'username' => $username];
        } catch (PDOException) {
            return false;
        }
    }
}

$user = register_user($username, $password);

if (!$user) {
    http_response_code(409);
    echo json_encode(['message' => 'Failed to register user']);
    exit;
}

echo json_encode(['message' => 'Registration successful', 'user' => $user]);
exit;
?>