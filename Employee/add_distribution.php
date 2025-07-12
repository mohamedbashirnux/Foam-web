<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['product_id'], $data['quantity'], $data['given_to'], $data['given_by'])) {
        throw new Exception("Missing required fields.");
    }

    $product_id = intval($data['product_id']);
    $quantity = intval($data['quantity']);
    $given_to = trim($data['given_to']);
    $given_by = trim($data['given_by']);

    if ($quantity <= 0) throw new Exception("Invalid quantity");

    $stmt = $conn->prepare("
        INSERT INTO product_distribution (product_id, quantity, given_to, given_by)
        VALUES (?, ?, ?, ?)
    ");
    $stmt->execute([$product_id, $quantity, $given_to, $given_by]);

    echo json_encode([
        "status" => "success",
        "message" => "Distribution recorded successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
