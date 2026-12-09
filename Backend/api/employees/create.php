<!-- REST API endpoint for creating a new employee.
     File: Backend/api/employees/create.php
 -->
<?php
// REST API endpoint for creating a new employee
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

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

// Set employee properties
$employee->name = $data['name'] ?? null;
$employee->email = $data['email'] ?? null;
$employee->position = $data['position'] ?? null;

// Create the employee
if ($employee->create()) {
    http_response_code(201);
    echo json_encode(array("message" => "Employee created successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to create employee."));
}
?>
