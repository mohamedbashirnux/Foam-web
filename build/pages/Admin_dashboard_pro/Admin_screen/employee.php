<?php
session_start();
// If user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../../login/login.php');
    exit;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management Pro</title>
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
        .delete-employee-btn {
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
        .delete-employee-btn:hover {
            background-color: #b91c1c !important;
        }
        .edit-employee-btn {
            background-color: #3b82f6 !important;
            color: white !important;
            padding: 4px 12px !important;
            border-radius: 4px !important;
            border: none !important;
            cursor: pointer !important;
            font-size: 12px !important;
            font-weight: bold !important;
        }
        .edit-employee-btn:hover {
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
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="dashboard.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-blue-500 ni ni-tv-2"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Dashboard</span>
            </a>
          </li>
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="admin.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-orange-500 ni ni-single-02"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Admin</span>
            </a>
          </li>
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="branch.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-emerald-500 ni ni-world-2"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Branches</span>
            </a>
          </li>
          <li class="mt-0.5 w-full">
            <a class="py-2.7 bg-blue-500/13 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="employee.php">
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
                <h6 class="dark:text-white" id="formTitle">Add Employee</h6>
                <form id="employeeForm" class="mt-4">
                  <div class="flex flex-wrap -mx-3">
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="full_name">Full Name</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="full_name" name="full_name" type="text" required />
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="username">Username</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="username" name="username" type="text" required />
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="password">Password</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="password" name="password" type="password" />
                      <small class="text-gray-500">Leave blank to keep current password when editing</small>
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="email">Email</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="email" name="email" type="email" required />
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="phone">Phone</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="phone" name="phone" type="text" required />
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="branch_id">Branch</label>
                      <select class="shadow border rounded w-full py-2 px-3 text-gray-700" id="branch_id" name="branch_id" required>
                        <option value="">Select Branch</option>
                      </select>
                    </div>
                  </div>
                  <input type="hidden" id="employee_id" name="employee_id" />
                  <button type="submit" id="formSubmitBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Employee</button>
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
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Full Name</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Username</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Email</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Phone</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Branch</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Branch Location</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Added By</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Created At</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="employeesTable">
                    </tbody>
                  </table>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </main>
    <script src="../../../assets/js/plugins/perfect-scrollbar.min.js" async></script>
    <script src="../../../assets/js/argon-dashboard-tailwind.js?v=1.0.1" async></script>
    <script>
      function loadBranches() {
        $.get('../database_admin/branch/show_branches.php', function(data) {
          if (data.success && data.branches) {
            let options = '<option value="">Select Branch</option>';
            data.branches.forEach(function(branch) {
              options += `<option value="${branch.id}">${branch.branch_name} - ${branch.location}</option>`;
            });
            $('#branch_id').html(options);
          }
        });
      }

      function loadEmployees() {
        $.get('../database_admin/employee/show_employees.php', function(data) {
          if (data.success) {
            let rows = '';
            if (data.employees && data.employees.length > 0) {
              data.employees.forEach(function(employee) {
                rows += `<tr>
                  <td class="p-2 border-b"><p class="mb-0 px-4 text-sm">${employee.id}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.full_name}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.username}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.email}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.phone}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.branch_name}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.branch_location}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.added_by_admin}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${employee.created_at}</p></td>
                  <td class="p-2 border-b">
                    <button class="edit-employee-btn" data-id="${employee.id}">Edit</button>
                    <button class="delete-employee-btn" data-id="${employee.id}">Delete</button>
                  </td>
                </tr>`;
              });
            } else {
              rows = '<tr><td colspan="11" class="p-4 text-center">No employees found.</td></tr>';
            }
            $('#employeesTable').html(rows);
          }
        }).fail(function() {
          $('#employeesTable').html('<tr><td colspan="11" class="p-4 text-center text-red-500">Error loading employees.</td></tr>');
        });
      }

      $(function() {
        $('#formMsg').text('');
        loadBranches();
        loadEmployees();
        $('#employeeForm').submit(function(e) {
          e.preventDefault();
          var formData = $(this).serialize();
          var url = '../database_admin/employee/add_employee.php';
          
          if ($('#employee_id').val()) { // If editing
            url = '../database_admin/employee/edit_employee.php';
            formData += '&id=' + $('#employee_id').val();
          }
          
          $.post(url, formData, function(data) {
            $('#formMsg').text(data.message).css('color', data.success ? 'green' : 'red');
            if (data.success) {
              $('#employeeForm')[0].reset();
              $('#employee_id').val(''); // Clear employee_id for new employee
              $('#formTitle').text('Add Employee');
              $('#formSubmitBtn').text('Add Employee');
              $('#cancelEditBtn').hide();
              loadEmployees();
              setTimeout(function() { $('#formMsg').text(''); }, 2000);
            }
          });
        });

        // Edit functionality
        $(document).on('click', '.edit-employee-btn', function() {
          const employeeId = $(this).data('id');
          $.get('../database_admin/employee/get_employee.php', { id: employeeId }, function(data) {
            if (data.success && data.employee) {
              $('#employee_id').val(employeeId);
              $('#full_name').val(data.employee.full_name);
              $('#username').val(data.employee.username);
              $('#email').val(data.employee.email);
              $('#phone').val(data.employee.phone);
              $('#branch_id').val(data.employee.branch_id);
              $('#password').val(''); // Clear password field for editing
              $('#formTitle').text('Edit Employee');
              $('#formSubmitBtn').text('Update Employee');
              $('#cancelEditBtn').show();
              $('#formMsg').text('Editing: ' + data.employee.full_name).css('color', 'blue');
            } else {
              $('#formMsg').text('Error loading employee for editing.').css('color', 'red');
            }
          }).fail(function() {
            $('#formMsg').text('Error loading employee for editing.').css('color', 'red');
          });
        });

        // Delete functionality
        $(document).on('click', '.delete-employee-btn', function() {
          const employeeId = $(this).data('id');
          if (confirm('Are you sure you want to delete this employee?')) {
            $.post('../database_admin/employee/delete_employee.php', { id: employeeId }, function(data) {
              $('#formMsg').text(data.message).css('color', data.success ? 'green' : 'red');
              if (data.success) {
                loadEmployees();
                setTimeout(function() { $('#formMsg').text(''); }, 2000);
              }
            }).fail(function() {
              $('#formMsg').text('Error deleting employee.').css('color', 'red');
            });
          }
        });

        // Cancel edit functionality
        $('#cancelEditBtn').on('click', function() {
          $('#employeeForm')[0].reset();
          $('#employee_id').val(''); // Clear employee_id
          $('#formTitle').text('Add Employee');
          $('#formSubmitBtn').text('Add Employee');
          $('#cancelEditBtn').hide();
          $('#formMsg').text('');
        });
      });
    </script>
</body>
</html>
