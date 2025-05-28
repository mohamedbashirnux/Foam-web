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

if (!isset($data['product_name']) || empty(trim($data['product_name']))) {
    echo json_encode(["status" => "error", "message" => "Product name is required"]);
    exit();
}

if (!isset($data['quantity']) || !is_numeric($data['quantity'])) {
    echo json_encode(["status" => "error", "message" => "Valid quantity is required"]);
    exit();
}

if (!isset($data['start_time']) || empty(trim($data['start_time']))) {
    echo json_encode(["status" => "error", "message" => "Start time is required"]);
    exit();
}

if (!isset($data['status']) || empty(trim($data['status']))) {
    echo json_encode(["status" => "error", "message" => "Status is required"]);
    exit();
}

// Assign values
$id = trim($data['id']);
$product_name = trim($data['product_name']);
$quantity = (int)$data['quantity'];
$start_time = trim($data['start_time']);
$status = trim($data['status']);

// Insert into DB
$stmt = $conn->prepare("
    INSERT INTO product_output (id, product_name, quantity, start_time, status)
    VALUES (:id, :product_name, :quantity, :start_time, :status)
");

if ($stmt->execute([
    ':id' => $id,
    ':product_name' => $product_name,
    ':quantity' => $quantity,
    ':start_time' => $start_time,
    ':status' => $status
])) {
    echo json_encode(["status" => "success", "message" => "Product output added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add product output"]);
}
?>
