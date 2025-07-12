<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
require_once __DIR__ . '/../connection/conn.php';

try {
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
        ORDER BY pb.id DESC
    ");
    $stmt->execute();
    $batches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "count" => count($batches),
        "data" => $batches
    ]);
} catch (Exception $e) {
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
