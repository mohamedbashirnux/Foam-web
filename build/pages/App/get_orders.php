<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: GET, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once('conn.php');

// Add debugging
error_log("GET parameters: " . json_encode($_GET));

$user_id = isset($_GET['user_id']) ? intval($_GET['user_id']) : 0;
error_log("User ID: " . $user_id);

if (!$user_id) {
    echo json_encode(['success' => false, 'message' => 'Missing user_id']);
    exit;
}

$sql = "
SELECT 
    bp.id,
    bp.product_id,
    op.product_name,
    bp.quantity,
    bp.purchase_price,
    bp.payment_method,
    bp.payment_phone,
    bp.status,
    bp.purchase_date
FROM 
    buy_product bp
LEFT JOIN 
    our_products op ON bp.product_id = op.id
WHERE 
    bp.user_id = ?
ORDER BY 
    bp.purchase_date DESC
";

$stmt = $conn->prepare($sql);
if (!$stmt) {
    error_log("Prepare failed: " . $conn->error);
    echo json_encode(['success' => false, 'message' => 'Database prepare error']);
    exit;
}

$stmt->bind_param('i', $user_id);
$stmt->execute();
$result = $stmt->get_result();

// Debug: Check if query executed successfully
if (!$result) {
    error_log("Query failed: " . $stmt->error);
    echo json_encode(['success' => false, 'message' => 'Query execution failed']);
    exit;
}

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Debug logging
error_log("Found " . count($orders) . " orders for user " . $user_id);
error_log("Orders data: " . json_encode($orders));

// Also check if there are any records in buy_product table for this user
$check_sql = "SELECT COUNT(*) as count FROM buy_product WHERE user_id = ?";
$check_stmt = $conn->prepare($check_sql);
$check_stmt->bind_param('i', $user_id);
$check_stmt->execute();
$check_result = $check_stmt->get_result();
$count_row = $check_result->fetch_assoc();
error_log("Total records in buy_product for user " . $user_id . ": " . $count_row['count']);

echo json_encode([
    'success' => true,
    'orders' => $orders,
    'debug' => [
        'user_id' => $user_id,
        'total_records' => $count_row['count'],
        'orders_count' => count($orders)
    ]
]);

$stmt->close();
$check_stmt->close();
$conn->close();
?>