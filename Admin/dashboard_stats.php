<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../connection/conn.php';

try {
    // Get count of admins
    $adminStmt = $conn->query("SELECT COUNT(*) as admin_count FROM admins");
    $adminCount = $adminStmt->fetch(PDO::FETCH_ASSOC)['admin_count'];

    // Get count of employees
    $employeeStmt = $conn->query("SELECT COUNT(*) as employee_count FROM employees");
    $employeeCount = $employeeStmt->fetch(PDO::FETCH_ASSOC)['employee_count'];

    // Get count of branches
    $branchStmt = $conn->query("SELECT COUNT(*) as branch_count FROM branches");
    $branchCount = $branchStmt->fetch(PDO::FETCH_ASSOC)['branch_count'];

    // Get count of products
    $productStmt = $conn->query("SELECT COUNT(*) as product_count FROM our_products");
    $productCount = $productStmt->fetch(PDO::FETCH_ASSOC)['product_count'];

    // Get count of production batches
    $batchStmt = $conn->query("SELECT COUNT(*) as batch_count FROM production_batch");
    $batchCount = $batchStmt->fetch(PDO::FETCH_ASSOC)['batch_count'];

    echo json_encode([
        "status" => "success",
        "stats" => [
            "admins" => (int)$adminCount,
            "employees" => (int)$employeeCount,
            "branches" => (int)$branchCount,
            "products" => (int)$productCount,
            "batches" => (int)$batchCount
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>