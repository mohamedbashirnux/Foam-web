<?php
session_start();
header('Content-Type: application/json');
require_once(__DIR__ . '/../../connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    echo json_encode(['success' => false, 'message' => 'You must be logged in to view employees.']);
    exit;
}

$sql = 'SELECT e.*, b.branch_name, b.location AS branch_location
        FROM employees e 
        LEFT JOIN branches b ON e.branch_id = b.id 
        ORDER BY e.id DESC';
$result = $conn->query($sql);

$employees = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        // Don't send password in the response
        unset($row['password']);
        $employees[] = $row;
    }
    echo json_encode(['success' => true, 'employees' => $employees]);
} else {
    echo json_encode(['success' => false, 'message' => 'Error fetching employees.']);
}

$conn->close();
?> 