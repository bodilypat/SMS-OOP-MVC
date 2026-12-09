<!-- REST API endpoint for refunding a payment.
     File: Backend/api/payments/refund.php
 -->
<?php
// REST API endpoint for refunding a payment
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Payment.php';

if (!class_exists('Payment')) {
    http_response_code(500);
    echo json_encode(array("message" => "Payment model is unavailable."));
    exit;
}

// Get the raw POST data
$data = json_decode(file_get_contents("php://input"));

if (!isset($db) || !$data || !isset($data->id)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid payment data."));
    exit;
}

// Create a new Payment object
$payment = new Payment($db);

// Set payment ID from the received data
$payment->id = $data->id;

// Refund the payment
if ($payment->refund()) {
    http_response_code(200);
    echo json_encode(array("message" => "Payment refunded successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to refund payment."));
}
?>
