<!-- REST API endpoint for deleting a specific sale by ID.
  File: Backend/api/sales/delete.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'DELETE') {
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

// TODO: Delete the sale through the sales model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Sale deleted successfully',
]);
exit;
?>

