<?php
// Set headers for JSON response and CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] == 'OPTIONS') {
    exit(0);
}

// Include database connection
require_once __DIR__ . '/../connection/conn.php';

try {
    // Check if connection exists
    if (!isset($conn)) {
        throw new Exception("Database connection not found");
    }

    // Prepare and execute the query to get all employees
    $stmt = $conn->prepare("SELECT id, fullname, position, phone, added_by FROM employees ORDER BY id DESC");
    $stmt->execute();

    // Fetch all employees
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return success response with employee data
    echo json_encode([
        "status" => "success",
        "data" => $employees
    ]);

} catch (Exception $e) {
    // Return error response
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
