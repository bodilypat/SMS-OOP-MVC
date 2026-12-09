<!-- REST API endpoint for retrieving the payment summary.
     File: Backend/api/payments/summary.php
 -->
<?php
// REST API endpoint for retrieving the payment summary
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Payment.php';

if (!class_exists('Payment')) {
    http_response_code(500);
    echo json_encode(array("message" => "Payment model is unavailable."));
    exit;
}

// Create a new Payment object
$payment = new Payment($db);

// Retrieve the payment summary
$summary = $payment->getSummary();

if ($summary) {
    http_response_code(200);
    echo json_encode($summary);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No payment summary found."));
}
?>
