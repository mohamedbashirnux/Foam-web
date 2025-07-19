<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: DELETE');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    if (!isset($data['id'])) {
        throw new Exception("Product ID is required");
    }

    $id = (int)$data['id'];

    $stmt = $conn->prepare("DELETE FROM our_products WHERE id = :id");
    $stmt->execute([':id' => $id]);

    echo json_encode([
        "status" => "success",
        "message" => "Product deleted successfully"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
