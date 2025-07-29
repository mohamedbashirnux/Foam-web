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
    <title>Completed Orders</title>
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <link href="../../assets/css/argon-dashboard-tailwind.css?v=1.0.1" rel="stylesheet" />
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    <?php require_once('employee_sidebar.php'); ?>
    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
        <div class="w-full px-6 py-6 mx-auto">
            <h2 class="text-2xl font-bold mb-6">Completed Orders</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border rounded-xl" id="completedOrdersTable">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">User ID</th>
                            <th class="px-4 py-2">Product ID</th>
                            <th class="px-4 py-2">Quantity</th>
                            <th class="px-4 py-2">Price</th>
                            <th class="px-4 py-2">Image</th>
                            <th class="px-4 py-2">Payment Method</th>
                            <th class="px-4 py-2">Payment Phone</th>
                            <th class="px-4 py-2">Purchase Date</th>
                            <th class="px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Completed orders will be loaded here by AJAX -->
                    </tbody>
                </table>
            </div>
            <div id="orderMsg" class="mt-4 text-center text-sm"></div>
        </div>
    </main>
    <script>
    function loadCompletedOrders() {
        $.get('employee_database/orders/show_orders.php', function(data) {
            if (data.success) {
                let rows = '';
                data.orders.forEach(function(order) {
                    if (order.status === 'completed') {
                        rows += `<tr>
                            <td class="border px-4 py-2">${order.id}</td>
                            <td class="border px-4 py-2">${order.user_id}</td>
                            <td class="border px-4 py-2">${order.product_id}</td>
                            <td class="border px-4 py-2">${order.quantity}</td>
                            <td class="border px-4 py-2">${order.purchase_price}</td>
                            <td class="border px-4 py-2">${order.image1 ? `<img src=\"../../${order.image1}\" class=\"w-12 h-12 object-cover rounded\" />` : ''}</td>
                            <td class="border px-4 py-2">${order.payment_method}</td>
                            <td class="border px-4 py-2">${order.payment_phone}</td>
                            <td class="border px-4 py-2">${order.purchase_date}</td>
                            <td class="border px-4 py-2">${order.status}</td>
                        </tr>`;
                    }
                });
                $('#completedOrdersTable tbody').html(rows);
            } else {
                $('#completedOrdersTable tbody').html('<tr><td colspan="10" class="p-4 text-center text-red-500">Error loading orders.</td></tr>');
            }
        }, 'json');
    }

    $(function() {
        loadCompletedOrders();
    });
    </script>
</body>
</html> 