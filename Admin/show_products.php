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

    // Query to get all products from our_products table
    $stmt = $conn->prepare("SELECT id, Product_name, status, created_at FROM our_products ORDER BY created_at DESC");
    $stmt->execute();

    // Fetch all products
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    // Return success response
    echo json_encode([
        "status" => "success",
        "data" => $products
    ]);

} catch (Exception $e) {
    // Handle error
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
