<?php
ob_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
    exit();
}

try {
    require_once __DIR__ . '/../connection/conn.php'; // PDO $conn
    
    $input = file_get_contents("php://input");
    if (!$input) throw new Exception("No input data");
    
    $data = json_decode($input, true);
    if (json_last_error() !== JSON_ERROR_NONE) throw new Exception("Invalid JSON");

    // Required fields
    $required = ['full_name', 'username', 'password', 'email', 'branch_id', 'added_by_admin'];
    foreach ($required as $field) {
        if (empty($data[$field])) throw new Exception("$field is required");
    }

    $full_name = trim($data['full_name']);
    $username = trim($data['username']);
    $password = trim($data['password']); // later: hash this
    $email = trim($data['email']);
    $phone = isset($data['phone']) ? trim($data['phone']) : null;
    $branch_id = intval($data['branch_id']);
    $added_by_admin = trim($data['added_by_admin']);

    // Check if branch exists
    $branchCheck = $conn->prepare("SELECT id FROM branches WHERE id = :branch_id");
    $branchCheck->execute([':branch_id' => $branch_id]);
    if ($branchCheck->rowCount() === 0) throw new Exception("Branch ID $branch_id doesn't exist");

    // Check if email or username already exists
    $check = $conn->prepare("SELECT id FROM employees WHERE email = :email OR username = :username");
    $check->execute([':email' => $email, ':username' => $username]);
    if ($check->rowCount() > 0) throw new Exception("Email or Username already exists");

    // Save to DB
    $insert = $conn->prepare("
        INSERT INTO employees (full_name, username, password, email, phone, branch_id, added_by_admin) 
        VALUES (:full_name, :username, :password, :email, :phone, :branch_id, :added_by_admin)
    ");

    $insert->execute([
        ':full_name' => $full_name,
        ':username' => $username,
        ':password' => $password, // later hash this
        ':email' => $email,
        ':phone' => $phone,
        ':branch_id' => $branch_id,
        ':added_by_admin' => $added_by_admin
    ]);

    echo json_encode([
        "status" => "success",
        "message" => "Employee added successfully",
        "employee_id" => $conn->lastInsertId()
    ]);

} catch (Exception $e) {
    http_response_code(400);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

ob_end_flush();
?>
