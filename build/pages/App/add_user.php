<?php
// ✅ Handle Cross-Origin requests for Flutter or any frontend
header("Access-Control-Allow-Origin: *");
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");
header('Content-Type: application/json');

// ✅ Handle OPTIONS preflight request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

// ✅ Must be POST
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo json_encode(['status' => 'error', 'message' => 'Only POST requests allowed']);
    exit();
}

// ✅ Get DB connection
require_once('conn.php');

// ✅ Check DB connection
if ($conn->connect_error) {
    echo json_encode(['status' => 'error', 'message' => 'Database connection failed']);
    exit;
}

// ✅ Read raw JSON input
$data = json_decode(file_get_contents("php://input"), true);

// ✅ Check if JSON is valid
if (!is_array($data)) {
    echo json_encode(['status' => 'error', 'message' => 'Invalid JSON format']);
    exit;
}

// ✅ Clean input
$fullname = trim($data['fullname'] ?? '');
$username = trim($data['username'] ?? '');
$password = trim($data['password'] ?? '');

// ✅ Validate input
if (empty($fullname) || empty($username) || empty($password)) {
    echo json_encode(['status' => 'error', 'message' => 'All fields are required.']);
    exit;
}

// ✅ Hash the password
$hashed_password = password_hash($password, PASSWORD_BCRYPT);

// ✅ Insert into DB
$stmt = $conn->prepare("INSERT INTO users (fullname, username, password) VALUES (?, ?, ?)");
$stmt->bind_param("sss", $fullname, $username, $hashed_password);

if ($stmt->execute()) {
    echo json_encode([
        'status' => 'success',
        'message' => 'User created successfully.',
        'data' => [
            'id' => $stmt->insert_id,
            'fullname' => $fullname,
            'username' => $username
        ]
    ]);
} else {
    if ($conn->errno === 1062) {
        echo json_encode(['status' => 'error', 'message' => 'Username already exists.']);
    } else {
        echo json_encode(['status' => 'error', 'message' => 'Something went wrong.']);
    }
}

$stmt->close();
$conn->close();
?>
