<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to add an employee.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $full_name = isset($_POST['full_name']) ? trim($_POST['full_name']) : '';
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? trim($_POST['phone']) : '';
    $branch_id = isset($_POST['branch_id']) ? trim($_POST['branch_id']) : '';
    $added_by_admin = $_SESSION['username']; // Get the logged-in admin's username
    
    // Validation
    if ($full_name === '' || $username === '' || $password === '' || $email === '' || $branch_id === '') {
        echo json_encode(['success' => false, 'message' => 'All required fields must be filled.']);
        exit;
    }
    
    // Check if username already exists
    $check_stmt = $conn->prepare('SELECT id FROM employees WHERE username = ?');
    $check_stmt->bind_param('s', $username);
    $check_stmt->execute();
    $result = $check_stmt->get_result();
    if ($result->num_rows > 0) {
        echo json_encode(['success' => false, 'message' => 'Username already exists.']);
        $check_stmt->close();
        exit;
    }
    $check_stmt->close();
    
    // Insert new employee
    $stmt = $conn->prepare('INSERT INTO employees (full_name, username, password, email, phone, branch_id, added_by_admin) VALUES (?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('sssssss', $full_name, $username, $password, $email, $phone, $branch_id, $added_by_admin);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Employee added successfully.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Error adding employee.']);
    }
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request.']);
}
?>
