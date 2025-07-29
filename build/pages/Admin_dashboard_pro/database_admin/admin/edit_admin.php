<?php
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    if ($id === 0 || $username === '') {
        echo json_encode(['success' => false, 'message' => 'ID and username are required.']);
        exit;
    }
    
    // If password is provided, update both username and password
    if ($password !== '') {
        $stmt = $conn->prepare('UPDATE admins SET username = ?, password = ? WHERE id = ?');
        $stmt->bind_param('ssi', $username, $password, $id);
    } else {
        // If no password provided, only update username
        $stmt = $conn->prepare('UPDATE admins SET username = ? WHERE id = ?');
        $stmt->bind_param('si', $username, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Admin updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating admin.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 