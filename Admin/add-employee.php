<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

$data = json_decode(file_get_contents("php://input"), true);

// Validate required fields
if (
    !isset($data['fullname']) || empty(trim($data['fullname'])) ||
    !isset($data['username']) || empty(trim($data['username'])) ||
    !isset($data['password']) || empty(trim($data['password']))
) {
    echo json_encode(["status" => "error", "message" => "Fullname, username, and password are required"]);
    exit();
}

$fullname = trim($data['fullname']);
$phone = isset($data['phone']) ? trim($data['phone']) : null;
$added_by = isset($data['added_by']) ? trim($data['added_by']) : null;
$username = trim($data['username']);
$password = password_hash(trim($data['password']), PASSWORD_BCRYPT); // Secure password 💪

// Check if username already exists
$checkStmt = $conn->prepare("SELECT id FROM employees WHERE username = :username");
$checkStmt->execute([':username' => $username]);

if ($checkStmt->fetch()) {
    echo json_encode(["status" => "error", "message" => "Username already exists"]);
    exit();
}

// Insert into DB
$stmt = $conn->prepare("
    INSERT INTO employees (fullname, phone, added_by, username, password)
    VALUES (:fullname, :phone, :added_by, :username, :password)
");

if ($stmt->execute([
    ':fullname' => $fullname,
    ':phone' => $phone,
    ':added_by' => $added_by,
    ':username' => $username,
    ':password' => $password
])) {
    echo json_encode(["status" => "success", "message" => "Employee added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add employee"]);
}
?>
