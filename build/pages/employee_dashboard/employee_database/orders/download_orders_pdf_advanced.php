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

// Create advanced PDF class
class AdvancedOrdersPDF extends FPDF {
    private $totalRevenue = 0;
    private $totalOrders = 0;
    
    function Header() {
        // Company header
        $this->SetFont('Arial', 'B', 24);
        $this->SetTextColor(0, 100, 200);
        $this->Cell(0, 15, 'FOAM FACTORY', 0, 1, 'C');
        
        $this->SetFont('Arial', 'B', 16);
        $this->SetTextColor(0, 0, 0);
        $this->Cell(0, 10, 'Orders Management Report', 0, 1, 'C');
        
        $this->SetFont('Arial', 'I', 10);
        $this->Cell(0, 8, 'Generated on: ' . date('F j, Y \a\t g:i A'), 0, 1, 'C');
        
        $this->Ln(5);
    }
    
    function Footer() {
        $this->SetY(-20);
        $this->SetFont('Arial', 'I', 8);
        $this->SetTextColor(128);
        $this->Cell(0, 10, 'Page ' . $this->PageNo() . '/{nb}', 0, 0, 'C');
        $this->Ln(5);
        $this->Cell(0, 10, 'This report contains sensitive business information. Please handle with care.', 0, 0, 'C');
    }
    
    function ChapterTitle($title) {
        $this->SetFont('Arial', 'B', 14);
        $this->SetFillColor(200, 220, 255);
        $this->Cell(0, 8, $title, 0, 1, 'L', true);
        $this->Ln(2);
    }
    
    function SummaryBox($title, $value, $color = [200, 220, 255]) {
        $this->SetFillColor($color[0], $color[1], $color[2]);
        $this->SetFont('Arial', 'B', 10);
        $this->Cell(40, 8, $title, 1, 0, 'C', true);
        $this->SetFont('Arial', '', 10);
        $this->Cell(30, 8, $value, 1, 1, 'C');
    }
    
    function setTotals($revenue, $orders) {
        $this->totalRevenue = $revenue;
        $this->totalOrders = $orders;
    }
}

// Create PDF object
$pdf = new AdvancedOrdersPDF();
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

// Calculate totals
$totalRevenue = array_sum(array_column($orders, 'purchase_price'));
$totalOrders = count($orders);
$pendingOrders = count(array_filter($orders, function($o) { return $o['status'] == 'pending'; }));
$completedOrders = count(array_filter($orders, function($o) { return $o['status'] == 'completed'; }));
$cancelledOrders = count(array_filter($orders, function($o) { return $o['status'] == 'cancelled'; }));

$pdf->setTotals($totalRevenue, $totalOrders);

// Executive Summary
$pdf->ChapterTitle('Executive Summary');
$pdf->SetFont('Arial', '', 10);

// Summary boxes
$pdf->SummaryBox('Total Orders', $totalOrders, [200, 255, 200]);
$pdf->SummaryBox('Total Revenue', '$' . number_format($totalRevenue, 2), [255, 255, 200]);
$pdf->SummaryBox('Pending', $pendingOrders, [255, 200, 200]);
$pdf->SummaryBox('Completed', $completedOrders, [200, 255, 200]);
$pdf->SummaryBox('Cancelled', $cancelledOrders, [255, 200, 200]);

$pdf->Ln(10);

// Date Range Info
if (!empty($start_date) && !empty($end_date)) {
    $pdf->SetFont('Arial', 'B', 10);
    $pdf->Cell(0, 6, "📅 Date Range: $start_date to $end_date", 0, 1);
    $pdf->Ln(5);
}

// Status breakdown
$pdf->ChapterTitle('Status Breakdown');
$pdf->SetFont('Arial', '', 10);

