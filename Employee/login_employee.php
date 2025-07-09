<?php
// Headers for JSON & CORS
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

// Handle preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

// DB connection (PDO)
require_once __DIR__ . '/../connection/conn.php';

// Get JSON input
$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['username']) || !isset($data['password'])) {
    echo json_encode([
        "status" => "error",
        "message" => "Username and password are required"
    ]);
    exit();
}

$username = trim($data['username']);
$password = trim($data['password']);

// Prepare statement (PDO)
$stmt = $conn->prepare("SELECT id, fullname, phone, added_by, username, password FROM employees WHERE username = :username");
$stmt->execute([':username' => $username]);
$employee = $stmt->fetch(PDO::FETCH_ASSOC);

if ($employee && password_verify($password, $employee['password'])) {
    // Success login
    unset($employee['password']); // Don't return password in response
    echo json_encode([
        "status" => "success",
        "message" => "Login successful",
        "employee" => $employee
    ]);
} else {
    echo json_encode([
        "status" => "error",
        "message" => "Invalid username or password"
    ]);
}
