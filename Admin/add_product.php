<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    // Get the raw POST data
    $rawData = file_get_contents("php://input");
    
    // Decode the JSON data
    $data = json_decode($rawData, true);
    
    // Validate required fields
    if (!isset($data['id'])) {
        throw new Exception("Product ID is required");
    }
    if (!isset($data['Product_name'])) {
        throw new Exception("Product name is required");
    }
    
    $id = trim($data['id']);
    $productName = trim($data['Product_name']);
    $status = isset($data['status']) ? trim($data['status']) : 'Active';
    
    // Validate status
    if ($status !== 'Active' && $status !== 'Inactive') {
        throw new Exception("Status must be either 'Active' or 'Inactive'");
    }
    
    // Check if product ID already exists
    $checkIdStmt = $conn->prepare("SELECT id FROM our_products WHERE id = :id");
    $checkIdStmt->execute([':id' => $id]);
    
    if ($checkIdStmt->fetch()) {
        throw new Exception("Product ID already exists");
    }
    
    // Check if product name already exists
    $checkNameStmt = $conn->prepare("SELECT id FROM our_products WHERE Product_name = :Product_name");
    $checkNameStmt->execute([':Product_name' => $productName]);
    
    if ($checkNameStmt->fetch()) {
        throw new Exception("Product name already exists");
    }
    
    // Insert the new product
    $insertStmt = $conn->prepare("
        INSERT INTO our_products (id, Product_name, status) 
        VALUES (:id, :Product_name, :status)
    ");
    
    $result = $insertStmt->execute([
        ':id' => $id,
        ':Product_name' => $productName,
        ':status' => $status
    ]);
    
    if ($result) {
        echo json_encode([
            "status" => "success",
            "message" => "Product added successfully"
        ]);
    } else {
        throw new Exception("Failed to add product");
    }
    
} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>