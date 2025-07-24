<?php
// It's a good practice to have a session check here too.
// This sidebar can be included in all employee-section pages.
if (!isset($_SESSION['loggedin']) || $_SESSION['user_type'] !== 'employee') {
    // Redirect to login or show an error if not a logged-in employee
    header('Location: ../login/login.php');
    exit;
}
// Get the current page to set the active link
$current_page = basename($_SERVER['PHP_SELF']);
?>
<aside class="fixed inset-y-0 flex-wrap items-center justify-between block w-full p-0 my-4 overflow-y-auto antialiased transition-transform duration-200 -translate-x-full bg-white border-0 shadow-xl dark:shadow-none dark:bg-slate-850 xl:ml-6 max-w-64 ease-nav-brand z-990 rounded-2xl xl:left-0 xl:translate-x-0" aria-expanded="false">
  <div class="h-19">
    <a class="block px-8 py-6 m-0 text-sm whitespace-nowrap dark:text-white text-slate-700" href="#">
      <img src="../../assets/img/logo-ct-dark.png" class="inline h-full max-w-full transition-all duration-200 dark:hidden ease-nav-brand max-h-8" alt="main_logo" />
      <img src="../../assets/img/logo-ct.png" class="hidden h-full max-w-full transition-all duration-200 dark:inline ease-nav-brand max-h-8" alt="main_logo" />
      <span class="ml-1 font-semibold transition-all duration-200 ease-nav-brand">Employee Dashboard</span>
    </a>
  </div>
  <hr class="h-px mt-0 bg-transparent bg-gradient-to-r from-transparent via-black/40 to-transparent dark:bg-gradient-to-r dark:from-transparent dark:via-white dark:to-transparent" />
  <div class="items-center block w-auto max-h-screen overflow-auto h-sidenav grow basis-full">
    <ul class="flex flex-col pl-0 mb-0">
      <li class="mt-0.5 w-full">
        <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 transition-colors <?php echo ($current_page == 'dashboard.php') ? 'bg-blue-500/13 font-semibold' : ''; ?>" href="dashboard.php">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
            <i class="relative top-0 text-sm leading-normal text-blue-500 ni ni-tv-2"></i>
          </div>
          <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Dashboard</span>
        </a>
      </li>
      <li class="mt-0.5 w-full">
        <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 transition-colors <?php echo ($current_page == 'product.php') ? 'bg-blue-500/13 font-semibold' : ''; ?>" href="product.php">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
            <i class="relative top-0 text-sm leading-normal text-orange-500 ni ni-box-2"></i>
          </div>
          <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Product</span>
        </a>
      </li>
      <li class="mt-0.5 w-full">
        <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors <?php echo ($current_page == 'production_batch.php') ? 'bg-blue-500/13 font-semibold' : ''; ?>" href="production_batch.php">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
            <i class="relative top-0 text-sm leading-normal text-emerald-500 ni ni-delivery-fast"></i>
          </div>
          <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Production Batch</span>
        </a>
      </li>
      <li class="mt-0.5 w-full">
        <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 transition-colors <?php echo ($current_page == 'orders.php') ? 'bg-blue-500/13 font-semibold' : ''; ?>" href="orders.php">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
            <i class="relative top-0 text-sm leading-normal text-cyan-500 ni ni-basket"></i>
          </div>
          <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Show Orders</span>
        </a>
      </li>
      <li class="mt-0.5 w-full">
        <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap rounded-lg px-4 transition-colors <?php echo ($current_page == 'completed_orders.php') ? 'bg-blue-500/13 font-semibold' : ''; ?>" href="completed_orders.php">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
            <i class="relative top-0 text-sm leading-normal text-green-500 ni ni-check-bold"></i>
          </div>
          <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Completed Orders</span>
        </a>
      </li>
      <li class="mt-0.5 w-full">
        <a class="py-2.7 text-sm ease-nav-brand my-0 mx-2 flex items-center whitespace-nowrap px-4 transition-colors" href="../login/logout.php">
          <div class="mr-2 flex h-8 w-8 items-center justify-center rounded-lg bg-center stroke-0 text-center xl:p-2.5">
            <i class="relative top-0 text-sm leading-normal text-slate-700 ni ni-button-power"></i>
          </div>
          <span class="ml-1 duration-300 opacity-100 pointer-events-none ease">Logout</span>
        </a>
      </li>
    </ul>
  </div>
</aside> 