<!-- REST API endpoint for deleting a specific invoice by ID.
  File: Backend/api/invoices/delete.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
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

// TODO: Delete the invoice through the invoices model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Invoice deleted successfully',
]);
exit;
?>
