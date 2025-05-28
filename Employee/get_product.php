<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php'; // Your PDO connection

// Get product ID from query parameter
$id = isset($_GET['id']) ? trim($_GET['id']) : '';

if (empty($id)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Product ID is required'
    ]);
    exit();
}

try {
    // Query the our_products table
    $stmt = $conn->prepare("SELECT Product_name FROM our_products WHERE id = :id");
    $stmt->execute([':id' => $id]);
    
    $product = $stmt->fetch(PDO::FETCH_ASSOC);

    if ($product) {
        echo json_encode([
            'status' => 'success',
            'product_name' => $product['Product_name']
        ]);
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Product not found'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>