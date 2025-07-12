<?php
// Prevent any output before headers
ob_start();

// Set headers
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// Only allow POST requests
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode([
        "status" => "error",
        "message" => "Method not allowed"
    ]);
    exit();
}

try {
    // Include PDO connection
    require_once __DIR__ . '/../connection/conn.php'; // $conn = new PDO(...);

    // Check if connection is working
    if (!$conn) {
        throw new Exception("Database connection failed");
    }

    // Get raw input
    $input = file_get_contents("php://input");
    if (empty($input)) {
        throw new Exception("No data received");
    }

    // Decode JSON
    $data = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) {
        throw new Exception("Invalid JSON: " . json_last_error_msg());
    }

    // Validate input
    if (!isset($data['branch_name']) || empty(trim($data['branch_name']))) {
        throw new Exception("Branch name is required");
    }

    $branchName = trim($data['branch_name']);
    $location = isset($data['location']) ? trim($data['location']) : '';
    $addedBy = isset($data['added_by']) ? trim($data['added_by']) : '';

    // Check for duplicate branch name
    $checkStmt = $conn->prepare("SELECT id FROM branches WHERE branch_name = :branch_name");
    $checkStmt->execute([':branch_name' => $branchName]);

    if ($checkStmt->rowCount() > 0) {
        throw new Exception("Branch already exists");
    }

    // Insert new branch
    $insertStmt = $conn->prepare("INSERT INTO branches (branch_name, location, added_by) VALUES (:branch_name, :location, :added_by)");
    $insertStmt->execute([
        ':branch_name' => $branchName,
        ':location' => $location,
        ':added_by' => $addedBy
    ]);

    // Success response
    echo json_encode([
        "status" => "success",
        "message" => "Branch added successfully",
        "data" => [
            "branch_name" => $branchName,
            "location" => $location,
            "added_by" => $addedBy
        ]
    ]);

} catch (Exception $e) {
    error_log("Branch API Error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
} catch (Error $e) {
    error_log("PHP Fatal Error: " . $e->getMessage());
    echo json_encode([
        "status" => "error",
        "message" => "Internal server error"
    ]);
}

// Send output
ob_end_flush();
?>
