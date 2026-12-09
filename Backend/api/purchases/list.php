<!-- REST API endpoint for listing purchases.
     File: Backend/api/purchases/list.php
 -->
<?php
// REST API endpoint for listing purchases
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

// Retrieve the list of purchases
$purchases = $purchase->getAll();

if ($purchases) {
    http_response_code(200);
    echo json_encode($purchases);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No purchases found."));
}
?>
