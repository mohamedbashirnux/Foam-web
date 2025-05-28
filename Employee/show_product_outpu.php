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

// Include DB connection
require_once __DIR__ . '/../connection/conn.php';

try {
    // Confirm connection is working
    if (!isset($conn)) {
        throw new Exception("Database connection not found");
    }

    // Query to get all product outputs
    $stmt = $conn->prepare("SELECT id, product_name, quantity, start_time, status FROM product_output ORDER BY start_time DESC");
    $stmt->execute();

    // Fetch all rows
    $outputs = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Success response
    echo json_encode([
        "status" => "success",
        "data" => $outputs
    ]);

} catch (Exception $e) {
    // Error response
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
