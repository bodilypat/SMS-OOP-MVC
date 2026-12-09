<!-- REST API endpoint for creating a new sale.
 File: Backend/api/sales/create.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
    exit;
}

// TODO: Validate the sale data and persist it through the sales model/controller.
http_response_code(201);
echo json_encode([
    'success' => true,
    'message' => 'Sale created successfully',
    'data' => $data,
]);
exit;
?>



 