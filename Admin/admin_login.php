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

try {
    // First try to login as admin
    $adminStmt = $conn->prepare("SELECT id, username, password FROM admins WHERE username = :username");
    $adminStmt->execute([':username' => $username]);
    $admin = $adminStmt->fetch(PDO::FETCH_ASSOC);

    if ($admin && $admin['password'] === $password) {
        echo json_encode([
            "status" => "success",
            "role" => "admin",
            "message" => "Admin login successful",
            "data" => [
                "id" => $admin['id'],
                "username" => $admin['username']
            ]
        ]);
        exit();
    }

    // If not admin, try to login as employee
    $empStmt = $conn->prepare("SELECT id, full_name, username, password, branch_id, email, phone, created_at FROM employees WHERE username = :username");
    $empStmt->execute([':username' => $username]);
    $employee = $empStmt->fetch(PDO::FETCH_ASSOC);

    if ($employee && $employee['password'] === $password) {
        echo json_encode([
            "status" => "success",
            "role" => "employee",
            "message" => "Employee login successful",
            "data" => [
                "id" => $employee['id'],
                "full_name" => $employee['full_name'],
                "username" => $employee['username'],
                "email" => $employee['email'],
                "phone" => $employee['phone'],
                "branch_id" => $employee['branch_id'],
                "created_at" => $employee['created_at']
            ]
        ]);
        exit();
    }

    // If both fail
    echo json_encode([
        "status" => "error",
        "message" => "Invalid username or password"
    ]);

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => "Server error: " . $e->getMessage()
    ]);
}
