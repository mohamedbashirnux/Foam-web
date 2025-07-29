<?php
header('Content-Type: application/json');
session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = intval($_POST['id']);
    $product_name = trim($_POST['product_name']);
    $stmt = $conn->prepare('UPDATE our_products SET product_name = ? WHERE id = ?');
    $stmt->bind_param('si', $product_name, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Product updated!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Update failed.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>