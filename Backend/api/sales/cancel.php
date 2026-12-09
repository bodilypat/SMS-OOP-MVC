<!-- REST API endpoint for canceling a specific sale by ID.
  File: Backend/api/sales/cancel.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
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

// TODO: Cancel the sale through the sales model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Sale canceled successfully',
]);
exit;
?>

