<?php
// Admin Dashboard Pro
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard Pro</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="../../../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../../../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Main Styling -->
    <link href="../../../assets/css/argon-dashboard-tailwind.css?v=1.0.1" rel="stylesheet" />
    <!-- jQuery CDN -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <style>
        /* Custom styles to ensure button visibility */
        .delete-admin-btn {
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
        .delete-admin-btn:hover {
            background-color: #b91c1c !important;
        }
        .edit-admin-btn {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 4px !important;
            border: none !important;
            cursor: pointer !important;
            font-size: 12px !important;
            font-weight: bold !important;
        }
        .edit-admin-btn:hover {
            background-color: #2563eb !important;
        }
    </style>
</head>
<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    <aside class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 xl:ml-6 max-w-64 ease-nav-brand z-990 rounded-2xl xl:left-0 xl:translate-x-0" aria-expanded="false">
      <div class="h-19">
        <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700" href="#">
          <img src="../../../assets/img/logo-ct-dark.png" class="inline h-full max-w-full transition-all duration-200 dark:hidden ease-nav-brand max-h-8" alt="main_logo" />
          <img src="../../../assets/img/logo-ct.png" class="hidden h-full max-w-full transition-all duration-200 dark:inline ease-nav-brand max-h-8" alt="main_logo" />
          <span class="ml-1 font-semibold transition-all duration-200 ease-nav-brand">Argon Dashboard 2</span>
        </a>
      </div>
      <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent" />
      <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
        <ul class="flex flex-col pl-0 mb-0">
          <!-- Dashboard -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="dashboard.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-blue-500 ni ni-tv-2"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Dashboard</span>
            </a>
          </li>
          <!-- Admin -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 bg-blue-500/13 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="admin.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-orange-500 ni ni-single-02"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Admin</span>
            </a>
          </li>
          <!-- Branches -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="branch.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-emerald-500 ni ni-world-2"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Branches</span>
            </a>
          </li>
          <!-- Employee -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="employee.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-red-600 ni ni-single-copy-04"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Employee</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>
    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
      <div class="w-full px-6 py-6 mx-auto">
        <div class="flex flex-wrap -mx-3">
          <div class="flex-none w-full max-w-full px-3">
            <div class="relative flex flex-col min-w-0 mb-6 break-words bg-white border-0 border-transparent border-solid shadow-xl dark:bg-slate-850 dark:shadow-dark-xl rounded-2xl bg-clip-border">
              <div class="p-6 pb-0 mb-0 border-b-0 border-b-solid rounded-t-2xl border-b-transparent">
                <h6 class="dark:text-white" id="formTitle">Add Admin</h6>
                <form id="adminForm" class="mt-4">
                  <div class="flex flex-wrap -mx-3">
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="username">Username</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="username" name="username" type="text" required />
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline" id="password" name="password" type="password" required />
                    </div>
                  </div>
                  <input type="hidden" id="admin_id" name="admin_id" />
                  <button type="submit" id="formSubmitBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded focus:outline-none focus:shadow-outline">Add Admin</button>
                  <button type="button" id="cancelEditBtn" style="display:none;" class="ml-2 bg-gray-400 text-white px-3 py-1 rounded">Cancel</button>
                  <span id="formMsg" class="ml-4 text-sm"></span>
                </form>
              </div>
              <div class="flex-auto px-0 pt-0 pb-2 mt-6">
                <div class="p-0 overflow-x-auto">
                  <table class="items-center w-full mb-0 align-top border-collapse dark:border-white/40 text-slate-500">
                    <thead class="align-bottom">
                      <tr class="bg-slate-100">
                        <th class="px-6 py-3 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-600 opacity-70">ID</th>
                        <th class="px-6 py-3 pl-2 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-600 opacity-70">Username</th>
                        <th class="px-6 py-3 pl-2 font-bold text-left uppercase align-middle bg-transparent border-b border-collapse shadow-none dark:border-white/40 dark:text-white text-xxs border-b-solid tracking-none whitespace-nowrap text-slate-600 opacity-70">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="adminsTable">
                      <!-- Admins will be loaded here -->
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <!-- plugin for scrollbar  -->
    <script src="../../../assets/js/plugins/perfect-scrollbar.min.js" async></script>
    <!-- main script file  -->
    <script src="../../../assets/js/argon-dashboard-tailwind.js?v=1.0.1" async></script>
    <script>
      function loadAdmins() {
        $.get('../database_admin/admin/show_admin.php', function(data) {
          if (data.success) {
            let rows = '';
            if (data.admins && data.admins.length > 0) {
              data.admins.forEach(function(admin) {
                rows += `<tr>
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    <p class="mb-0 px-4 font-semibold leading-tight text-slate-700 dark:text-white text-sm">${admin.id}</p>
                  </td>
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    <p class="mb-0 text-xs font-semibold leading-tight text-slate-700 dark:text-white text-sm">${admin.username}</p>
                  </td>
                  <td class="p-2 align-middle bg-transparent border-b dark:border-white/40 whitespace-nowrap shadow-transparent">
                    <button class="edit-admin-btn bg-blue-500 hover:bg-blue-600 text-white font-bold px-3 py-1 rounded shadow mr-1"
                        data-id="${admin.id}"
                        data-username="${admin.username}"
                    >Edit</button>
                    <button class="delete-admin-btn bg-red-700 hover:bg-red-800 text-white font-bold px-3 py-1 rounded shadow"
                        data-id="${admin.id}"
                    >Delete</button>
                  </td>
                </tr>`;
              });
            } else {
              rows = '<tr><td colspan="3" class="p-4 text-center text-slate-500">No admins found.</td></tr>';
            }
            $('#adminsTable').html(rows);
          }
        }).fail(function() {
          $('#adminsTable').html('<tr><td colspan="3" class="p-4 text-center text-red-500">Error loading admins. Please check paths and scripts.</td></tr>');
        });
      }
      $(function() {
        $('#formMsg').text(''); // Clear on page load
        loadAdmins();
        
        // Form submission for Add/Edit
        $('#adminForm').submit(function(e) {
          e.preventDefault();
          var adminId = $('#admin_id').val();
          var url = adminId ? '../database_admin/admin/edit_admin.php' : '../database_admin/admin/add_admin.php';
          var formData = $(this).serialize();
          if (adminId) {
            formData += '&id=' + adminId;
          }
          
          $.post(url, formData, function(data) {
            $('#formMsg').text(data.message).css('color', data.success ? 'green' : 'red');
            if (data.success) {
              $('#adminForm')[0].reset();
              $('#admin_id').val('');
              $('#formTitle').text('Add Admin');
              $('#formSubmitBtn').text('Add Admin');
              $('#cancelEditBtn').hide();
              loadAdmins();
              setTimeout(function() { $('#formMsg').text(''); }, 1500);
            }
          });
        });

        // Edit admin button handler
        $('#adminsTable').on('click', '.edit-admin-btn', function() {
          $('#adminForm')[0].reset();
          $('#admin_id').val($(this).data('id'));
          $('#username').val($(this).data('username'));
          $('#formTitle').text('Edit Admin');
          $('#formSubmitBtn').text('Update Admin');
          $('#cancelEditBtn').show();
        });

        // Cancel edit button handler
        $('#cancelEditBtn').on('click', function() {
          $('#adminForm')[0].reset();
          $('#admin_id').val('');
          $('#formTitle').text('Add Admin');
          $('#formSubmitBtn').text('Add Admin');
          $(this).hide();
        });

        // Delete admin button handler
        $('#adminsTable').on('click', '.delete-admin-btn', function() {
          if (!confirm('Are you sure you want to delete this admin?')) return;
          var id = $(this).data('id');
          $.post('../database_admin/admin/delete_admin.php', { id: id }, function(data) {
            alert(data.message);
            loadAdmins();
          }, 'json').fail(function() {
            alert('Error: Could not delete admin. Please try again.');
          });
        });
      });
    </script>
</body>
</html> 