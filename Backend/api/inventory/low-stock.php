<!-- REST API endpoint for retrieving low stock inventory items.
     File: Backend/api/inventory/low-stock.php
 -->
<?php
// REST API endpoint for retrieving low stock inventory items
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Inventory.php';

if (!class_exists('Database')) {
    http_response_code(500);
    echo json_encode(array("message" => "Database class is unavailable."));
    exit;
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit;
}

if (!class_exists('Inventory')) {
    http_response_code(500);
    echo json_encode(array("message" => "Inventory model is unavailable."));
    exit;
}

// Create a new Inventory object
$inventory = new Inventory($db);

// Get low stock inventory items
$lowStock = $inventory->getLowStock();
if ($lowStock !== false) {
    http_response_code(200);
    echo json_encode($lowStock);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to retrieve low stock inventory items."));
}
?>

