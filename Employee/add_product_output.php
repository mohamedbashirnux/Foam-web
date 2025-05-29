<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Database connection (PDO)
require_once __DIR__ . '/../connection/conn.php'; // adjust path if needed

// Get raw input data
$data = json_decode(file_get_contents("php://input"), true);

// Check required fields
if (!isset($data['id']) || empty(trim($data['id']))) {
    echo json_encode(["status" => "error", "message" => "Batch ID is required"]);
    exit();
}

if (!isset($data['name_product']) || empty(trim($data['name_product']))) {
    echo json_encode(["status" => "error", "message" => "Product name is required"]);
    exit();
}

if (!isset($data['quantity']) || !is_numeric($data['quantity'])) {
    echo json_encode(["status" => "error", "message" => "Valid quantity is required"]);
    exit();
}

if (!isset($data['produced_time']) || empty(trim($data['produced_time']))) {
    echo json_encode(["status" => "error", "message" => "Produced time is required"]);
    exit();
}

if (!isset($data['status']) || empty(trim($data['status']))) {
    echo json_encode(["status" => "error", "message" => "Status is required"]);
    exit();
}

// Assign values
$id = trim($data['id']);
$name_product = trim($data['name_product']);
$quantity = (int)$data['quantity'];
$produced_time = trim($data['produced_time']);
$status = trim($data['status']);

// Insert into DB
$stmt = $conn->prepare("
    INSERT INTO product_output (id, name_product, quantity, produced_time, status)
    VALUES (:id, :name_product, :quantity, :produced_time, :status)
");

if ($stmt->execute([
    ':id' => $id,
    ':name_product' => $name_product,
    ':quantity' => $quantity,
    ':produced_time' => $produced_time,
    ':status' => $status
])) {
    echo json_encode(["status" => "success", "message" => "Product output added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add product output"]);
}
?>
