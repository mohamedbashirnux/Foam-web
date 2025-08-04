<?php
// Set response type to JSON
header('Content-Type: application/json');

// DB connection
require_once('../../../Admin_dashboard_pro/connection/conn.php');

// Query all orders
$sql = "SELECT bp.*, op.product_name AS product FROM buy_product bp
        JOIN our_products op ON bp.product_id = op.id
        ORDER BY bp.created_at DESC";
$result = $conn->query($sql);

// Prepare data array
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Close DB connection
$conn->close();

// Return JSON response
echo json_encode([
    'success' => true,
    'orders' => $orders
]);
?>
    