<?php
header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

require_once __DIR__ . '/../connection/conn.php';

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
    // Start transaction
    $conn->beginTransaction();

    // First, get the batch details
    $stmt = $conn->prepare("SELECT id, name_product, quantity FROM production_batch WHERE id = :id");
    $stmt->execute([':id' => $batch_id]);
    $batch = $stmt->fetch(PDO::FETCH_ASSOC);

    if (!$batch) {
        throw new Exception('Batch not found');
    }

    // Update batch status
    $stmt = $conn->prepare("UPDATE production_batch SET status = :status WHERE id = :id");
    $success = $stmt->execute([
        ':status' => $status,
        ':id' => $batch_id
    ]);

    if (!$success) {
        throw new Exception('Failed to update batch status');
    }

    // If status is 'approved', insert into product_output with current time
    if (strtolower($status) === 'approved') {
        $current_time = date('Y-m-d H:i:s'); // Get current time
        
        $stmt = $conn->prepare("
            INSERT INTO product_output (id, name_product, quantity, produced_time, status)
            VALUES (:id, :name_product, :quantity, :produced_time, :status)
        ");

        $success = $stmt->execute([
            ':id' => $batch['id'],
            ':name_product' => $batch['name_product'],
            ':quantity' => $batch['quantity'],
            ':produced_time' => $current_time,
            ':status' => 'approved'
        ]);

        if (!$success) {
            throw new Exception('Failed to add to product output');
        }
    }

    // Commit transaction
    $conn->commit();

    echo json_encode([
        'status' => 'success',
        'message' => 'Batch status updated successfully'
    ]);

} catch (Exception $e) {
    // Rollback transaction on error
    $conn->rollBack();
    
    echo json_encode([
        'status' => 'error',
        'message' => $e->getMessage()
    ]);
}
?>