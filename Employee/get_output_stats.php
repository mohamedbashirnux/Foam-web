<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');  // Changed to GET
header('Access-Control-Allow-Headers: Content-Type');

require_once '../connection/conn.php';  // Fixed path

try {
    // Get total product output
    $stmt = $conn->query("SELECT COUNT(*) as total FROM product_output");
    $total = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

    echo json_encode([
        'status' => 'success',
        'data' => [
            'total' => (int)$total
        ]
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>