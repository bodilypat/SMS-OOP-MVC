<!-- REST API endpoint for retrieving a specific invoice by ID.
  File: Backend/api/invoices/get.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$invoiceId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($invoiceId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid invoice ID']);
    exit;
}

// TODO: Retrieve the invoice through the invoices model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'data' => null, // Replace with actual invoice data
]);
exit;
?>

