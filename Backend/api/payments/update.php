<!-- REST API endpoint for updating a payment.
     File: Backend/api/payments/update.php
 -->
<?php
// REST API endpoint for updating a payment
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

if (!isset($db) || !$data || !isset($data->id, $data->amount, $data->method, $data->user_id)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid payment data."));
    exit;
}

// Create a new Payment object
$payment = new Payment($db);

// Set payment properties from the received data
$payment->id = $data->id;
$payment->amount = $data->amount;
$payment->method = $data->method;
$payment->user_id = $data->user_id;

// Update the payment
if ($payment->update()) {
    http_response_code(200);
    echo json_encode(array("message" => "Payment updated successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to update payment."));
}
?>
