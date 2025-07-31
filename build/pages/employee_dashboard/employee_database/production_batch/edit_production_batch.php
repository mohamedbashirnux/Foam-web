<?php
// Prevent any HTML output before JSON
error_reporting(0);
ini_set('display_errors', 0);

header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

session_start();

// Fix the database connection path
require_once('../../../Admin_dashboard_pro/connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee' || !isset($_SESSION['branch_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized or missing branch info.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $batch_id = isset($_POST['batch_id']) ? intval($_POST['batch_id']) : 0;
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    $product_description = isset($_POST['product_description']) ? trim($_POST['product_description']) : null;
    $purchase_price = isset($_POST['purchase_price']) ? trim($_POST['purchase_price']) : null;

    if (empty($batch_id) || empty($product_id) || empty($quantity)) {
        echo json_encode(['success' => false, 'message' => 'Batch, product, and quantity are required.']);
        exit;
    }

    try {
        // Simple update - only basic fields, no image handling for now
        $stmt = $conn->prepare('UPDATE production_batch SET product_id = ?, quantity = ?, product_description = ?, purchase_price = ? WHERE id = ?');
        
        if (!$stmt) {
            echo json_encode(['success' => false, 'message' => 'Database prepare error: ' . $conn->error]);
            exit;
        }
        
        $stmt->bind_param('iissi', $product_id, $quantity, $product_description, $purchase_price, $batch_id);

        if ($stmt->execute()) {
            echo json_encode(['success' => true, 'message' => 'Production batch updated successfully!']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Database error: Could not update batch. Error: ' . $stmt->error]);
        }

        $stmt->close();
        $conn->close();
    } catch (Exception $e) {
        echo json_encode(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
    }
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?>
