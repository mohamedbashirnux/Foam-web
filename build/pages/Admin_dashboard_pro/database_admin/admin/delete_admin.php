<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'Admin ID is required.']);
        exit;
    }
    
    $stmt = $conn->prepare('DELETE FROM admins WHERE id = ?');
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Admin deleted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting admin.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 