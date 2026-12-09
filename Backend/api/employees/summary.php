<!-- REST API endpoint for retrieving a summary of employees.
     File: Backend/api/employees/summary.php
 -->
<?php
// REST API endpoint for retrieving a summary of employees
header('Content-Type: application/json');

// Include necessary files and initialize database connection
require_once __DIR__ . '/../../config/database.php';
require_once __DIR__ . '/../../models/Employee.php';

if (!class_exists('Database')) {
    http_response_code(500);
    echo json_encode(array("message" => "Database class is unavailable."));
    exit;
}

$database = new Database();
$db = $database->getConnection();

if (!$db) {
    http_response_code(500);
    echo json_encode(array("message" => "Database connection failed."));
    exit;
}

if (!class_exists('Employee')) {
    http_response_code(500);
    echo json_encode(array("message" => "Employee model is unavailable."));
    exit;
}

// Create a new Employee object
$employee = new Employee($db);

// Get the summary of employees
$summary = $employee->getSummary();
http_response_code(200);
echo json_encode($summary);
?>
