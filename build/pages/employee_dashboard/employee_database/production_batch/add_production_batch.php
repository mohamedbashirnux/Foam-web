<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: GET, POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

session_start();
require_once('../../../Admin_dashboard_pro/connection/conn.php');

if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee' || !isset($_SESSION['branch_id'])) {
    echo json_encode(['success' => false, 'message' => 'Unauthorized or missing branch info.']);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $product_id = isset($_POST['product_id']) ? intval($_POST['product_id']) : 0;
    $quantity = isset($_POST['quantity']) ? intval($_POST['quantity']) : 0;
    $product_description = isset($_POST['product_description']) ? trim($_POST['product_description']) : null;
    $purchase_price = isset($_POST['purchase_price']) ? trim($_POST['purchase_price']) : null;

    if (empty($product_id) || empty($quantity)) {
        echo json_encode(['success' => false, 'message' => 'Product and quantity are required.']);
        exit;
    }

    $upload_dir = '../../../../uploads/production_batches/';
    if (!is_dir($upload_dir)) {
        mkdir($upload_dir, 0777, true);
    }

    $image_paths = [];
    $allowed_types = ['jpg', 'jpeg', 'png', 'gif'];

    for ($i = 1; $i <= 3; $i++) {
        if (isset($_FILES["image$i"]) && $_FILES["image$i"]['error'] == UPLOAD_ERR_OK) {
            $file_info = pathinfo($_FILES["image$i"]["name"]);
            $file_ext = strtolower($file_info['extension']);
            if (in_array($file_ext, $allowed_types)) {
                $file_name = uniqid("batch_image_") . '.' . $file_ext;
                $target_file = $upload_dir . $file_name;
                if (move_uploaded_file($_FILES["image$i"]["tmp_name"], $target_file)) {
                    // Store relative path for DB
                    $image_paths[] = "uploads/production_batches/" . $file_name;
                }
            }
        }
    }

    // Fill remaining image paths with NULL if less than 3 are uploaded
    while(count($image_paths) < 3) {
        $image_paths[] = null;
    }

    $added_by = $_SESSION['username'];
    $branch_id = $_SESSION['branch_id'];
    $created_at = date('Y-m-d H:i:s');
    
    $stmt = $conn->prepare('INSERT INTO production_batch (product_id, quantity, image1, image2, image3, created_at, added_by, branch_id, product_description, purchase_price) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)');
    $stmt->bind_param('iisssssssd', $product_id, $quantity, $image_paths[0], $image_paths[1], $image_paths[2], $created_at, $added_by, $branch_id, $product_description, $purchase_price);
    
    if ($stmt->execute()) {
        echo json_encode(['success' => true, 'message' => 'Production batch added successfully!']);
    } else {
        echo json_encode(['success' => false, 'message' => 'Database error: Could not add batch.']);
    }
    
    $stmt->close();
    $conn->close();
} else {
    echo json_encode(['success' => false, 'message' => 'Invalid request method.']);
}
?> 