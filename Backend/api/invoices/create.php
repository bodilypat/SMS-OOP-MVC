<!-- REST API endpoint for creating a new invoice.
  File: Backend/api/invoices/create.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// TODO: Create the invoice through the invoices model/controller.
http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Invoice created successfully',
]);
exit;
?>

