<?php
header('Content-Type: application/json');
session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee' || !isset($_SESSION['branch_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized or missing branch info.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_name = isset($_POST['product_name']) ? trim($_POST['product_name']) : '';
    
    if (empty($product_name)) {
        echo json_encode(['success' => false, 'message' => 'Product name is required.']);
        exit;
    }
    
    $added_by = $_SESSION['username'];
    $branch_id = $_SESSION['branch_id'];
    $created_at = date('Y-m-d H:i:s');
    
    $stmt = $conn->prepare('INSERT INTO our_products (product_name, created_at, added_by, branch_id) VALUES (?, ?, ?, ?)');
    $stmt->bind_param('sssi', $product_name, $created_at, $added_by, $branch_id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product added successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error: Could not add product.']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>