<!-- REST API endpoint for creating a purchase.
     File: Backend/api/purchases/create.php
 -->
<?php
// REST API endpoint for creating a purchase
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Purchase.php';

if (!class_exists('Purchase')) {
    http_response_code(500);
    echo json_encode(array("message" => "Purchase model is unavailable."));
    exit;
}

// Get the raw POST data
$data = json_decode(file_get_contents("php://input"));

if (!isset($db) || !$data || !isset($data->amount) || !isset($data->user_id)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid purchase data."));
    exit;
}

// Create a new Purchase object
$purchase = new Purchase($db);

// Set purchase properties from the received data
$purchase->amount = $data->amount;
$purchase->user_id = $data->user_id;

// Create the purchase
if ($purchase->create()) {
    http_response_code(201);
    echo json_encode(array("message" => "Purchase created successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to create purchase."));
}
?>
