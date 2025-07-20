<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Only POST allowed");
    }

    $data = json_decode(file_get_contents("php://input"), true);

    // Validate required fields
    $required = ['product_id', 'quantity', 'customer_name', 'given_by', 'payment_method'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            throw new Exception("Missing required field: $field");
        }
    }

    $product_id = intval($data['product_id']);
    $quantity = intval($data['quantity']);
    $customer_name = trim($data['customer_name']);
    $given_by = trim($data['given_by']);
    $payment_method = trim($data['payment_method']);
    $payment_reference = $data['payment_reference'] ?? null;
    $notes = $data['notes'] ?? null;

    // Get branch_id for this employee
    $branchStmt = $conn->prepare("SELECT branch_id FROM employees WHERE username = :username");
    $branchStmt->execute([':username' => $given_by]);
    $branchRow = $branchStmt->fetch(PDO::FETCH_ASSOC);

    if (!$branchRow) {
        throw new Exception("Employee not found");
    }
    $branch_id = $branchRow['branch_id'];

    // Insert sale with branch_id
    $stmt = $conn->prepare("INSERT INTO product_sales 
        (product_id, quantity, customer_name, given_by, payment_method, payment_reference, notes, branch_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

    $stmt->execute([
        $product_id, $quantity, $customer_name, $given_by,
        $payment_method, $payment_reference, $notes, $branch_id
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Product sale recorded successfully",
        "sale_id" => $conn->lastInsertId()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>