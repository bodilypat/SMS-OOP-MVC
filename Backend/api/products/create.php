<!-- 
  REST API endpoint for creating a product.
  File: Backend/api/products/create.php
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

$dbHost = getenv('DB_HOST') ?: 'localhost';
$dbName = getenv('DB_NAME') ?: '';
$dbUser = getenv('DB_USER') ?: '';
$dbPassword = getenv('DB_PASSWORD') ?: '';

if ($dbName === '' || $dbUser === '') {
	sendJson(500, ['success' => false, 'message' => 'Database configuration is missing']);
}

$input = json_decode(file_get_contents('php://input'), true);
if (!is_array($input)) {
	sendJson(400, ['success' => false, 'message' => 'Invalid input']);
}

$name = $input['name'] ?? null;
if ($name === null || !is_string($name) || trim($name) === '') {
	sendJson(400, ['success' => false, 'message' => 'Invalid product name']);
}

$price = $input['price'] ?? null;
if ($price === null || !is_numeric($price) || $price < 0) {
	sendJson(400, ['success' => false, 'message' => 'Invalid product price']);
}

try {
	$pdo = new PDO(
		"mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4",
		$dbUser,
		$dbPassword,
		[PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION, PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]
	);

	$query = $pdo->prepare('INSERT INTO `products` (`name`, `price`) VALUES (:name, :price)');
	$query->bindValue(':name', $name, PDO::PARAM_STR);
	$query->bindValue(':price', $price, PDO::PARAM_STR);
	$query->execute();

	sendJson(201, ['success' => true, 'message' => 'Product created successfully', 'id' => (int)$pdo->lastInsertId()]);
} catch (Throwable $exception) {
	error_log('Product create API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to create product']);
}

