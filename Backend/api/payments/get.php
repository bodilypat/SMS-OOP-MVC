<!-- REST API endpoint for retrieving payments.
     File: Backend/api/payments/get.php
 -->
<?php
// REST API endpoint for retrieving payments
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

// Retrieve all payments
$stmt = $payment->getAll();
$payments = $stmt->fetchAll(PDO::FETCH_ASSOC);

if ($payments) {
    http_response_code(200);
    echo json_encode($payments);
} else {
    http_response_code(404);
    echo json_encode(array("message" => "No payments found."));
}
?>
