<!-- 
  REST API endpoint for creating a new supplier.
  File: Backend/api/suppliers/create.php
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
$name = trim($input['name'] ?? '');
$email = trim($input['email'] ?? '');
$phone = trim($input['phone'] ?? '');
$address = trim($input['address'] ?? '');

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

	$query = $pdo->prepare('INSERT INTO `suppliers` (`name`, `email`, `phone`, `address`) VALUES (:name, :email, :phone, :address)');
	$query->bindValue(':name', $name, PDO::PARAM_STR);
	$query->bindValue(':email', $email, PDO::PARAM_STR);
	$query->bindValue(':phone', $phone, PDO::PARAM_STR);
	$query->bindValue(':address', $address, PDO::PARAM_STR);
	$query->execute();

	sendJson(201, ['success' => true, 'message' => 'Supplier created successfully', 'data' => ['id' => (int)$pdo->lastInsertId()]]);
} catch (Throwable $exception) {
	error_log('Supplier create API: ' . $exception->getMessage());
	sendJson(500, ['success' => false, 'message' => 'Unable to create supplier']);
}
?>

