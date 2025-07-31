<?php
header('Content-Type: application/json');
session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee' || !isset($_SESSION['branch_id'])) {
    echo json_encode(['success' => false, 'batches' => [], 'message' => 'Unauthorized or missing branch info.']);
    exit;
}

$branch_id = $_SESSION['branch_id'];

$sql = "SELECT 
            pb.id,
            pb.product_id,
            pb.quantity,
            pb.image1,
            pb.image2,
            pb.image3,
            pb.created_at,
            pb.added_by,
            pb.product_description,
            pb.purchase_price,
            p.product_name
        FROM 
            production_batch AS pb
        JOIN 
            our_products AS p ON pb.product_id = p.id
        WHERE 
            pb.branch_id = ?
        ORDER BY 
            pb.created_at DESC";

$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $branch_id);
$stmt->execute();
$result = $stmt->get_result();
$batches = [];
if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $batches[] = $row;
    }
}
$stmt->close();
$conn->close();

echo json_encode(['success' => true, 'batches' => $batches]);
?> 