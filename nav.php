<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$cart_count = isset($_SESSION['cart']) ? array_sum($_SESSION['cart']) : 0;

$logged_in = isset($_SESSION['customer_id']);
$customer_name = $_SESSION['customer_name'] ?? '';
$profile_image = $_SESSION['customer_image'] ?? 'default.png';
$current_page = basename($_SERVER['PHP_SELF']);

$notifCount = 0;
if ($logged_in) {
    require_once 'dbconnection.php';
    $stmt = $conn->prepare("SELECT COUNT(*) FROM notifications WHERE CustomerID = ? AND Status = 'Unread'");
    $stmt->bind_param("i", $_SESSION['customer_id']);
    $stmt->execute();
    $stmt->bind_result($notifCount);
    $stmt->fetch();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

</head>
<!-- Search Box Section -->
<div id="searchSection" class="hidden fixed top-16 left-0 w-full bg-white shadow-md z-50 p-4">
  <form action="search_results.php" method="GET" class="flex justify-center items-center gap-2 max-w-2xl mx-auto">
    <input type="text" name="q" placeholder="Search for services or products..." class="w-full border rounded px-4 py-2 focus:outline-none focus:ring">
    <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Search</button>
    <button type="button" id="closeSearch" class="text-gray-500 hover:text-red-500">
      <i class="fas fa-times text-xl"></i>
    </button>
  </form>
</div>

<body class="bg-white">
  <header class="shadow-sm border-b">
    <div class="max-w-7xl mx-auto px-4 py-4 flex justify-between items-center">

      <!-- Logo Section -->
      <div class="text-2xl font-bold flex items-center">
        <img src="Image/Automotive.png" alt="Fair Wind Logo" class="h-8 w-auto mr-2">
        AUTO RIDER
      </div>

      <!-- Navigation Links -->
      <nav class="hidden md:flex gap-6 text-sm font-medium text-gray-700">
        <a href="Home.php" class="hover:text-orange-600 <?= $current_page === 'Home.php' ? 'text-orange-600 font-bold underline' : '' ?>">Home</a>
        <a href="Services.php" class="hover:text-orange-600 <?= $current_page === 'Services.php' ? 'text-orange-600 font-bold underline' : '' ?>">Services</a>
        <a href="About.php" class="hover:text-orange-600 <?= $current_page === 'About.php' ? 'text-orange-600 font-bold underline' : '' ?>">About</a>
        <a href="view_inventory.php" class="hover:text-orange-600 <?= $current_page === 'view_inventory.php' ? 'text-orange-600 font-bold underline' : '' ?>">Products</a>
        <a href="appointment.php" class="hover:text-orange-600 <?= $current_page === 'appointment.php' ? 'text-orange-600 font-bold underline' : '' ?>">Appointment</a>
        <a href="Contactus.php" class="hover:text-orange-600 <?= $current_page === 'Contactus.php' ? 'text-orange-600 font-bold underline' : '' ?>">Contacts</a>
         <a href="notifications.php" class="relative hover:text-orange-600">
          <i class="fa fa-bell"></i>
          <?php if ($notifCount > 0): ?>
          <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs font-bold rounded-full px-1.5">
              <?= $notifCount ?>
          </span>
          <?php endif; ?>
        </a>
        <a href="cart.php" class="relative">
          <i class="fas fa-shopping-cart text-xl text-gray-700"></i>
          <?php if ($cart_count > 0): ?>
            <span class="absolute -top-2 -right-2 bg-red-600 text-white text-xs rounded-full px-1.5">
              <?= $cart_count ?>
            </span>
          <?php endif; ?>
        </a>
      </nav>

      <!-- Right Icons and Auth -->
      <div class="flex items-center gap-4 relative">
        <a href="#"><i class="fab fa-twitter text-gray-600 hover:text-orange-600"></i></a>
        <a href="#"><i class="fab fa-facebook text-gray-600 hover:text-orange-600"></i></a>
        <a href="#"><i class="fab fa-linkedin text-gray-600 hover:text-orange-600"></i></a>
        <a href="#"><i class="fab fa-instagram text-gray-600 hover:text-orange-600"></i></a>
        <a href="#" id="toggleSearch" class="ml-4 text-black">
          <i class="fas fa-search"></i>
        </a>
       
        <?php if ($logged_in): ?>
          <div class="relative group">
            <button class="flex items-center gap-2 focus:outline-none">
              <img src="/Test_Tai/<?= htmlspecialchars($profile_image) ?>" alt="Profile" class="w-8 h-8 rounded-full object-cover border" />
              <span class="text-sm font-medium text-gray-700">Hello, <?= htmlspecialchars($customer_name) ?></span>
            </button>
            <div class="absolute right-0 mt-2 w-48 bg-white rounded-md shadow-lg py-2 hidden group-hover:block z-50">
              <a href="my_orders.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">View Sale History</a>
              <a href="Appointment_history.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Appointment History</a>
              <a href="edit_profile.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Change Profile</a>
               <a href="forgot_password.php" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Reset Password</a>
              <div class="border-t my-1"></div>
              <a href="Cus_logout.php" class="block px-4 py-2 text-sm text-red-600 hover:bg-gray-100">Logout</a>
            </div>
          </div>
        <?php else: ?>

          <a href="Cus_login.php" class="bg-black text-white px-4 py-2 rounded text-sm hover:bg-gray-800">Login</a>
        <?php endif; ?>

        <a href="Contactus.php" class="hidden md:inline-block border px-4 py-2 rounded text-sm">Contact Me</a>
      </div>
    </div>
  </header>


  <script>
  const toggleBtn = document.getElementById('toggleSearch');
  const searchBox = document.getElementById('searchSection');
  const closeBtn = document.getElementById('closeSearch');

  toggleBtn?.addEventListener('click', (e) => {
    e.preventDefault();
    searchBox.classList.remove('hidden');
  });

  closeBtn?.addEventListener('click', () => {
    searchBox.classList.add('hidden');
  });

  document.addEventListener('keydown', (e) => {
    if (e.key === 'Escape') searchBox.classList.add('hidden');
  });
</script>

</body>
</html>
