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

$username = $data['username'];
$password = $data['password'];

// Optional: Check if the username already exists
$stmt = $conn->prepare("SELECT id FROM users WHERE username = :username");
$stmt->execute([':username' => $username]);
if ($stmt->fetch()) {
  echo json_encode(["status" => "error", "message" => "Username already exists"]);
  exit();
}

// Insert new user securely
$stmt = $conn->prepare("INSERT INTO users (username, password) VALUES (:username, :password)");

// Optional: Hash password before storing it! (Highly recommended)
// $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

if ($stmt->execute([':username' => $username, ':password' => $password])) {
  echo json_encode(["status" => "success", "message" => "User created successfully"]);
} else {
  echo json_encode(["status" => "error", "message" => "Failed to create user"]);
}
?>
