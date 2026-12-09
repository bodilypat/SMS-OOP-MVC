<!-- REST API endpoint for listing all sales.
  File: Backend/api/sales/list.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// TODO: Fetch the list of sales from the sales model/controller.
$sales = []; // Replace this with actual data fetching logic.

http_response_code(200);
echo json_encode([
    'success' => true,
    'data' => $sales,
]);
exit;
?>

