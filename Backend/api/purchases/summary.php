<!-- REST API endpoint for retrieving the summary of purchases.
     File: Backend/api/purchases/summary.php
 -->
<?php
// REST API endpoint for retrieving the summary of purchases
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Purchase.php';

if (!class_exists('Purchase')) {
    http_response_code(500);
    echo json_encode(array("message" => "Purchase model is unavailable."));
    exit;
}

// Create a new Purchase object
$purchase = new Purchase($db);

// Get the summary of purchases
$summary = $purchase->getSummary();
if ($summary !== false) {
    http_response_code(200);
    echo json_encode($summary);
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to retrieve purchase summary."));
}
?>
