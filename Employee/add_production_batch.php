<?php
// Turn off error display to prevent HTML in JSON response
error_reporting(E_ALL);
ini_set('display_errors', 0);

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: POST');
header('Access-Control-Allow-Headers: Content-Type');

// Log errors to file instead of displaying them
ini_set('log_errors', 1);
ini_set('error_log', 'php_errors.log');

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new Exception("Only POST allowed");
    }

    // Debug: Log what we received
    error_log("POST data: " . print_r($_POST, true));
    error_log("FILES data: " . print_r($_FILES, true));

    // Check if connection file exists
    if (!file_exists(__DIR__ . '/../connection/conn.php')) {
        throw new Exception("Database connection file not found");
    }

    require_once __DIR__ . '/../connection/conn.php';

    // Validate required inputs
    if (!isset($_POST['product_id']) || !isset($_POST['quantity']) || !isset($_POST['added_by'])) {
        throw new Exception("Missing required fields: product_id, quantity, or added_by");
    }

    $product_id = intval($_POST['product_id']);
    $quantity = intval($_POST['quantity']);
    $added_by = trim($_POST['added_by']);

    // Validate inputs
    if ($product_id <= 0) {
        throw new Exception("Invalid product_id");
    }
    if ($quantity <= 0) {
        throw new Exception("Invalid quantity");
    }
    if (empty($added_by)) {
        throw new Exception("added_by cannot be empty");
    }

    // Get branch_id for this employee
    $branchStmt = $conn->prepare("SELECT branch_id FROM employees WHERE username = :username");
    $branchStmt->execute([':username' => $added_by]);
    $branchRow = $branchStmt->fetch(PDO::FETCH_ASSOC);

    if (!$branchRow) {
        throw new Exception("Employee not found");
    }
    $branch_id = $branchRow['branch_id'];

    // Handle image uploads
    function saveImage($file, $index) {
        error_log("Checking file: $file");
        if (!isset($_FILES[$file])) {
            error_log("File $file not found in _FILES");
            return null;
        }
        if ($_FILES[$file]['error'] !== UPLOAD_ERR_OK) {
            error_log("Upload error for $file: " . $_FILES[$file]['error']);
            return null;
        }
        if (!is_uploaded_file($_FILES[$file]['tmp_name'])) {
            error_log("File $file was not uploaded properly");
            return null;
        }
        $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif'];
        $fileType = mime_content_type($_FILES[$file]['tmp_name']);
        if (!in_array($fileType, $allowedTypes)) {
            error_log("Invalid file type for $file: $fileType");
            return null;
        }
        $uploadDir = __DIR__ . "/../uploads/";
        if (!is_dir($uploadDir)) {
            if (!mkdir($uploadDir, 0755, true)) {
                error_log("Failed to create upload directory: $uploadDir");
                return null;
            }
        }
        if (!is_writable($uploadDir)) {
            error_log("Upload directory is not writable: $uploadDir");
            return null;
        }
        $ext = pathinfo($_FILES[$file]['name'], PATHINFO_EXTENSION);
        $fileName = "batch_" . time() . "_$index." . $ext;
        $uploadPath = $uploadDir . $fileName;
        if (move_uploaded_file($_FILES[$file]['tmp_name'], $uploadPath)) {
            error_log("Successfully uploaded: $fileName");
            return $fileName;
        } else {
            error_log("Failed to move uploaded file: $uploadPath");
            return null;
        }
    }

    $image1 = saveImage('image1', 1);
    $image2 = saveImage('image2', 2);
    $image3 = saveImage('image3', 3);

    error_log("Images saved - image1: $image1, image2: $image2, image3: $image3");

    // Prepare and execute the insert statement (now includes branch_id)
    $stmt = $conn->prepare("INSERT INTO production_batch (product_id, quantity, image1, image2, image3, added_by, branch_id) VALUES (?, ?, ?, ?, ?, ?, ?)");

    if (!$stmt) {
        throw new Exception("Database prepare failed: " . $conn->error);
    }

    $result = $stmt->execute([$product_id, $quantity, $image1, $image2, $image3, $added_by, $branch_id]);

    if (!$result) {
        throw new Exception("Database insert failed: " . $stmt->error);
    }

    $batch_id = $conn->lastInsertId();

    echo json_encode([
        "status" => "success",
        "message" => "Production batch recorded successfully",
        "batch_id" => $batch_id,
        "data" => [
            "product_id" => $product_id,
            "quantity" => $quantity,
            "added_by" => $added_by,
            "branch_id" => $branch_id,
            "images" => [
                "image1" => $image1,
                "image2" => $image2,
                "image3" => $image3
            ]
        ]
    ]);

} catch (Exception $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => $e->getMessage(),
        "debug" => [
            "file" => $e->getFile(),
            "line" => $e->getLine()
        ]
    ]);
} catch (Error $e) {
    http_response_code(500);
    echo json_encode([
        "status" => "error",
        "message" => "Internal server error",
        "debug" => [
            "file" => $e->getFile(),
            "line" => $e->getLine()
        ]
    ]);
}
?>