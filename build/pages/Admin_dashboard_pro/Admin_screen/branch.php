<?php
session_start();
// If user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../../login/login.php');
    exit;
}
// branch.php - UI for managing branches
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Branch Management Pro</title>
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
        .delete-btn {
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
        .delete-btn:hover {
            background-color: #b91c1c !important;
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
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="admin.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-orange-500 ni ni-single-02"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Admin</span>
            </a>
          </li>
          <!-- Branches -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 bg-blue-500/13 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="branch.php">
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
                <h6 class="dark:text-white" id="formTitle">Add Branch</h6>
                <form id="branchForm" class="mt-4">
                  <div class="flex flex-wrap -mx-3">
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="branch_name">Branch Name</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="branch_name" name="branch_name" type="text" required />
                    </div>
                    <div class="w-full max-w-full px-3 mb-4 sm:w-1/2 sm:flex-none">
                      <label class="block text-gray-700 text-sm font-bold mb-2" for="location">Location</label>
                      <input class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700" id="location" name="location" type="text" />
                    </div>
                  </div>
                  <input type="hidden" id="branch_id" name="branch_id" />
                  <button type="submit" id="formSubmitBtn" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">Add Branch</button>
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
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Branch Name</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Location</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Created At</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Added By</th>
                        <th class="px-6 py-3 font-bold text-left uppercase text-xxs">Actions</th>
                      </tr>
                    </thead>
                    <tbody id="branchesTable">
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
          if (data.success) {
            let rows = '';
            if (data.branches && data.branches.length > 0) {
              data.branches.forEach(function(branch) {
                rows += `<tr>
                  <td class="p-2 border-b"><p class="mb-0 px-4 text-sm">${branch.id}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${branch.branch_name}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${branch.location}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${branch.created_at}</p></td>
                  <td class="p-2 border-b"><p class="mb-0 text-sm">${branch.added_by}</p></td>
                  <td class="p-2 border-b">
                    <button class="edit-btn text-blue-500 hover:text-blue-700 text-sm mr-2" data-id="${branch.id}">Edit</button>
                    <button class="delete-btn text-red-500 hover:text-red-700 text-sm" data-id="${branch.id}">Delete</button>
                  </td>
                </tr>`;
              });
            } else {
              rows = '<tr><td colspan="6" class="p-4 text-center">No branches found.</td></tr>';
            }
            $('#branchesTable').html(rows);
          }
        }).fail(function() {
          $('#branchesTable').html('<tr><td colspan="6" class="p-4 text-center text-red-500">Error loading branches.</td></tr>');
        });
      }

      function editBranch(id) {
        $('#formTitle').text('Edit Branch');
        $('#formSubmitBtn').text('Update Branch');
        $('#cancelEditBtn').show();
        $('#branch_id').val(id);
        $.get('../database_admin/branch/get_branch.php', { id: id }, function(data) {
          if (data.success) {
            $('#branch_name').val(data.branch.branch_name);
            $('#location').val(data.branch.location);
          } else {
            $('#formMsg').text('Error fetching branch details.').css('color', 'red');
          }
        }).fail(function() {
          $('#formMsg').text('Error fetching branch details.').css('color', 'red');
        });
      }

      function deleteBranch(id) {
        if (confirm('Are you sure you want to delete this branch?')) {
          $.post('../database_admin/branch/delete_branch.php', { id: id }, function(data) {
            if (data.success) {
              $('#formMsg').text(data.message).css('color', 'green');
              loadBranches();
              setTimeout(function() { $('#formMsg').text(''); }, 2000);
            } else {
              $('#formMsg').text(data.message).css('color', 'red');
            }
          }).fail(function() {
            $('#formMsg').text('Error deleting branch.').css('color', 'red');
          });
        }
      }

      $(function() {
        $('#formMsg').text('');
        loadBranches();
                  $('#branchForm').submit(function(e) {
            e.preventDefault();
            var formData = $(this).serialize();
            var url = '../database_admin/branch/add_branch.php';
            
            if ($('#branch_id').val()) { // If editing
              url = '../database_admin/branch/edit_branch.php';
              formData += '&id=' + $('#branch_id').val();
            }
            
            $.post(url, formData, function(data) {
              $('#formMsg').text(data.message).css('color', data.success ? 'green' : 'red');
              if (data.success) {
                $('#branchForm')[0].reset();
                $('#branch_id').val(''); // Clear branch_id for new branch
                $('#formTitle').text('Add Branch');
                $('#formSubmitBtn').text('Add Branch');
                $('#cancelEditBtn').hide();
                loadBranches();
                setTimeout(function() { $('#formMsg').text(''); }, 2000);
              }
            });
          });

        $('#cancelEditBtn').click(function() {
          $('#branchForm')[0].reset();
          $('#branch_id').val('');
          $('#formTitle').text('Add Branch');
          $('#formSubmitBtn').text('Add Branch');
          $('#cancelEditBtn').hide();
        });

        $(document).on('click', '.edit-btn', function() {
          var id = $(this).data('id');
          editBranch(id);
        });

        $(document).on('click', '.delete-btn', function() {
          var id = $(this).data('id');
          deleteBranch(id);
        });
      });
    </script>
</body>
</html> 