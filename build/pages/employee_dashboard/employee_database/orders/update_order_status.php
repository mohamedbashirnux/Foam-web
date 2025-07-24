<?php
header('Content-Type: application/json');
session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');



if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $status = isset($_POST['status']) ? trim($_POST['status']) : '';
    $allowed = ['pending', 'completed', 'cancelled'];
    if (!$id || !in_array($status, $allowed)) {
        echo json_encode(['success' => false, 'message' => 'Invalid input.']);
        exit;
    }
    $stmt = $conn->prepare('UPDATE buy_product SET status = ?, updated_at = NOW() WHERE id = ?');
    $stmt->bind_param('si', $status, $id);
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Order status updated!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>