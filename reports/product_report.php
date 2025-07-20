<?php

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');
require_once __DIR__ . '/../connection/conn.php';

try {
    // Fetch all products ordered by added_by then created_at
    $stmt = $conn->query("SELECT id, product_name, created_at, added_by FROM our_products ORDER BY added_by ASC, created_at DESC");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    $report = [];

    // Group by added_by
    foreach ($products as $product) {
        $person = $product['added_by'] ?? 'Unknown';
        if (!isset($report[$person])) {
            $report[$person] = [];
        }

        $report[$person][] = [
            'id' => $product['id'],
            'product_name' => $product['product_name'],
            'created_at' => $product['created_at']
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
