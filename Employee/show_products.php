<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    exit(0);
}

require_once __DIR__ . '/../connection/conn.php';

try {
    // Get the JSON input
    $data = json_decode(file_get_contents("php://input"), true);
    if (!isset($data['added_by'])) {
        throw new Exception("Missing added_by parameter");
    }
    $added_by = $data['added_by'];

    $stmt = $conn->prepare("SELECT id, product_name, added_by, created_at FROM our_products WHERE added_by = :added_by ORDER BY created_at DESC");
    $stmt->execute([':added_by' => $added_by]);
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "data" => $products
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>