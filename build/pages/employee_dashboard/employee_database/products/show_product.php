<?php
header('Content-Type: application/json');
session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');

// Debug: Log session info
error_log("Session data: " . print_r($_SESSION, true));

if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee') {
    echo json_encode(['success' => false, 'products' => [], 'message' => 'Unauthorized access. Session: ' . json_encode($_SESSION)]);
    exit;
}

// Debug: Test database connection
if ($conn->connect_error) {
    echo json_encode(['success' => false, 'products' => [], 'message' => 'Database connection failed: ' . $conn->connect_error]);
    exit;
}

// Debug: Check if table exists and has data
$test_query = "SELECT COUNT(*) as count FROM our_products";
$test_result = $conn->query($test_query);
if ($test_result) {
    $count = $test_result->fetch_assoc()['count'];
    error_log("Total products in table: " . $count);
} else {
    error_log("Error checking table: " . $conn->error);
}

// Temporarily show all products for testing
$stmt = $conn->prepare('SELECT id, product_name, created_at, added_by, branch_id FROM our_products ORDER BY created_at DESC');
if (!$stmt) {
    echo json_encode(['success' => false, 'products' => [], 'message' => 'Prepare failed: ' . $conn->error]);
    exit;
}

$stmt->execute();
$result = $stmt->get_result();
$products = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
    error_log("Found " . count($products) . " products");
} else {
    error_log("No products found or query failed");
}

$stmt->close();
$conn->close();

echo json_encode([
    'success' => true, 
    'products' => $products, 
    'message' => 'Products loaded successfully',
    'debug' => [
        'session_loggedin' => isset($_SESSION['loggedin']),
        'session_user_type' => $_SESSION['user_type'] ?? 'not_set',
        'products_count' => count($products)
    ]
]);
?>