<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET');

require_once '../connection/conn.php';

try {
    $period = $_GET['period'] ?? 'Today';
    
    // Calculate date range based on period
    $end_date = date('Y-m-d H:i:s');
    switch ($period) {
        case 'Today':
            $start_date = date('Y-m-d 00:00:00');
            break;
        case 'Yesterday':
            $start_date = date('Y-m-d 00:00:00', strtotime('-1 day'));
            $end_date = date('Y-m-d 23:59:59', strtotime('-1 day'));
            break;
        case 'Last 7 Days':                                     
            $start_date = date('Y-m-d 00:00:00', strtotime('-7 days'));
            break;
        case 'Last 30 Days':
            $start_date = date('Y-m-d 00:00:00', strtotime('-30 days'));
            break;
        default:
            $start_date = date('Y-m-d 00:00:00');
    }

    // Prepare and execute the query
    $stmt = $conn->prepare("
        SELECT id, name_product, quantity, produced_time, status 
        FROM product_output 
        WHERE produced_time BETWEEN ? AND ?
        ORDER BY produced_time DESC
    ");
    
    $stmt->execute([$start_date, $end_date]);
    $results = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo json_encode([
        'status' => 'success',
        'data' => $results
    ]);

} catch (PDOException $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        'status' => 'error',
        'message' => 'Server error: ' . $e->getMessage()
    ]);
}
?> 