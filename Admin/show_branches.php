<?php
// Prevent output before headers
ob_start();

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow GET requests
if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Method not allowed"
    ]);
    exit();
}

try {
    // Include PDO connection
    require_once __DIR__ . '/../connection/conn.php'; // Make sure $conn is PDO

    // Check if connection is successful
    if (!isset($conn) || !$conn) {
        throw new Exception("Database connection failed");
    }

    // Check if branches table exists
    $tableCheck = $conn->query("SHOW TABLES LIKE 'branches'");
    if ($tableCheck->rowCount() === 0) {
        throw new Exception("Branches table does not exist");
    }

    // Prepare and execute SELECT query
    $stmt = $conn->prepare("SELECT id, branch_name, location, created_at, added_by FROM branches ORDER BY id DESC");
    $stmt->execute();
    $branches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Send success response
    echo json_encode([
        "status" => "success",
        "data" => $branches,
        "count" => count($branches)
    ]);

} catch (Exception $e) {
    // Log error
    error_log("Show Branches Error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
} catch (Error $e) {
    // Catch fatal PHP errors
    error_log("Show Branches PHP Error: " . $e->getMessage());

    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Internal server error"
    ]);
}

// End output buffer
ob_end_flush();
?>
