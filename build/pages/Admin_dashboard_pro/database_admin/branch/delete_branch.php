<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to delete a branch.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    
    if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'Branch ID is required.']);
        exit;
    }
    
    $stmt = $conn->prepare('DELETE FROM branches WHERE id = ?');
    $stmt->bind_param('i', $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Branch deleted successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error deleting branch.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 