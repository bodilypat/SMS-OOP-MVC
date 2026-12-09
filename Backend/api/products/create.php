<!-- 
  REST API for creating customers.
  File: Backend/api/customers/create.php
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

$pdo = $GLOBALS['pdo'] ?? $pdo ?? null;

if (!($pdo instanceof PDO)) {
    http_response_code(500);
    echo json_encode(['message' => 'Database connection unavailable']);
    exit;
}

$input = json_decode(file_get_contents('php://input'), true);

if (!is_array($input) || empty(trim((string) ($input['name'] ?? '')))) {
    http_response_code(400);
    echo json_encode(['message' => 'Customer name is required']);
    exit;
}

$name = trim((string) $input['name']);

try {
    $statement = $pdo->prepare('INSERT INTO customers (name) VALUES (?)');
    $statement->execute([$name]);

    $id = $pdo->lastInsertId();
    echo json_encode(['message' => 'Customer created successfully', 'customer' => ['id' => $id, 'name' => $name]]);
    exit;
} catch (PDOException) {
    http_response_code(500);
    echo json_encode(['message' => 'Failed to create customer']);
    exit;
}

?>
