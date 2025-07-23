<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

require_once('conn.php');

// ✅ JOIN production_batch with our_products to get product_name
$sql = "
SELECT 
    pb.id,
    pb.product_id,
    op.product_name,
    pb.quantity,
    pb.image1,
    pb.image2,
    pb.image3,
    pb.created_at,
    pb.added_by,
    pb.branch_id,
    pb.product_description,
    pb.purchase_price
FROM 
    production_batch pb
JOIN 
    our_products op ON pb.product_id = op.id
ORDER BY 
    pb.created_at DESC
";

$result = $conn->query($sql);

$products = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $products[] = $row;
    }
}

$conn->close();

echo json_encode([
    'status' => 'success',
    'products' => $products
]);
?>
