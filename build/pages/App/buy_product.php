<?php
header('Access-Control-Allow-Origin: *');
header('Content-Type: application/json');
header("Access-Control-Allow-Methods: POST, OPTIONS");
header("Access-Control-Allow-Headers: Content-Type, Authorization");

// Handle preflight OPTIONS request
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

require_once('conn.php');

// Read and decode JSON input
$data = json_decode(file_get_contents('php://input'), true);

// Extract and validate fields
$user_id = isset($data['user_id']) ? intval($data['user_id']) : 0;
$product_id = isset($data['product_id']) ? intval($data['product_id']) : 0;
$quantity = isset($data['quantity']) ? intval($data['quantity']) : 0;
$purchase_price = isset($data['purchase_price']) ? floatval($data['purchase_price']) : 0;
$image1 = isset($data['image1']) ? $data['image1'] : null;
$payment_method = isset($data['payment_method']) ? strtolower($data['payment_method']) : null;
$payment_phone = isset($data['payment_phone']) ? $data['payment_phone'] : null;

// Validate required fields
if (!$user_id || !$product_id || !$quantity || !$payment_method || !$payment_phone) {
    echo json_encode([
        'success' => false, 
        'message' => 'Missing required fields. Please fill all payment details.'
    ]);
    exit;
}

// Validate payment method enum
$valid_payment_methods = ['evc', 'jeeb', 'zaad'];
if (!in_array($payment_method, $valid_payment_methods)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid payment method. Choose from: EVC, Jeeb, or Zaad.'
    ]);
    exit;
}

// Validate phone number format (basic validation)
if (!preg_match('/^[0-9]{9,12}$/', $payment_phone)) {
    echo json_encode([
        'success' => false, 
        'message' => 'Invalid phone number format.'
    ]);
    exit;
}

try {
    $stmt = $conn->prepare('INSERT INTO buy_product (user_id, product_id, quantity, purchase_price, image1, payment_method, payment_phone, purchase_date) VALUES (?, ?, ?, ?, ?, ?, ?, NOW())');
    $stmt->bind_param('iiidsss', $user_id, $product_id, $quantity, $purchase_price, $image1, $payment_method, $payment_phone);

    if ($stmt->execute()) {
        echo json_encode([
            'success' => true, 
            'message' => 'Purchase recorded successfully! Payment will be processed via ' . strtoupper($payment_method) . '.',
            'purchase_id' => $conn->insert_id
        ]);
    } else {
        echo json_encode([
            'success' => false, 
            'message' => 'Database error occurred: ' . $stmt->error
        ]);
    }

    $stmt->close();
} catch (Exception $e) {
    echo json_encode([
        'success' => false, 
        'message' => 'Server error occurred: ' . $e->getMessage()
    ]);
}

$conn->close();