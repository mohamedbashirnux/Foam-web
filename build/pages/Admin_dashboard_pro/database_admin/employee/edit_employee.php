<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to edit an employee.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = isset($_POST['id']) ? intval($_POST['id']) : 0;
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $branch_id = isset($_POST['branch_id']) ? trim($_POST['branch_id']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    
    if ($id === 0 || $full_name === '' || $username === '' || $email === '' || $branch_id === '') {
        echo json_encode(['success' => false, 'message' => 'ID and required fields must be filled.']);
        exit;
    }
    
    // Check if username already exists for other employees
    $check_stmt = $conn->prepare('SELECT id FROM employees WHERE username = ? AND id != ?');
    $check_stmt->bind_param('si', $username, $id);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists.']);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();
    
    // Update employee
    if ($password !== '') {
        // Update with password
        $stmt = $conn->prepare('UPDATE employees SET full_name = ?, username = ?, password = ?, email = ?, phone = ?, branch_id = ? WHERE id = ?');
        $stmt->bind_param('ssssssi', $full_name, $username, $password, $email, $phone, $branch_id, $id);
    } else {
        // Update without password
        $stmt = $conn->prepare('UPDATE employees SET full_name = ?, username = ?, email = ?, phone = ?, branch_id = ? WHERE id = ?');
        $stmt->bind_param('sssssi', $full_name, $username, $email, $phone, $branch_id, $id);
    }
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Employee updated successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error updating employee.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?> 