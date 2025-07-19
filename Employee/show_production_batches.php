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

    $stmt = $conn->prepare("
        SELECT 
            pb.id,
            pb.quantity,
            pb.image1,
            pb.image2,
            pb.image3,
            pb.created_at,
            pb.added_by,
            p.product_name
        FROM 
            production_batch pb
        JOIN 
            our_products p ON pb.product_id = p.id
        WHERE pb.added_by = :added_by
        ORDER BY pb.id DESC
    ");
    $stmt->execute([':added_by' => $added_by]);
    $batches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "count" => count($batches),
        "data" => $batches
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
?>