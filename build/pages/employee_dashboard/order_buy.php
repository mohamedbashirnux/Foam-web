<?php
session_start();
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee') {
    header('Location: ../login/login.php');
    exit;
}
require_once('../Admin_dashboard_pro/connection/conn.php');

$user_id = $_SESSION['username']; // or use user id if available in session

// Fetch all orders for this user
$sql = "SELECT * FROM buy_product WHERE user_id = ? ORDER BY created_at DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('s', $user_id);
$stmt->execute();
$result = $stmt->get_result();
$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}
$stmt->close();
$conn->close();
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
</head>
<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    <?php require_once('employee_sidebar.php'); ?>
    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
        <div class="w-full px-6 py-6 mx-auto">
            <h2 class="text-2xl font-bold mb-6">My Orders</h2>
            <div class="overflow-x-auto">
                <table class="min-w-full bg-white border rounded-xl">
                    <thead>
                        <tr class="bg-slate-100">
                            <th class="px-4 py-2">ID</th>
                            <th class="px-4 py-2">Product ID</th>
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
                        <?php foreach ($orders as $order): ?>
                        <tr>
                            <td class="border px-4 py-2"><?php echo $order['id']; ?></td>
                            <td class="border px-4 py-2"><?php echo $order['product_id']; ?></td>
                            <td class="border px-4 py-2"><?php echo $order['quantity']; ?></td>
                            <td class="border px-4 py-2"><?php echo $order['purchase_price']; ?></td>
                            <td class="border px-4 py-2"><?php if ($order['image1']) echo '<img src="../../'.$order['image1'].'" class="w-12 h-12 object-cover rounded" />'; ?></td>
                            <td class="border px-4 py-2"><?php echo $order['payment_method']; ?></td>
                            <td class="border px-4 py-2"><?php echo $order['payment_phone']; ?></td>
                            <td class="border px-4 py-2"><?php echo $order['purchase_date']; ?></td>
                            <td class="border px-4 py-2">
                                <select class="status-dropdown border rounded px-2 py-1" data-id="<?php echo $order['id']; ?>">
                                    <option value="pending" <?php if($order['status']==='pending') echo 'selected'; ?>>Pending</option>
                                    <option value="completed" <?php if($order['status']==='completed') echo 'selected'; ?>>Completed</option>
                                    <option value="cancelled" <?php if($order['status']==='cancelled') echo 'selected'; ?>>Cancelled</option>
                                </select>
                            </td>
                            <td class="border px-4 py-2">
                                <button class="update-status-btn bg-blue-500 text-white px-3 py-1 rounded" data-id="<?php echo $order['id']; ?>">Update</button>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div id="orderMsg" class="mt-4 text-center text-sm"></div>
        </div>
    </main>
    <script>
    $(function() {
        $('.update-status-btn').click(function() {
            var row = $(this).closest('tr');
            var orderId = $(this).data('id');
            var newStatus = row.find('.status-dropdown').val();
            $.post('employee_database/orders/update_order_status.php', { id: orderId, status: newStatus }, function(data) {
                $('#orderMsg').text(data.message).css('color', data.success ? 'green' : 'red');
            }, 'json');
        });
    });
    </script>
</body>
</html>
