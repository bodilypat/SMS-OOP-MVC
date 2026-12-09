<!-- REST API endpoint for retrieving a specific sale by ID.
  File: Backend/api/sales/get.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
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

// TODO: Fetch the sale details from the sales model/controller.
$sale = null; // Replace this with actual data fetching logic.

if (!$sale) {
    http_response_code(404);
    echo json_encode(['success' => false, 'message' => 'Sale not found']);
    exit;
}

http_response_code(200);
echo json_encode([
    'success' => true,
    'data' => $sale,
]);
exit;
?>
