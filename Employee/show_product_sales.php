<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    $stmt = $conn->prepare("
        SELECT ps.id, op.product_name, ps.quantity, ps.customer_name,
               ps.given_by, ps.sale_date, ps.sale_status,
               ps.payment_method, ps.payment_reference, ps.notes
        FROM product_sales ps
        JOIN our_products op ON ps.product_id = op.id
        ORDER BY ps.id DESC
    ");
    $stmt->execute();
    $sales = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        "status" => "success",
        "count" => count($sales),
        "data" => $sales
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(["status" => "error", "message" => $e->getMessage()]);
}
