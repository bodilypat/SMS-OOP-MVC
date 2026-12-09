<!-- 
  REST API endpoint for creating a new category.
  File: Backend/api/categories/create.php
-->
<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function sendJson(int $status, array $payload): void
{
	http_response_code($status);
	echo json_encode($payload, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
	exit;
}

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'POST') {
	header('Allow: POST');
	sendJson(405, ['success' => false, 'message' => 'Method not allowed']);
}

$input = json_decode(file_get_contents('php://input'), true);
$name = $input['name'] ?? '';
if ($name === '') {
	sendJson(400, ['success' => false, 'message' => 'Category name is required']);
}

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: '';
$dbUser = getenv('DB_USER') ?: '';
$dbPassword = getenv('DB_PASSWORD') ?: '';

if ($dbName === '' || $dbUser === '') {
	sendJson(500, ['success' => false, 'message' => 'Database configuration is missing']);
}

try {
	$pdo = new PDO(
		"mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
		$dbUser,
		$dbPassword,
		[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
	);

	$query = $pdo->prepare('INSERT INTO `categories` (`name`) VALUES (:name)');
	$query->bindValue(':name', $name, PDO::PARAM_STR);
	$query->execute();

	sendJson(201, ['success' => true, 'message' => 'Category created successfully', 'id' => (int)$pdo->lastInsertId()]);
} catch (Throwable $exception) {
	error_log('Category create API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to create category']);
}
?>
