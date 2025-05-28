<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php'; // Your PDO connection

$data = json_decode(file_get_contents('php://input'), true);

// Validate required fields
if (!isset($data['batch_id']) || !isset($data['status'])) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Missing required fields'
    ]);
    exit();
}

$batch_id = trim($data['batch_id']);
$status = trim($data['status']);

// Validate status value
$allowed_statuses = ['pending', 'approved', 'in progress'];
if (!in_array(strtolower($status), $allowed_statuses)) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Invalid status value'
    ]);
    exit();
}

try {
    // Update batch status
    $stmt = $conn->prepare("UPDATE production_batch SET status = :status WHERE id = :id");
    
    $success = $stmt->execute([
        ':status' => $status,
        ':id' => $batch_id
    ]);

    if ($success) {
        if ($stmt->rowCount() > 0) {
            echo json_encode([
                'status' => 'success',
                'message' => 'Batch status updated successfully'
            ]);
        } else {
            echo json_encode([
                'status' => 'error',
                'message' => 'No batch found with the given ID'
            ]);
        }
    } else {
        echo json_encode([
            'status' => 'error',
            'message' => 'Failed to update batch status'
        ]);
    }
} catch (PDOException $e) {
    echo json_encode([
        'status' => 'error',
        'message' => 'Database error: ' . $e->getMessage()
    ]);
}
?>