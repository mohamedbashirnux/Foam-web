<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    // Validate required field
    if (!isset($data['product_name']) || empty(trim($data['product_name']))) {
        throw new Exception("Product name is required");
    }

    $productName = trim($data['product_name']);
    $addedBy = isset($data['added_by']) ? trim($data['added_by']) : null;

    // Get branch_id for this employee
    $branchStmt = $conn->prepare("SELECT branch_id FROM employees WHERE username = :username");
    $branchStmt->execute([':username' => $addedBy]);
    $branchRow = $branchStmt->fetch(PDO::FETCH_ASSOC);

    if (!$branchRow) {
        throw new Exception("Employee not found");
    }
    $branchId = $branchRow['branch_id'];

    // Check for duplicate product name
    $checkStmt = $conn->prepare("SELECT id FROM our_products WHERE product_name = :product_name");
    $checkStmt->execute([':product_name' => $productName]);

    if ($checkStmt->fetch()) {
        throw new Exception("Product name already exists");
    }

    // Insert product with added_by and branch_id
    $insertStmt = $conn->prepare("
        INSERT INTO our_products (product_name, added_by, branch_id)
        VALUES (:product_name, :added_by, :branch_id)
    ");

    if ($insertStmt->execute([
        ':product_name' => $productName,
        ':added_by' => $addedBy,
        ':branch_id' => $branchId
    ])) {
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