<!-- REST API endpoint for listing all invoices.
  File: Backend/api/invoices/list.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// TODO: List all invoices through the invoices model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'data' => [], // Replace with actual list of invoices
]);
exit;
?>

