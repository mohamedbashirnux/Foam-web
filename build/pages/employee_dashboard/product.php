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
    <title>Employee - Product Management</title>
    <!-- Fonts and icons -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Main Styling -->
    <link href="../../assets/css/argon-dashboard-tailwind.css?v=1.0.1" rel="stylesheet" />
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Custom styles to ensure button visibility */
        .delete-btn {
            background-color: #ef4444 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 4px !important;
            border: none !important;
            cursor: pointer !important;
            font-size: 12px !important;
            font-weight: bold !important;
            margin-left: 4px !important;
        }
        .delete-btn:hover {
            background-color: #dc2626 !important;
        }
        .edit-btn {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 4px !important;
            border: none !important;
            cursor: pointer !important;
            font-size: 12px !important;
            font-weight: bold !important;
        }
        .edit-btn:hover {
            background-color: #2563eb !important;
        }
    </style>
</head>
<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    
    <?php require_once('employee_sidebar.php'); ?>

    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
        <div class="w-full px-6 py-6 mx-auto">
            <div class="flex flex-wrap -mx-3">
                <div class="flex-none w-full max-w-full px-3">
                    <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
                        <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent">
                            <h6 class="dark:text-white" id="formTitle">Add Product</h6>
                            <form id="productForm" class="mt-4">
                                <div class="flex flex-wrap -mx-3">
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="product_name">Product Name</label>
                                        <input class="shadow appearance-none border rounded w-full py-2 px-3 leading-tight focus:outline-none focus:shadow-outline" id="product_name" name="product_name" type="text" required />
                                    </div>
                                    <input type="hidden" id="product_id" name="product_id" />
                                </div>
                                <button type="submit" id="formSubmitBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Add Product</button>
                                <button type="button" id="cancelEditBtn" style="display:none;" class="ml-2 bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
                                <span id="formMsg" class="ml-4 text-sm"></span>
                            </form>
                        </div>
                        <div class="flex-auto px-0 pt-0 pb-2 mt-6">
                            <div class="p-0 overflow-x-auto">
                                <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
                                    <thead class="align-bottom">
                                        <tr class="bg-slate-100">
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">ID</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Product Name</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Created At</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Added By</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="productsTable">
                                        <!-- Products will be loaded here via AJAX -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>
    
    <script>
        function loadProducts() {
            $.get('employee_database/products/show_product.php', function(data) {
                if (data.success) {
                    let rows = '';
                    if (data.products && data.products.length > 0) {
                        data.products.forEach(function(product) {
                            rows += `<tr>
                                <td class="p-2 border-b"><p class="px-4 mb-0 text-sm">${product.id}</p></td>
                                <td class="p-2 border-b"><p class="mb-0 text-sm">${product.product_name}</p></td>
                                <td class="p-2 border-b"><p class="mb-0 text-sm">${product.created_at}</p></td>
                                <td class="p-2 border-b"><p class="mb-0 text-sm">${product.added_by}</p></td>
                                <td class="p-2 border-b">
                                    <button class="edit-btn" data-id="${product.id}" data-name="${product.product_name}">Edit</button>
                                    <button class="delete-btn" data-id="${product.id}">Delete</button>
                                </td>
                            </tr>`;
                        });
                    } else {
                        rows = '<tr><td colspan="5" class="p-4 text-center">No products found for your branch.</td></tr>';
                    }
                    $('#productsTable').html(rows);
                } else {
                    $('#productsTable').html('<tr><td colspan="5" class="p-4 text-center text-red-500">Error loading products. ' + (data.message || '') + '</td></tr>');
                }
            }).fail(function() {
                $('#productsTable').html('<tr><td colspan="5" class="p-4 text-center text-red-500">Could not connect to the server.</td></tr>');
            });
        }

        $(function() {
            $('#formMsg').text('');
            loadProducts();

            // Add product form submission
            $('#productForm').submit(function(e) {
                e.preventDefault();
                var id = $('#product_id').val();
                var formData = $(this).serializeArray();
                // Replace product_id with id
                formData = formData.map(function(item) {
                    if (item.name === 'product_id') {
                        item.name = 'id';
                    }
                    return item;
                });
                var url = id ? 'employee_database/products/edit_product.php' : 'employee_database/products/add_product.php';
                $.post(url, $.param(formData), function(data) {
                    $('#formMsg').text(data.message).css('color', data.success ? 'green' : 'red');
                    if (data.success) {
                        $('#productForm')[0].reset();
                        $('#product_id').val('');
                        $('#formTitle').text('Add Product');
                        $('#formSubmitBtn').text('Add Product');
                        $('#cancelEditBtn').hide();
                        loadProducts();
                        setTimeout(function() { $('#formMsg').text(''); }, 2000);
                    }
                }, 'json').fail(function() {
                    $('#formMsg').text('An error occurred. Please try again.').css('color', 'red');
                });
            });

            // Delete product
            $('#productsTable').on('click', '.delete-btn', function() {
                if (!confirm('Are you sure you want to delete this product?')) return;
                var id = $(this).data('id');
                $.post('employee_database/products/delete_product.php', { id: id }, function(data) {
                    alert(data.message);
                    loadProducts();
                }, 'json').fail(function() {
                    alert('Error: Could not delete product. Please try again.');
                });
            });

            // Edit product (fill form for editing)
            $('#productsTable').on('click', '.edit-btn', function() {
                var id = $(this).data('id');
                var name = $(this).data('name');
                $('#product_id').val(id);
                $('#product_name').val(name);
                $('#formTitle').text('Edit Product');
                $('#formSubmitBtn').text('Update Product');
                $('#cancelEditBtn').show();
                
            });

            // Cancel edit
            $('#cancelEditBtn').on('click', function() {
                $('#productForm')[0].reset();
                $('#product_id').val('');
                $('#formTitle').text('Add Product');
                $('#formSubmitBtn').text('Add Product');
                $(this).hide();
            });
        });
    </script>
</body>
</html>