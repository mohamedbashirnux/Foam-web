<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php'; // Your PDO connection

$data = json_decode(file_get_contents("php://input"), true);

// Check required fields
if (
    !isset($data['id']) ||
    !isset($data['name_product']) ||
    !isset($data['quantity']) ||
    !isset($data['start_time'])
) {
    echo json_encode(["status" => "error", "message" => "Missing required fields"]);
    exit();
}

$id = trim($data['id']);
$name_product = trim($data['name_product']);
$quantity = intval($data['quantity']);
$start_time = trim($data['start_time']);
$status = $data['status'] ?? 'pending'; // Default to 'pending' if not provided

try {
    // Check if ID already exists
    $stmt = $conn->prepare("SELECT id FROM production_batch WHERE id = :id");
    $stmt->execute([':id' => $id]);

    if ($stmt->fetch()) {
        echo json_encode(["status" => "error", "message" => "Production batch ID already exists"]);
        exit();
    }

    // Insert the new production batch
    $stmt = $conn->prepare("
        INSERT INTO production_batch (id, name_product, quantity, start_time, status)
        VALUES (:id, :name_product, :quantity, :start_time, :status)
    ");

    $success = $stmt->execute([
        ':id' => $id,
        ':name_product' => $name_product,
        ':quantity' => $quantity,
        ':start_time' => $start_time,
        ':status' => $status
    ]);

    if ($success) {
        echo json_encode(["status" => "success", "message" => "Production batch created successfully"]);
    } else {
        echo json_encode(["status" => "error", "message" => "Failed to create production batch"]);
    }

} catch (PDOException $e) {
    echo json_encode(["status" => "error", "message" => "Database error: " . $e->getMessage()]);
}
?>
