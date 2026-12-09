<!-- REST API endpoint for retrieving the summary of inventory items.
     File: Backend/api/inventory/summary.php
 -->
<?php
// REST API endpoint for retrieving the summary of inventory items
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

// Get the summary of inventory items
$summary = $inventory->getSummary();
if ($summary !== false) {
    http_response_code(200);
    echo json_encode($summary);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to retrieve inventory summary."));
}
?>
