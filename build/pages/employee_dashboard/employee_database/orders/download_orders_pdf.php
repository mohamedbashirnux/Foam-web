<?php
session_start();
// Redirect to login if not a logged-in employee
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee') {
    header('Location: ../../../login/login.php');
    exit;
}

// Include FPDF library
require_once('../../fpdf184/fpdf.php');

// Include database connection
require_once('../../../Admin_dashboard_pro/connection/conn.php');

// Get date filter parameters
$start_date = isset($_GET['start_date']) ? $_GET['start_date'] : '';
$end_date = isset($_GET['end_date']) ? $_GET['end_date'] : '';

// Create PDF class extending FPDF
class OrdersPDF extends FPDF {
    function Header() {
        // Logo
        $this->SetFont('Arial', 'B', 20);
        $this->Cell(0, 10, 'FOAM FACTORY', 0, 1, 'C');
        $this->SetFont('Arial', 'B', 16);
        $this->Cell(0, 10, 'Orders Report', 0, 1, 'C');
        $this->Ln(10);
    }
    
    function Footer() {
        $this->SetY(-15);
        $this->SetFont('Arial', 'I', 8);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
    }
}

// Create PDF object
$pdf = new OrdersPDF();
$pdf->AliasNbPages();
$pdf->AddPage();

// Build query with date filtering
$query = "
    SELECT bp.*, op.product_name
    FROM buy_product bp 
    LEFT JOIN our_products op ON bp.product_id = op.id 
";

$where_conditions = [];
$params = [];

if (!empty($start_date) && !empty($end_date)) {
    $where_conditions[] = "bp.purchase_date BETWEEN ? AND ?";
    $params[] = $start_date . ' 00:00:00';
    $params[] = $end_date . ' 23:59:59';
}

if (!empty($where_conditions)) {
    $query .= " WHERE " . implode(' AND ', $where_conditions);
}

$query .= " ORDER BY bp.purchase_date DESC";

// Prepare and execute query
$stmt = $conn->prepare($query);
if (!empty($params)) {
    $stmt->bind_param(str_repeat('s', count($params)), ...$params);
}
$stmt->execute();
$result = $stmt->get_result();

if (!$result) {
    die("Query failed: " . $conn->error);
}

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

// Set font for table
$pdf->SetFont('Arial', 'B', 10);

// Table header
$pdf->SetFillColor(200, 220, 255);
$pdf->Cell(15, 7, 'ID', 1, 0, 'C', true);
$pdf->Cell(35, 7, 'Product', 1, 0, 'C', true);
$pdf->Cell(20, 7, 'Qty', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Price', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'Payment', 1, 0, 'C', true);
$pdf->Cell(35, 7, 'Phone', 1, 0, 'C', true);
$pdf->Cell(30, 7, 'Date', 1, 0, 'C', true);
$pdf->Cell(25, 7, 'Status', 1, 1, 'C', true);

// Table data
$pdf->SetFont('Arial', '', 9);
$pdf->SetFillColor(245, 245, 245);

foreach($orders as $order) {
    $pdf->Cell(15, 6, $order['id'], 1, 0, 'C');
    $pdf->Cell(35, 6, substr($order['product_name'] ?? 'N/A', 0, 15), 1, 0, 'L');
    $pdf->Cell(20, 6, $order['quantity'], 1, 0, 'C');
    $pdf->Cell(25, 6, '$' . number_format($order['purchase_price'], 2), 1, 0, 'R');
    $pdf->Cell(30, 6, substr($order['payment_method'], 0, 12), 1, 0, 'L');
    $pdf->Cell(35, 6, substr($order['payment_phone'], 0, 12), 1, 0, 'L');
    $pdf->Cell(30, 6, date('m/d/Y', strtotime($order['purchase_date'])), 1, 0, 'C');
    
    // Color code status
    switch($order['status']) {
        case 'completed':
            $pdf->SetFillColor(200, 255, 200);
            break;
        case 'cancelled':
            $pdf->SetFillColor(255, 200, 200);
            break;
        default:
            $pdf->SetFillColor(255, 255, 200);
    }
    
    $pdf->Cell(25, 6, ucfirst($order['status']), 1, 1, 'C', true);
    
    // Reset fill color
    $pdf->SetFillColor(245, 245, 245);
}

// Add summary
$pdf->Ln(10);
$pdf->SetFont('Arial', 'B', 12);
$pdf->Cell(0, 10, 'Summary:', 0, 1);

$pdf->SetFont('Arial', '', 10);

// Calculate totals
$totalOrders = count($orders);
$totalRevenue = array_sum(array_column($orders, 'purchase_price'));
$pendingOrders = count(array_filter($orders, function($o) { return $o['status'] == 'pending'; }));
$completedOrders = count(array_filter($orders, function($o) { return $o['status'] == 'completed'; }));
$cancelledOrders = count(array_filter($orders, function($o) { return $o['status'] == 'cancelled'; }));

$pdf->Cell(0, 6, "Total Orders: $totalOrders", 0, 1);
$pdf->Cell(0, 6, "Total Revenue: $" . number_format($totalRevenue, 2), 0, 1);
$pdf->Cell(0, 6, "Pending Orders: $pendingOrders", 0, 1);
$pdf->Cell(0, 6, "Completed Orders: $completedOrders", 0, 1);
$pdf->Cell(0, 6, "Cancelled Orders: $cancelledOrders", 0, 1);

// Add date range info
if (!empty($start_date) && !empty($end_date)) {
    $pdf->Ln(5);
    $pdf->SetFont('Arial', 'I', 8);
    $pdf->Cell(0, 6, "Date Range: $start_date to $end_date", 0, 1);
}

// Add timestamp
$pdf->Ln(10);
$pdf->SetFont('Arial', 'I', 8);
$pdf->Cell(0, 6, 'Generated on: ' . date('Y-m-d H:i:s'), 0, 1);

// Output PDF
$pdf->Output('Orders_Report_' . date('Y-m-d') . '.pdf', 'D');
?> 