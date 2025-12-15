<?php
session_start();
$showWelcome = false;

if (isset($_SESSION['login_success']) && $_SESSION['login_success'] === true) {
$showWelcome = true;
$username = trim($_SESSION['customer_name'] ?? 'Customer');
$image = $_SESSION['customer_image'] ?? 'Image/user.png';

unset($_SESSION['login_success']);
}
// $customerId = $_SESSION['CustomerID'];

$appointmentLink = isset($_SESSION['customer_id']) ? 'Appointment.php' : 'Cus_login.php';

// Fetch notifications if customer is logged in
$notifications = [];
if (isset($_SESSION['customer_id'])) {
    require 'dbconnection.php';
    $customerId = $_SESSION['customer_id'];
    $notifStmt = $conn->prepare("SELECT Message, SentAt FROM notifications WHERE CustomerID = ? AND Status = 'Unread' ORDER BY SentAt DESC");
    $notifStmt->bind_param("i", $customerId);
    $notifStmt->execute();
    $notifStmt->bind_result($msg, $sentAt);
    while ($notifStmt->fetch()) {
        $notifications[] = ['message' => $msg, 'sentAt' => $sentAt];
    }
    $notifStmt->close();
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Auto Rider - Home</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <meta name="google" content="notranslate">
    

</head>

<body>
    <?php include('nav.php');?>

    <!-- Google Translate Dropdown -->
<div id="google_translate_element" class="fixed bottom-4 right-4 z-50"></div>

<script type="text/javascript">
  function googleTranslateElementInit() {
    new google.translate.TranslateElement({
      pageLanguage: 'en',
      includedLanguages: 'en,my,zh-CN,zh-TW,th',
      layout: google.translate.TranslateElement.InlineLayout.SIMPLE
    }, 'google_translate_element');
  }
</script>
<script src="//translate.google.com/translate_a/element.js?cb=googleTranslateElementInit"></script>


   <?php if ($showWelcome): ?>
<!-- Welcome Toast Notification -->
        <div id="welcomeToast" class="fixed bottom-5 right-5 z-50 bg-white text-gray-800 shadow-lg rounded-lg px-6 py-4 w-80 opacity-0 transition-opacity duration-500 animate__animated animate__fadeInUp hidden">
                <div class="flex items-start">
                    <img src="<?= htmlspecialchars($image) ?>" alt="User" class="w-12 h-12 rounded-full border mr-3">
                     <div>
                    <p class="font-semibold text-md">👋 Welcome, <?= htmlspecialchars($username) ?>!</p>
                    <p class="text-sm text-gray-600">Glad to have you back.</p>
                     </div>

                    <button onclick="document.getElementById('welcomeToast').remove()" class="ml-auto text-gray-400 hover:text-red-500 text-xl leading-none">&times;</button>
                 </div>
        </div>
<script>
    let toastShown = false;

    window.addEventListener('scroll', () => {
        const toast = document.getElementById('welcomeToast');

        if (!toastShown && window.scrollY > 100) {
            toast.classList.remove('hidden');
            toast.classList.add('opacity-100');
            toastShown = true;

            // // Auto hide after 6 seconds
            // setTimeout(() => {
            //     toast.classList.add('opacity-0');
            //     setTimeout(() => toast.remove(), 500);
            // }, 6000);
        }
    });
</script>
<?php endif; ?>



    <!-- Hero Section -->
    <section 
        class="relative h-screen bg-cover" 
        style="background-image: url('Image/Car3.jpg'); background-attachment: fixed;">
        <!-- Optional Overlay (Keep it transparent or remove) -->
        <div class="absolute inset-0 bg-black bg-opacity-25"></div>
        <div class="relative z-10 flex flex-col justify-center items-center h-full text-center">
<header class="absolute top-0 left-0 right-0 flex justify-between items-center p-4 ml-2">
  <!-- Logo Section -->
 <div class="text-2xl font-bold flex items-center">
    <img src="Image/motive.png" alt="Auto Rider Logo" class="w-28 h-28 mr-2">
    
</div>


  <!-- Hamburger Menu Button (Mobile) -->
  <div class="md:hidden">
    <button id="menu-btn" class="text-white focus:outline-none">
      <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
      </svg>
    </button>
  </div>
</header>

 <div class="text-white">
        <h1 class="text-5xl md:text-6xl font-extrabold mb-4">LOOKING FOR THE RIGHT VEHICLE</h1>
        <h2 class="text-5xl md:text-6xl font-extrabold mb-8 text-yellow-500">REPAIR SERVICES?</h2>

        <!-- Booking Appointment Button with logic -->
       <a href="<?= $appointmentLink ?>" class="px-6 py-3 bg-yellow-500 text-black font-bold text-lg rounded-lg hover:bg-yellow-600">
        BOOK AN APPOINTMENT
    </a>

</div>

<script>
    function checkLoginStatus() {
        // Check if the user is logged in (this can be based on a session or cookie)
        const isLoggedIn = /* Your logic to check if the user is logged in */;
        
        if (isLoggedIn) {
            // If logged in, redirect to the appointment page
            window.location.href = "Appointment.php";
        } else {
            // If not logged in, redirect to the login page
            window.location.href = "Cus_login.php";  // or your login page URL
        }
    }
</script>

    </section>


  <section class="bg-gray-100 py-12">
  <div class="container mx-auto px-6">
    <!-- What We Are Doing Section -->
    <div class="text-center mb-12">
      <h2 class="text-3xl font-bold text-gray-800">What We Are Doing</h2>
      <p class="mt-4 text-gray-600">
        At TGIF Computer & Mobile Store, we provide top-notch technology solutions to meet all your digital needs. From the latest computers to cutting-edge mobile devices, we ensure quality and customer satisfaction.
      </p>
    </div>

    <!-- Services Section -->
    <div class="grid md:grid-cols-3 gap-8">
      <div class="bg-white shadow-lg rounded-lg p-6 text-center">
        <h3 class="text-xl font-semibold text-gray-800">Product Sales</h3>
        <p class="mt-4 text-gray-600">
          Offering a wide range of computers, laptops, and mobile devices at competitive prices.
        </p>
      </div>
      <div class="bg-white shadow-lg rounded-lg p-6 text-center">
        <h3 class="text-xl font-semibold text-gray-800">Repair Services</h3>
        <p class="mt-4 text-gray-600">
          Professional repair and maintenance services for all types of devices.
        </p>
      </div>
      <div class="bg-white shadow-lg rounded-lg p-6 text-center">
        <h3 class="text-xl font-semibold text-gray-800">Customer Support</h3>
        <p class="mt-4 text-gray-600">
          Exceptional after-sales support to ensure customer satisfaction and reliability.
        </p>
      </div>
    </div>
  </div>
</section>


<section class="bg-gray-100 py-12">
    <div class="container mx-auto p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Section (Text) -->
            <div class="flex flex-col justify-center items-start text-gray-800 space-y-4">
                <h2 class="text-3xl font-semibold animate__animated animate__fadeIn">Our Car Services</h2>
                <p class="text-lg animate__animated animate__fadeIn animate__delay-1s">
                    We offer a range of car services to ensure your vehicle is in top condition. From routine maintenance
                    to emergency repairs, our team is dedicated to providing the best service.
                </p>
                <ul class="space-y-2 animate__animated animate__fadeIn animate__delay-2s">
                    <li>Oil Change</li>
                    <li>Brake Repair</li>
                    <li>Engine Diagnostics</li>
                    <li>Transmission Service</li>
                    <li>Wheel Alignment</li>
                </ul>
                  <!-- Book Appointment Button -->
                <a href="appointment.php" class="mt-4 px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-200">
                    Book Appointment
                </a>
            </div>

            <!-- Right Section (Image) -->
            <div class="flex justify-center items-center animate__animated animate__fadeIn animate__delay-3s">
                <img src="Image/Car3.jpg" alt="Car Services" class="rounded-lg shadow-lg max-w-full h-auto">
            </div>
        </div>
    </div>
</section>

<section class="bg-gray-100 py-12">
    <div class="container mx-auto p-6">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Left Section (Image) -->
            <div class="flex justify-center items-center animate__animated animate__fadeIn animate__delay-3s">
                <img src="Image/Acc.png" alt="Car Accessories" class="rounded-lg shadow-lg max-w-full h-auto">
            </div>

            <!-- Right Section (Text + Button) -->
            <div class="flex flex-col justify-center items-start text-gray-800 space-y-4">
                <h2 class="text-3xl font-semibold animate__animated animate__fadeIn">Premium Car Accessories</h2>
                <p class="text-lg animate__animated animate__fadeIn animate__delay-1s">
                    Enhance your vehicle’s style and performance with our top-quality accessories. From interior upgrades 
                    to performance enhancers, we’ve got everything you need in one place.
                </p>
                <ul class="space-y-2 animate__animated animate__fadeIn animate__delay-2s">
                    <li>LED Headlights & Tail Lamps</li>
                    <li>Floor Mats & Seat Covers</li>
                    <li>Car Cleaning Kits</li>
                    <li>Mobile Holders & Chargers</li>
                    <li>Steering Wheel Covers</li>
                </ul>
                <!-- Shop Accessories Button -->
                <a href="view_inventory.php" class="mt-4 px-6 py-3 bg-blue-500 text-white font-semibold rounded-lg shadow-md hover:bg-blue-700 transition duration-200">
                    Shop Accessories
                </a>
            </div>
        </div>
    </div>
</section>




    <!-- Existing Sections Remain Unchanged -->

    <!-- New Car Accessories Section -->
    <section class="bg-gray-100 py-12">
    <div class="container mx-auto px-6 text-center">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Car Accessories for Sale</h2>
        <p class="text-gray-600 mb-8">Upgrade your vehicle with our high-quality car accessories. Check out our latest products below!</p>

        <div class="grid md:grid-cols-3 gap-8">
            <?php
            require 'dbconnection.php';
            $products = $conn->query("SELECT * FROM inventory ORDER BY CreatedAt DESC LIMIT 6");
            while ($row = $products->fetch_assoc()):
            ?>
            <div class="bg-white shadow-lg rounded-lg p-6 text-center">
                <img src="uploads/products/<?= htmlspecialchars($row['ProductImage']) ?>" alt="Product Image"
                     class="w-full h-40 object-cover rounded-md mb-4">
                <h3 class="text-xl font-semibold text-gray-800"><?= htmlspecialchars($row['ProductName']) ?></h3>
                <p class="mt-2 text-gray-600">$<?= number_format($row['Price'], 2) ?></p>
                <a href="details.php?id=<?= $row['ProductID'] ?>" 
                   class="mt-4 inline-block px-6 py-2 bg-blue-500 text-white font-semibold rounded-lg hover:bg-blue-700">
                   View
                </a>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
</section>

    



<!-- Google Map Section -->
<section class="bg-white py-12">
  <div class="container mx-auto px-6">
    <div class="text-center mb-8">
      <h2 class="text-3xl font-bold text-gray-800">Find Us on the Map</h2>
      <p class="mt-4 text-gray-600">Visit our store at your convenience. Here's our location:</p>
    </div>
    <div class="relative">
      <!-- Google Map Embed -->
      <iframe 
        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3818.734640602582!2d96.19272277456115!3d16.839515383957185!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x30c193dcdbbb7fa9%3A0xe609d01dd95d5276!2sCar%20Workshop!5e0!3m2!1sen!2smm!4v1737105303372!5m2!1sen!2smm" 
        width="100%" 
        height="450" 
        style="border:0;" 
        allowfullscreen="" 
        loading="lazy" 
        referrerpolicy="no-referrer-when-downgrade">
      </iframe>
    </div>
  </div>
</section>

<!-- left rignt image and text section -->
<script>
    // Example: Trigger animation on scroll
    document.addEventListener('DOMContentLoaded', () => {
        const elements = document.querySelectorAll('.animate__animated');
        
        window.addEventListener('scroll', () => {
            elements.forEach(element => {
                const position = element.getBoundingClientRect().top;
                if (position < window.innerHeight) {
                    element.classList.add('animate__fadeIn');
                }
            });
        });
    });
</script>

</body>
<?php include('footer.php'); ?>
</html>
