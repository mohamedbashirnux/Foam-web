<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to get branch data.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    $id = isset($_GET['id']) ? intval($_GET['id']) : 0;
    
    if ($id === 0) {
        echo json_encode(['success' => false, 'message' => 'Branch ID is required.']);
        exit;
    }
    
    $stmt = $conn->prepare('SELECT id, branch_name, location FROM branches WHERE id = ?');
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $branch = $result->fetch_assoc();
        echo json_encode(['success' => true, 'branch' => $branch]);
    } else {
        echo json_encode(['success' => false, 'message' => 'Branch not found.']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 