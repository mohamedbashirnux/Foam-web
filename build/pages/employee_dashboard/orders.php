<?php
session_start();
// Redirect to login if not a logged-in employee
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee') {
    header('Location: ../login/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Orders</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="../../assets/css/argon-dashboard-tailwind.css?v=1.0.1" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
</head>
<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    <?php require_once('employee_sidebar.php'); ?>
    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
        <div class="w-full px-6 py-6 mx-auto">
            <div class="flex justify-between items-center mb-6">
                <h2 class="text-2xl font-bold">My Orders</h2>
                <div class="flex gap-2">
                    <button id="downloadPdfBtn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-file-pdf mr-2"></i>Basic PDF
                    </button>
                    <button id="downloadAdvancedPdfBtn" class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors duration-200 flex items-center">
                        <i class="fas fa-chart-line mr-2"></i>Advanced PDF
                    </button>
                </div>
            </div>

            <!-- Date Filter Section -->
            <div class="bg-white p-4 rounded-lg shadow-sm mb-6">
                <h3 class="text-lg font-semibold mb-4">📅 Date Filter for PDF Reports</h3>
                
                <!-- Quick Date Buttons -->
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-2">Quick Date Selection:</label>
                    <div class="flex flex-wrap gap-2">
                        <button class="date-filter-btn bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded-md text-sm" data-days="1">Last Day</button>
                        <button class="date-filter-btn bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded-md text-sm" data-days="3">Last 3 Days</button>
                        <button class="date-filter-btn bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded-md text-sm" data-days="7">Last Week</button>
                        <button class="date-filter-btn bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded-md text-sm" data-days="30">Last Month</button>
                        <button class="date-filter-btn bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-2 rounded-md text-sm" data-days="0">All Time</button>
                    </div>
                </div>

                <!-- Custom Date Range -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">From Date:</label>
                        <input type="date" id="startDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">To Date:</label>
                        <input type="date" id="endDate" class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>

                <!-- Selected Date Range Display -->
                <div id="dateRangeDisplay" class="mt-3 p-3 bg-gray-50 rounded-md hidden">
                    <span class="text-sm font-medium text-gray-700">📊 Selected Range: </span>
                    <span id="dateRangeText" class="text-sm text-gray-600"></span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border rounded-xl" id="ordersTable">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Product ID</th>
                            <th class="px-4 py-2">Product Name</th>
                            <th class="px-4 py-2">Quantity</th>
                            <th class="px-4 py-2">Price</th>
                            <th class="px-4 py-2">Image</th>
                            <th class="px-4 py-2">Payment Method</th>
                            <th class="px-4 py-2">Payment Phone</th>
                            <th class="px-4 py-2">Purchase Date</th>
                            <th class="px-4 py-2">Status</th>
                            <th class="px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Orders will be loaded here by AJAX -->
                    </tbody>
                </table>
            </div>
            <div id="orderMsg" class="mt-4 text-center text-sm"></div>
        </div>
    </main>
    <script>
    let selectedStartDate = '';
    let selectedEndDate = '';

    function loadOrders() {
        $.get('./employee_database/orders/show_orders.php', function(data) {
            console.log('API response:', data);
            if (data.success) {
                let rows = '';
                data.orders.forEach(function(order) {
                    rows += `<tr>
                        <td class="border px-4 py-2">${order.id}</td>
                        <td class="border px-4 py-2">${order.product_id}</td>
                        <td class="border px-4 py-2">${order.product}</td>
                        <td class="border px-4 py-2">${order.quantity}</td>
                        <td class="border px-4 py-2">${order.purchase_price}</td>
                        <td class="border px-4 py-2">${order.image1 ? `<img src=\"../../${order.image1}\" class=\"w-12 h-12 object-cover rounded\" />` : ''}</td>
                        <td class="border px-4 py-2">${order.payment_method}</td>
                        <td class="border px-4 py-2">${order.payment_phone}</td>
                        <td class="border px-4 py-2">${order.purchase_date}</td>
                        <td class="border px-4 py-2">
                            <select class="status-dropdown border rounded px-2 py-1" data-id="${order.id}">
                                <option value="pending" ${order.status==='pending' ? 'selected' : ''}>Pending</option>
                                <option value="completed" ${order.status==='completed' ? 'selected' : ''}>Completed</option>
                                <option value="cancelled" ${order.status==='cancelled' ? 'selected' : ''}>Cancelled</option>
                            </select>
                        </td>
                        <td class="border px-4 py-2">
                            <button class="update-status-btn bg-blue-500 text-white px-3 py-1 rounded" data-id="${order.id}">Update</button>
                        </td>
                    </tr>`;
                });
                $('#ordersTable tbody').html(rows);
            } else {
                $('#ordersTable tbody').html('<tr><td colspan="10" class="p-4 text-center text-red-500">Error loading orders.</td></tr>');
            }
        }, 'json');
    }

    function updateDateRangeDisplay() {
        if (selectedStartDate && selectedEndDate) {
            $('#dateRangeDisplay').removeClass('hidden');
            $('#dateRangeText').text(`${selectedStartDate} to ${selectedEndDate}`);
        } else {
            $('#dateRangeDisplay').addClass('hidden');
        }
    }

    function setDateRange(days) {
        const today = new Date();
        const endDate = new Date(today);
        const startDate = new Date(today);
        
        if (days > 0) {
            startDate.setDate(today.getDate() - days);
        } else {
            // All time - set to a very old date
            startDate.setFullYear(2020);
        }
        
        selectedStartDate = startDate.toISOString().split('T')[0];
        selectedEndDate = endDate.toISOString().split('T')[0];
        
        $('#startDate').val(selectedStartDate);
        $('#endDate').val(selectedEndDate);
        updateDateRangeDisplay();
    }

    $(function() {
        loadOrders();
        
        // Set default date range (last 30 days)
        setDateRange(30);
        
        // Quick date filter buttons
        $('.date-filter-btn').click(function() {
            $('.date-filter-btn').removeClass('bg-blue-200').addClass('bg-blue-100');
            $(this).removeClass('bg-blue-100').addClass('bg-blue-200');
            
            const days = parseInt($(this).data('days'));
            setDateRange(days);
        });
        
        // Custom date range inputs
        $('#startDate, #endDate').change(function() {
            selectedStartDate = $('#startDate').val();
            selectedEndDate = $('#endDate').val();
            updateDateRangeDisplay();
        });
        
        // Basic PDF download functionality
        $('#downloadPdfBtn').click(function() {
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Generating...');
            
            const url = `./employee_database/orders/download_orders_pdf.php?start_date=${selectedStartDate}&end_date=${selectedEndDate}`;
            window.open(url, '_blank');
            
            setTimeout(() => {
                $(this).prop('disabled', false).html('<i class="fas fa-file-pdf mr-2"></i>Basic PDF');
            }, 2000);
        });
        
        // Advanced PDF download functionality
        $('#downloadAdvancedPdfBtn').click(function() {
            $(this).prop('disabled', true).html('<i class="fas fa-spinner fa-spin mr-2"></i>Generating...');
            
            const url = `./employee_database/orders/download_orders_pdf_advanced.php?start_date=${selectedStartDate}&end_date=${selectedEndDate}`;
            window.open(url, '_blank');
            
            setTimeout(() => {
                $(this).prop('disabled', false).html('<i class="fas fa-chart-line mr-2"></i>Advanced PDF');
            }, 2000);
        });
        
        $('#ordersTable').on('click', '.update-status-btn', function() {
            var row = $(this).closest('tr');
            var orderId = $(this).data('id');
            var newStatus = row.find('.status-dropdown').val();
            $.post('employee_database/orders/update_order_status.php', { id: orderId, status: newStatus }, function(data) {
                $('#orderMsg').text(data.message).css('color', data.success ? 'green' : 'red');
                if (data.success) loadOrders();
            }, 'json');
        });
    });
    </script>
</body>
</html>