<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

try {
    $data = json_decode(file_get_contents("php://input"), true);

    // ✅ Validate required fields
    if (!isset($data['branch_name']) || empty(trim($data['branch_name']))) {
        throw new Exception("Branch name is required");
    }

    $branchName = trim($data['branch_name']);
    $location = isset($data['location']) ? trim($data['location']) : null;
    $addedBy = isset($data['added_by']) ? trim($data['added_by']) : null;

    // 🔁 Check for duplicate branch name
    $checkStmt = $conn->prepare("SELECT id FROM branches WHERE branch_name = ?");
    $checkStmt->bind_param("s", $branchName);
    $checkStmt->execute();
    $checkResult = $checkStmt->get_result();

    if ($checkResult->num_rows > 0) {
        throw new Exception("Branch already exists");
    }

    // ✅ Insert branch with added_by
    $insertStmt = $conn->prepare("INSERT INTO branches (branch_name, location, added_by) VALUES (?, ?, ?)");
    $insertStmt->bind_param("sss", $branchName, $location, $addedBy);

    if ($insertStmt->execute()) {
        echo json_encode([
            "status" => "success",
            "message" => "Branch added successfully"
        ]);
    } else {
        throw new Exception("Failed to add branch");
    }

} catch (Exception $e) {
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage()
    ]);
}
?>
