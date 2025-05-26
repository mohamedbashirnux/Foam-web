<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php'; // Your PDO connection

$data = json_decode(file_get_contents("php://input"), true);

// Check for missing data
if (!isset($data['username']) || !isset($data['password'])) {
    echo json_encode(["status" => "error", "message" => "Username and password are required"]);
    exit();
}

$username = trim($data['username']);
$password = trim($data['password']);

// Check if the username already exists
$stmt = $conn->prepare("SELECT id FROM admins WHERE username = :username");
$stmt->execute([':username' => $username]);

if ($stmt->fetch()) {
    echo json_encode(["status" => "error", "message" => "Username already exists"]);
    exit();
}

// Insert new admin WITHOUT hashing password (⚠️ only for testing, not secure)
$stmt = $conn->prepare("INSERT INTO admins (username, password) VALUES (:username, :password)");

if ($stmt->execute([':username' => $username, ':password' => $password])) {
    echo json_encode(["status" => "success", "message" => "Admin created successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to create admin"]);
}
?>
