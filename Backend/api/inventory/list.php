<!-- REST API endpoint for retrieving the list of inventory items.
     File: Backend/api/inventory/list.php
 -->
<?php
// REST API endpoint for retrieving the list of inventory items
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Inventory.php';

if (!class_exists('Inventory')) {
    http_response_code(500);
    echo json_encode(array("message" => "Inventory model is unavailable."));
    exit;
}

// Create a new Inventory object
$inventory = new Inventory($db);

// Get the list of inventory items
$items = $inventory->getList();
if ($items !== false) {
    http_response_code(200);
    echo json_encode($items);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to retrieve inventory list."));
}
?>

