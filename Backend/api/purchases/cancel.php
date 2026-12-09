<!-- REST API endpoint for canceling a specific purchase.
     File: Backend/api/purchases/cancel.php
 -->
<?php
// REST API endpoint for canceling a specific purchase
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

if (!isset($db) || !$data || !isset($data->id)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid purchase data."));
    exit;
}

// Create a new Purchase object
$purchase = new Purchase($db);
$purchase->id = $data->id;

// Cancel the purchase
if ($purchase->cancel()) {
    http_response_code(200);
    echo json_encode(array("message" => "Purchase canceled successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to cancel purchase."));
}
?>
