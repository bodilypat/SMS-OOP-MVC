<!-- 
  REST API endpoint for fetching a single category by ID.
  File: Backend/api/categories/get.php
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

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
	sendJson(400, ['success' => false, 'message' => 'Invalid category ID']);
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

	$query = $pdo->prepare('SELECT * FROM `categories` WHERE `id` = :id');
	$query->bindValue(':id', $id, PDO::PARAM_INT);
	$query->execute();
	$category = $query->fetch();

	if (!$category) {
		sendJson(404, ['success' => false, 'message' => 'Category not found']);
	}

	sendJson(200, ['success' => true, 'data' => $category]);
} catch (Throwable $exception) {
	error_log('Category get API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to fetch category']);
}
?>
