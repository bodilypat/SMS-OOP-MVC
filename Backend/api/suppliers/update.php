<!-- 
  REST API endpoint for updating a supplier by ID.
  File: Backend/api/suppliers/update.php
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

if (($_SERVER['REQUEST_METHOD'] ?? '') !== 'PUT') {
	header('Allow: PUT');
	sendJson(405, ['success' => false, 'message' => 'Method not allowed']);
}

$id = (int)($_GET['id'] ?? 0);
if ($id <= 0) {
	sendJson(400, ['success' => false, 'message' => 'Invalid supplier ID']);
}

$input = json_decode(file_get_contents('php://input'), true);
$name = trim((string)($input['name'] ?? ''));
$email = trim((string)($input['email'] ?? ''));
$phone = trim((string)($input['phone'] ?? ''));
$address = trim((string)($input['address'] ?? ''));

if ($name === '' || $email === '' || $phone === '' || $address === '') {
	sendJson(400, ['success' => false, 'message' => 'All fields are required']);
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

	$query = $pdo->prepare('UPDATE `suppliers` SET `name` = :name, `email` = :email, `phone` = :phone, `address` = :address WHERE `id` = :id');
	$query->bindValue(':name', $name, PDO::PARAM_STR);
	$query->bindValue(':email', $email, PDO::PARAM_STR);
	$query->bindValue(':phone', $phone, PDO::PARAM_STR);
	$query->bindValue(':address', $address, PDO::PARAM_STR);
	$query->bindValue(':id', $id, PDO::PARAM_INT);
	$query->execute();

	sendJson(200, ['success' => true, 'message' => 'Supplier updated successfully']);
} catch (Throwable $exception) {
	error_log('Supplier update API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to update supplier']);
}
?>
