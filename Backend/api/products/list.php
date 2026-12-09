<!-- 
  REST API endpoint for listing all products.
  File: Backend/api/products/list.php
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

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'GET') {
	header('Allow: GET');
	sendJson(405, ['success' => false, 'message' => 'Method not allowed']);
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

	$query = $pdo->query('SELECT `id`, `name`, `price` FROM `products`');
	$products = $query->fetchAll();

	sendJson(200, ['success' => true, 'data' => $products]);
} catch (Throwable $exception) {
	error_log('Product list API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to fetch products']);
}

