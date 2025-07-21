<?php
session_start();
// If user is not logged in, redirect to the login page
if (!isset($_SESSION['loggedin']) || $_SESSION['loggedin'] !== true) {
    header('Location: ../../login/login.php');
    exit;
}
require_once('../connection/conn.php');
// Count admins
$result = $conn->query('SELECT COUNT(*) as total FROM admins');
$admin_count = $result->fetch_assoc()['total'];
// Count branches
$result = $conn->query('SELECT COUNT(*) as total FROM branches');
$branch_count = $result->fetch_assoc()['total'];
// Count employees
$result = $conn->query('SELECT COUNT(*) as total FROM employees');
$employee_count = $result->fetch_assoc()['total'];
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard</title>
    <!--     Fonts and icons     -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet" />
    <!-- Font Awesome Icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
    <script src="https://kit.fontawesome.com/42d5adcbca.js" crossorigin="anonymous"></script>
    <!-- Nucleo Icons -->
    <link href="../../../assets/css/nucleo-icons.css" rel="stylesheet" />
    <link href="../../../assets/css/nucleo-svg.css" rel="stylesheet" />
    <!-- Main Styling -->
    <link href="../../../assets/css/argon-dashboard-tailwind.css?v=1.0.1" rel="stylesheet" />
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
            <a class="py-2.7 bg-blue-500/13 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="dashboard.php">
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
          <!-- Employee -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="employee.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-red-600 ni ni-single-copy-04"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Employee</span>
            </a>
          </li>
          <!-- Logout -->
          <li class="mt-0.5 w-full">
            <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 font-semibold text-slate-700 transition-colors" href="../../login/logout.php">
              <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
                <i class="relative top-0 text-sm leading-normal text-slate-700 ni ni-button-power"></i>
              </div>
              <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Logout</span>
            </a>
          </li>
        </ul>
      </div>
    </aside>

    <main class="relative h-full max-h-screen transition-all duration-200 ease-in-out xl:ml-68 rounded-xl">
      <!-- Navbar -->
      <nav class="relative flex flex-wrap items-center justify-between px-0 py-2 mx-6 transition-all ease-in shadow-none duration-250 rounded-2xl lg:flex-nowrap lg:justify-start" navbar-main navbar-scroll="false">
        <div class="flex items-center justify-between w-full px-4 py-1 mx-auto flex-wrap-inherit">
          <nav>
            <h6 class="mb-0 font-bold text-white capitalize">Dashboard</h6>
          </nav>
          <div class="flex items-center mt-2 grow sm:mt-0 sm:mr-6 md:mr-0 lg:flex lg:basis-auto">
            <ul class="flex flex-row justify-end pl-0 mb-0 list-none md-max:w-full">
              <li class="flex items-center">
                <a href="#" class="block px-0 py-2 font-semibold text-white transition-all ease-nav-brand text-sm">
                  <i class="fa fa-user sm:mr-1"></i>
                  <span class="hidden sm:inline"><?php echo htmlspecialchars($_SESSION['username']); ?></span>
                </a>
              </li>
              <li class="flex items-center pl-4 xl:hidden">
                <a href="javascript:;" class="block p-0 text-sm text-white transition-all ease-nav-brand" sidenav-trigger>
                  <div class="w-4.5 overflow-hidden">
                    <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-white transition-all"></i>
                    <i class="ease mb-0.75 relative block h-0.5 rounded-sm bg-white transition-all"></i>
                    <i class="ease relative block h-0.5 rounded-sm bg-white transition-all"></i>
                  </div>
                </a>
              </li>
            </ul>
          </div>
        </div>
      </nav>
      <!-- End Navbar -->
      
      <div class="w-full px-6 py-12 mx-auto flex flex-row gap-16 justify-center items-center">
        <!-- Admins Card -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 w-72 min-h-[180px] p-6 flex flex-col items-center justify-center">
          <div class="w-14 h-14 flex items-center justify-center rounded-full bg-purple-100 mb-4 border border-purple-200">
            <i class="fa-solid fa-user-shield fa-lg text-purple-600"></i>
          </div>
          <div class="text-3xl font-bold text-purple-700 mb-1"><?php echo $admin_count; ?></div>
          <p class="text-base font-medium text-slate-600">Admins</p>
        </div>
        <!-- Branches Card -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 w-72 min-h-[180px] p-6 flex flex-col items-center justify-center">
          <div class="w-14 h-14 flex items-center justify-center rounded-full bg-cyan-100 mb-4 border border-cyan-200">
            <i class="fa-solid fa-code-branch fa-lg text-cyan-600"></i>
          </div>
          <div class="text-3xl font-bold text-cyan-700 mb-1"><?php echo $branch_count; ?></div>
          <p class="text-base font-medium text-slate-600">Branches</p>
        </div>
        <!-- Employees Card -->
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 w-72 min-h-[180px] p-6 flex flex-col items-center justify-center">
          <div class="w-14 h-14 flex items-center justify-center rounded-full bg-emerald-100 mb-4 border border-emerald-200">
            <i class="fa-solid fa-users fa-lg text-emerald-600"></i>
          </div>
          <div class="text-3xl font-bold text-emerald-700 mb-1"><?php echo $employee_count; ?></div>
          <p class="text-base font-medium text-slate-600">Employees</p>
        </div>
      </div>
      <div class="w-full px-6 py-6 mx-auto">
        <div class="p-6 text-2xl font-bold">
            Welcome, <?php echo htmlspecialchars($_SESSION['username']); ?>!
        </div>
      </div>
    </main>

    <!-- plugin for scrollbar  -->
    <script src="../../../assets/js/plugins/perfect-scrollbar.min.js" async></script>
    <!-- main script file  -->
    <script src="../../../assets/js/argon-dashboard-tailwind.js?v=1.0.1" async></script>
</body>
</html>
