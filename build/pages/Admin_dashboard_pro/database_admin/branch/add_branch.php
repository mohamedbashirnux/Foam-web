<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to add a branch.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $branch_name = isset($_POST['branch_name']) ? trim($_POST['branch_name']) : '';
    $location = isset($_POST['location']) ? trim($_POST['location']) : '';
    $added_by = $_SESSION['username']; // Get username from session
    
    if ($branch_name === '') {
        echo json_encode(['success' => false, 'message' => 'Branch name is required.']);
        exit;
    }
    
    $stmt = $conn->prepare('INSERT INTO branches (branch_name, location, added_by) VALUES (?, ?, ?)');
    $stmt->bind_param('sss', $branch_name, $location, $added_by);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Branch added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding branch.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 