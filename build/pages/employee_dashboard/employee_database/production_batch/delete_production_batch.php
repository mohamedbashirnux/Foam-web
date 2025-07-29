<?php
header('Content-Type: application/json');
session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee' || !isset($_SESSION['branch_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized or missing branch info.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batch_id = intval($_POST['batch_id']);
    $stmt = $conn->prepare('DELETE FROM production_batch WHERE id=?');
    $stmt->bind_param('i', $batch_id);

    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Batch deleted!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Delete failed.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>