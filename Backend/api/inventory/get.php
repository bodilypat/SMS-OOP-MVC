<?php
// REST API endpoint for retrieving a specific inventory item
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

// Get the raw GET data
$id = isset($_GET['id']) ? intval($_GET['id']) : 0;
if ($id <= 0) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid inventory item ID."));
    exit;
}

// Create a new Inventory object
$inventory = new Inventory($db);
$inventory->id = $id;

// Get the specific inventory item
$item = $inventory->get();
if ($item !== false) {
    http_response_code(200);
    echo json_encode($item);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to retrieve inventory item."));
}
?>
