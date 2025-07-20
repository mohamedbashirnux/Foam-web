<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
require_once __DIR__ . '/../connection/conn.php';

try {
    // Join with product name from our_products if needed
    $stmt = $conn->query("
        SELECT 
            b.id,
            b.product_id,
            p.product_name,
            b.quantity,
            b.image1,
            b.image2,
            b.image3,
            b.created_at,
            b.added_by
        FROM production_batch b
        LEFT JOIN our_products p ON b.product_id = p.id
        ORDER BY b.added_by ASC, b.created_at DESC
    ");

    $batches = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $report = [];

    foreach ($batches as $batch) {
        $user = $batch['added_by'] ?? 'Unknown';

        if (!isset($report[$user])) {
            $report[$user] = [];
        }

        $report[$user][] = [
            'id' => $batch['id'],
            'product_id' => $batch['product_id'],
            'product_name' => $batch['product_name'],
            'quantity' => $batch['quantity'],
            'images' => [
                $batch['image1'],
                $batch['image2'],
                $batch['image3']
            ],
            'created_at' => $batch['created_at']
        ];
    }

    echo json_encode([
        "status" => "success",
        "report" => $report
    ], JSON_PRETTY_PRINT);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
