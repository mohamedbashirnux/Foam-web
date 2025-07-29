<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to edit a branch.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $branch_name = isset($_POST['branch_name']) ? trim($_POST['branch_name']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    
    if ($id === 0 || $branch_name === '') {
        echo json_encode(['success' => false, 'message' => 'ID and branch name are required.']);
        exit;
    }
    
    $stmt = $conn->prepare('UPDATE branches SET branch_name = ?, location = ? WHERE id = ?');
    $stmt->bind_param('ssi', $branch_name, $location, $id);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Branch updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating branch.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 