<!-- REST API endpoint for updating a specific sale by ID.
  File: Backend/api/sales/update.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'PUT') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

$saleId = isset($_GET['id']) ? intval($_GET['id']) : 0;

if ($saleId <= 0) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid sale ID']);
    exit;
}

$data = json_decode(file_get_contents('php://input'), true);

if (!is_array($data)) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Invalid JSON payload']);
    exit;
}

// TODO: Update the sale data through the sales model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Sale updated successfully',
    'data' => $data,
]);
exit;
?>
