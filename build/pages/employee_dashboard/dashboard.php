<?php
session_start();
// Redirect to login if not a logged-in employee
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee') {
    header('Location: ../login/login.php');
    exit;
}
require_once('../Admin_dashboard_pro/connection/conn.php');
$branch_id = $_SESSION['branch_id'];
// Count products for this branch
$stmt = $conn->prepare('SELECT COUNT(*) FROM our_products WHERE branch_id = ?');
$stmt->bind_param('i', $branch_id);
$stmt->execute();
$stmt->bind_result($product_count);
$stmt->fetch();
$stmt->close();
// Count production batches for this branch
$stmt = $conn->prepare('SELECT COUNT(*) FROM production_batch WHERE branch_id = ?');
$stmt->bind_param('i', $branch_id);
$stmt->execute();
$stmt->bind_result($batch_count);
$stmt->fetch();
$stmt->close();
$conn->close();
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
</head>
<body class="m-0 font-sans text-base antialiased font-normal dark:bg-slate-900 leading-default bg-gray-50 text-slate-500">
    <div class="absolute w-full bg-blue-500 dark:hidden min-h-75"></div>
    
    <?php require_once('employee_sidebar.php'); ?>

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
      
      <div class="w-full px-6 py-12 mx-auto flex flex-row gap-24 justify-center items-center">
  <!-- Products Card -->
  <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 w-80 min-h-[220px] p-6 flex flex-col items-center justify-center">
    <div class="w-14 h-14 flex items-center justify-center rounded-full bg-blue-100 mb-4 border border-blue-200">
      <i class="fa-solid fa-box-archive fa-lg text-blue-600"></i>
    </div>
    <div class="text-4xl font-bold text-blue-700 mb-1"><?php echo $product_count; ?></div>
    <p class="text-base font-medium text-slate-600">Products</p>
  </div>

  <!-- Production Batches Card -->
  <div class="bg-white border border-slate-200 rounded-xl shadow-sm hover:shadow-md transition-all duration-300 w-80 min-h-[220px] p-6 flex flex-col items-center justify-center">
    <div class="w-14 h-14 flex items-center justify-center rounded-full bg-green-100 mb-4 border border-green-200">
      <i class="fa-solid fa-layer-group fa-lg text-green-600"></i>
    </div>
    <div class="text-4xl font-bold text-green-700 mb-1"><?php echo $batch_count; ?></div>
    <p class="text-base font-medium text-slate-600">Production Batches</p>
  </div>
</div>



       
      </div>
    </main>

    <!-- plugin for scrollbar  -->
    <script src="../../assets/js/plugins/perfect-scrollbar.min.js" async></script>
    <!-- main script file  -->
    <script src="../../assets/js/argon-dashboard-tailwind.js?v=1.0.1" async></script>
</body>
</html>
