<!-- REST API endpoint for creating a new payment.
     File: Backend/api/payments/create.php
 -->
     
<?php
// REST API endpoint for creating a new payment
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

if (!isset($db) || !$data || !isset($data->amount, $data->method, $data->user_id)) {
    http_response_code(400);
    echo json_encode(array("message" => "Invalid payment data."));
    exit;
}

// Create a new Payment object
$payment = new Payment($db);

// Set payment properties from the received data
$payment->amount = $data->amount;
$payment->method = $data->method;
$payment->user_id = $data->user_id;

// Create the payment
if ($payment->create()) {
    http_response_code(201);
    echo json_encode(array("message" => "Payment created successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to create payment."));
}
?>

