<!-- REST API endpoint for listing all payments.
  File: Backend/api/payments/list.php
 -->
<?php
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Method not allowed']);
    exit;
}

// TODO: Implement the logic to list all payments through the payments model/controller.
http_response_code(200);
echo json_encode([
    'success' => true,
    'message' => 'Payments retrieved successfully',
    'data' => [] // Replace with actual payment data
]);
exit;
?>

