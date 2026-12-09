<!-- REST API endpoint for updating an existing employee by ID.
     File: Backend/api/employees/update.php
 -->
<?php
// REST API endpoint for updating an existing employee by ID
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

// Get the employee ID from the query string
$id = $_GET['id'] ?? null;
if (!$id) {
    http_response_code(400);
    echo json_encode(array("message" => "Employee ID is required."));
    exit;
}

// Get POST data
$data = json_decode(file_get_contents("php://input"), true);

// Set employee properties
$employee->name = $data['name'] ?? null;
$employee->email = $data['email'] ?? null;
$employee->position = $data['position'] ?? null;

// Update the employee
if ($employee->update($id)) {
    http_response_code(200);
    echo json_encode(array("message" => "Employee updated successfully."));
} else {
    http_response_code(400);
    echo json_encode(array("message" => "Failed to update employee."));
}
?>
