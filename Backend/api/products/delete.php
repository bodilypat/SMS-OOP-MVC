<!-- 
  REST API endpoint for deleting a product by ID.
  File: Backend/api/products/delete.php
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

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'DELETE') {
	header('Allow: DELETE');
	sendJson(405, ['success' => false, 'message' => 'Method not allowed']);
}

$id = $_GET['id'] ?? null;
if ($id === null || !is_numeric($id) || (int)$id <= 0) {
	sendJson(400, ['success' => false, 'message' => 'Invalid product ID']);
}
$id = (int)$id;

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

	$query = $pdo->prepare('DELETE FROM `products` WHERE `id` = :id');
	$query->bindValue(':id', $id, PDO::PARAM_INT);
	$query->execute();

	if ($query->rowCount() === 0) {
		sendJson(404, ['success' => false, 'message' => 'Product not found']);
	}

	sendJson(200, ['success' => true, 'message' => 'Product deleted successfully']);
} catch (Throwable $exception) {
	error_log('Product delete API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to delete product']);
}
?>
