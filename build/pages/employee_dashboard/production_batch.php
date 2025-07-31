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
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Dashboard</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="../../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Main Styling -->
    <link href="../../assets/css/argon-dashboard-tailwind.css?v=1.0.1" rel="stylesheet" />
    <!-- Font Awesome 6+ -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
</head>
    <style>
        /* Custom styles to ensure button visibility */
        .delete-batch-btn {
            background-color: #dc2626 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 4px !important;
            border: none !important;
            cursor: pointer !important;
            font-size: 12px !important;
            font-weight: bold !important;
            margin-left: 4px !important;
        }
        .delete-batch-btn:hover {
            background-color: #b91c1c !important;
        }
        .edit-batch-btn {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 4px !important;
            border: none !important;
            cursor: pointer !important;
            font-size: 12px !important;
            font-weight: bold !important;
        }
        .edit-batch-btn:hover {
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
                            <h6 class="dark:text-white" id="formTitle">Add Production Batch</h6>
                            <form id="batchForm" class="mt-4" enctype="multipart/form-data">
                                <div class="flex flex-wrap -mx-3">
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/3 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="product_id">Product</label>
                                        <select id="product_id" name="product_id" class="shadow border rounded w-full py-2 px-3 leading-tight" required></select>
                                    </div>
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/3 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="quantity">Quantity</label>
                                        <input class="shadow appearance-none border rounded w-full py-2 px-3" id="quantity" name="quantity" type="number" required />
                                    </div>
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/2 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="product_description">Product Description</label>
                                        <textarea name="product_description" id="product_description" rows="2" class="shadow border rounded w-full py-2 px-3 leading-tight"></textarea>
                                    </div>
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/2 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="purchase_price">Purchase Price</label>
                                        <input type="number" step="0.01" name="purchase_price" id="purchase_price" class="shadow border rounded w-full py-2 px-3 leading-tight" />
                                    </div>
                                </div>
                                <div class="flex flex-wrap -mx-3">
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/3 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="image1">Image 1</label>
                                        <input type="file" name="image1" id="image1" class="w-full">
                                    </div>
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/3 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="image2">Image 2</label>
                                        <input type="file" name="image2" id="image2" class="w-full">
                                    </div>
                                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 md:w-1/3 sm:flex-none">
                                        <label class="block text-sm font-bold mb-2" for="image3">Image 3</label>
                                        <input type="file" name="image3" id="image3" class="w-full">
                                    </div>
                                </div>
                                <input type="hidden" id="batch_id" name="batch_id" />
                                <button type="submit" id="formSubmitBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Batch</button>
                                <button type="button" id="cancelEditBtn" style="display:none;" class="ml-2 bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
                                <span id="formMsg" class="ml-4 text-sm"></span>
                            </form>
                        </div>
                        <div class="flex-auto px-0 pt-0 pb-2 mt-6">
                            <div class="p-0 overflow-x-auto">
                                <table class="items-center w-full mb-0 align-top border-collapse text-slate-500">
                                    <thead class="align-bottom">
                                        <tr class="bg-slate-100">
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Product</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Quantity</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Images</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Added By</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Date</th>
                                            <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody id="batchesTable"></tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <script>
        function loadProductsDropdown() {
            console.log('Loading products dropdown...');
            
            // First, let's add a test option to see if the dropdown works
            $('#product_id').html('<option value="">Loading products...</option>');
            
            $.get('employee_database/products/show_product.php', function(data) {
                console.log('Products response:', data);
                if (data.success && data.products && data.products.length > 0) {
                    let options = '<option value="">Select a Product</option>';
                    data.products.forEach(function(p) {
                        options += `<option value="${p.id}">${p.product_name}</option>`;
                    });
                    $('#product_id').html(options);
                    console.log('Products loaded successfully:', data.products.length);
                    console.log('Products:', data.products);
                } else {
                    console.log('No products found or error:', data.message);
                    $('#product_id').html('<option value="">No products available</option>');
                }
            }).fail(function(xhr, status, error) {
                console.error('Error loading products:', error);
                console.error('Status:', status);
                console.error('Response:', xhr.responseText);
                $('#product_id').html('<option value="">Error loading products</option>');
                
                // Show error details in console
                if (xhr.responseText) {
                    try {
                        let errorData = JSON.parse(xhr.responseText);
                        console.error('Error data:', errorData);
                    } catch(e) {
                        console.error('Raw response:', xhr.responseText);
                    }
                }
            });
        }

        function loadProductionBatches() {
            $.get('employee_database/production_batch/show_production_batch.php', function(data) {
                console.log('Batches response:', data);
                if (data.success && data.batches) {
                    let rows = '';
                    data.batches.forEach(function(batch) {
                        let imageUrls = [];
                        if (batch.image1) imageUrls.push(`../../${batch.image1}`);
                        if (batch.image2) imageUrls.push(`../../${batch.image2}`);
                        if (batch.image3) imageUrls.push(`../../${batch.image3}`);

                        let thumbnailsHtml = imageUrls.map(url => 
                            `<img src="${url}" alt="Thumb" class="w-16 h-16 object-cover inline-block mr-1 border rounded">`
                        ).join('');
                        if (!thumbnailsHtml) {
                            thumbnailsHtml = '<span class="text-xs text-gray-500">No Images</span>';
                        }

                        rows += `<tr>
                            <td class="p-2 border-b align-middle"><p class="px-4 mb-0 text-sm">${batch.product_name}</p></td>
                            <td class="p-2 border-b align-middle"><p class="mb-0 text-sm">${batch.quantity}</p></td>
                            <td class="p-2 border-b align-middle"><div class="flex">${thumbnailsHtml}</div></td>
                            <td class="p-2 border-b align-middle"><p class="mb-0 text-sm">${batch.added_by}</p></td>
                            <td class="p-2 border-b align-middle"><p class="mb-0 text-sm">${batch.created_at}</p></td>
                            <td class="p-2 border-b align-middle">
                                <button class="edit-batch-btn bg-blue-500 hover:bg-blue-600 text-white font-bold px-3 py-1 rounded shadow mr-1"
                                    data-id="${batch.id}"
                                    data-product_id="${batch.product_id || ''}"
                                    data-quantity="${batch.quantity || ''}"
                                    data-description="${batch.product_description || ''}"
                                    data-purchase_price="${batch.purchase_price || ''}"
                                >Edit</button>
                                <button class="delete-batch-btn bg-red-700 hover:bg-red-800 text-white font-bold px-3 py-1 rounded shadow"
                                    data-id="${batch.id}"
                                >Delete</button>
                            </td>
                        </tr>`;
                    });
                    $('#batchesTable').html(rows);
                } else {
                    $('#batchesTable').html('<tr><td colspan="6" class="p-4 text-center text-red-500">Error loading batches. ' + (data.message || '') + '</td></tr>');
                }
            }).fail(function() {
                $('#batchesTable').html('<tr><td colspan="6" class="p-4 text-center text-red-500">Could not connect to the server.</td></tr>');
            });
        }

        $(function() {
            console.log('Page loaded, loading products and batches...');
            
            // Load products first
            loadProductsDropdown();
            
            // Load batches after a short delay to ensure products are loaded
            setTimeout(function() {
                loadProductionBatches();
            }, 500);

            $('#batchForm').submit(function(e) {
                e.preventDefault();
                var batchId = $('#batch_id').val();
                var formData = new FormData(this);
                if (batchId) {
                    formData.append('batch_id', batchId);
                }
                var url = batchId
                    ? 'employee_database/production_batch/edit_production_batch.php'
                    : 'employee_database/production_batch/add_production_batch.php';

                $.ajax({
                    url: url,
                    type: 'POST',
                    data: formData,
                    processData: false,
                    contentType: false,
                    success: function(data) {
                        $('#formMsg').text(data.message).css('color', data.success ? 'green' : 'red');
                        if (data.success) {
                            $('#batchForm')[0].reset();
                            $('#batch_id').val('');
                            $('#formTitle').text('Add Production Batch');
                            $('#formSubmitBtn').text('Add Batch');
                            $('#cancelEditBtn').hide();
                            loadProductionBatches();
                            setTimeout(() => $('#formMsg').text(''), 2000);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.log('Error details:', xhr.responseText);
                        $('#formMsg').text('An error occurred. Please try again. Error: ' + error).css('color', 'red');
                    }
                });
            });

            // Edit batch button handler
            $('#batchesTable').on('click', '.edit-batch-btn', function() {
                $('#batchForm')[0].reset();
                $('#batch_id').val($(this).data('id'));
                $('#product_id').val($(this).data('product_id'));
                $('#quantity').val($(this).data('quantity'));
                $('#product_description').val($(this).data('description'));
                $('#purchase_price').val($(this).data('purchase_price'));
                $('#formTitle').text('Edit Production Batch');
                $('#cancelEditBtn').show();
                $('#formSubmitBtn').text('Update Batch');
            });

            // Cancel edit button handler
            $('#cancelEditBtn').on('click', function() {
                $('#batchForm')[0].reset();
                $('#batch_id').val('');
                $('#formTitle').text('Add Production Batch');
                $('#formSubmitBtn').text('Add Batch');
                $(this).hide();
            });

            $('#batchesTable').on('click', '.delete-batch-btn', function() {
                if (!confirm('Are you sure you want to delete this batch?')) return;
                var id = $(this).data('id');
                $.post('employee_database/production_batch/delete_production_batch.php', { batch_id: id }, function(data) {
                    alert(data.message);
                    loadProductionBatches();
                }, 'json').fail(function() {
                    alert('Error: Could not delete batch. Please try again.');
                });
            });
        });
    </script>
</body>
</html> 