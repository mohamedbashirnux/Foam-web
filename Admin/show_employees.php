<?php
ob_start();
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit();
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    http_response_code(405);
    echo json_encode(["status" => "error", "message" => "Method not allowed"]);
    exit();
}

try {
    require_once __DIR__ . '/../connection/conn.php'; // PDO $conn

    // Select all employees WITHOUT position
    $stmt = $conn->prepare("
        SELECT e.id, e.full_name, e.email, e.phone, e.added_by_admin, e.created_at, 
               b.branch_name, b.location
        FROM employees e
        JOIN branches b ON e.branch_id = b.id
        ORDER BY e.id DESC
    ");
    
    $stmt->execute();
    $employees = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    echo json_encode([
        "status" => "success",
        "count" => count($employees),
        "data" => $employees
    ]);
    
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}

ob_end_flush();
?>