if ($totalOrders > 0) {
    $pendingPercent = round(($pendingOrders / $totalOrders) * 100, 1);
    $completedPercent = round(($completedOrders / $totalOrders) * 100, 1);
    $cancelledPercent = round(($cancelledOrders / $totalOrders) * 100, 1);
    
    $pdf->Cell(0, 6, "Pending Orders: $pendingOrders ($pendingPercent%)", 0, 1);
    $pdf->Cell(0, 6, "Completed Orders: $completedOrders ($completedPercent%)", 0, 1);
    $pdf->Cell(0, 6, "Cancelled Orders: $cancelledOrders ($cancelledPercent%)", 0, 1);
}

$pdf->Ln(10);

// Detailed Orders Table
$pdf->ChapterTitle('Detailed Orders Report');

// Table header
$pdf->SetFont('Arial', 'B', 8);
$pdf->SetFillColor(240, 240, 240);
$pdf->Cell(12, 6, 'ID', 1, 0, 'C', true);
$pdf->Cell(40, 6, 'Product', 1, 0, 'C', true);
$pdf->Cell(15, 6, 'Qty', 1, 0, 'C', true);
$pdf->Cell(20, 6, 'Price', 1, 0, 'C', true);
$pdf->Cell(25, 6, 'Payment', 1, 0, 'C', true);
$pdf->Cell(25, 6, 'Phone', 1, 0, 'C', true);
$pdf->Cell(25, 6, 'Date', 1, 0, 'C', true);
$pdf->Cell(20, 6, 'Status', 1, 1, 'C', true);

// Table data
$pdf->SetFont('Arial', '', 7);
$row = 0;

foreach($orders as $order) {
    // Alternate row colors
    $fill = ($row % 2 == 0) ? [245, 245, 245] : [255, 255, 255];
    $pdf->SetFillColor($fill[0], $fill[1], $fill[2]);
    
    $pdf->Cell(12, 5, $order['id'], 1, 0, 'C', true);
    $pdf->Cell(40, 5, substr($order['product_name'] ?? 'N/A', 0, 20), 1, 0, 'L', true);
    $pdf->Cell(15, 5, $order['quantity'], 1, 0, 'C', true);
    $pdf->Cell(20, 5, '$' . number_format($order['purchase_price'], 2), 1, 0, 'R', true);
    $pdf->Cell(25, 5, substr($order['payment_method'], 0, 12), 1, 0, 'L', true);
    $pdf->Cell(25, 5, substr($order['payment_phone'], 0, 12), 1, 0, 'L', true);
    $pdf->Cell(25, 5, date('m/d/Y', strtotime($order['purchase_date'])), 1, 0, 'C', true);
    
    // Status with color coding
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
    
    $pdf->Cell(20, 5, ucfirst($order['status']), 1, 1, 'C', true);
    $row++;
}

$pdf->Ln(10);

// Recent Activity
$pdf->ChapterTitle('Recent Activity');
$pdf->SetFont('Arial', '', 9);

$recentOrders = array_slice($orders, 0, 5); // Last 5 orders
foreach($recentOrders as $order) {
    $pdf->Cell(0, 5, "Order #{$order['id']}: {$order['product_name']} - " . ucfirst($order['status']) . " on " . date('M j, Y', strtotime($order['purchase_date'])), 0, 1);
}

$pdf->Ln(10);

// Performance Metrics
$pdf->ChapterTitle('Performance Metrics');
$pdf->SetFont('Arial', '', 10);

if ($totalOrders > 0) {
    $avgOrderValue = $totalRevenue / $totalOrders;
    $completionRate = ($completedOrders / $totalOrders) * 100;
    
    $pdf->Cell(0, 6, "Average Order Value: $" . number_format($avgOrderValue, 2), 0, 1);
    $pdf->Cell(0, 6, "Completion Rate: " . round($completionRate, 1) . "%", 0, 1);
    $pdf->Cell(0, 6, "Cancellation Rate: " . round($cancelledOrders / $totalOrders * 100, 1) . "%", 0, 1);
}

// Output PDF
$pdf->Output('Advanced_Orders_Report_' . date('Y-m-d_H-i-s') . '.pdf', 'D');
?> 