<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

$data = json_decode(file_get_contents("php://input"), true);

if (!isset($data['username']) || !isset($data['password'])) {
    echo json_encode(["status" => "error", "message" => "Username and password are required"]);
    exit();
}

$username = trim($data['username']);
$password = trim($data['password']);

// Find the admin by username
$stmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = :username");
$stmt->execute([':username' => $username]);
$admin = $stmt->fetch(PDO::FETCH_ASSOC);

if ($admin && $admin['password'] === $password) {
    // Login success
    echo json_encode([
        "status" => "success",
        "message" => "Login successful",
        "admin" => [
            "id" => $admin['id'],
            "username" => $admin['username']
        ]
    ]);
} else {
    // Login failed
    echo json_encode([
        "status" => "error",
        "message" => "Invalid username or password"
    ]);
}