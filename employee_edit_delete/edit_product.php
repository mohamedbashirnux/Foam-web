<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: PUT');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id']) || !isset($data['product_name'])) {
        throw new Exception("Product ID and new name are required");
    }

    $id = (int)$data['id'];
    $productName = trim($data['product_name']);

    $stmt = $conn->prepare("UPDATE our_products SET product_name = :product_name WHERE id = :id");
    $stmt->execute([
        ':product_name' => $productName,
        ':id' => $id
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Product updated successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
