<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php'; // Your PDO connection

$data = json_decode(file_get_contents("php://input"), true);

// Check for required data
if (!isset($data['fullname']) || empty(trim($data['fullname']))) {
    echo json_encode(["status" => "error", "message" => "Full name is required"]);
    exit();
}

$fullname = trim($data['fullname']);
$position = isset($data['position']) ? trim($data['position']) : null;
$phone = isset($data['phone']) ? trim($data['phone']) : null;
$added_by = isset($data['added_by']) ? trim($data['added_by']) : null;

// Insert new employee
$stmt = $conn->prepare("
    INSERT INTO employees (fullname, position, phone, added_by)
    VALUES (:fullname, :position, :phone, :added_by)
");

if ($stmt->execute([
    ':fullname' => $fullname,
    ':position' => $position,
    ':phone' => $phone,
    ':added_by' => $added_by
])) {
    echo json_encode(["status" => "success", "message" => "Employee added successfully"]);
} else {
    echo json_encode(["status" => "error", "message" => "Failed to add employee"]);
}
?>
