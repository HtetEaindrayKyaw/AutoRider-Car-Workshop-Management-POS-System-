<?php
/**
 * footer.php - Global footer layout for reuse
 */
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Navbar</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />
</head>

<body>

</body>

<div class="bg-[#1B4F82] text-white mt-8 p-6">
  <div class="max-w-7xl mx-auto flex flex-col md:flex-row justify-between items-center gap-4">
    <div>
      <h3 class="text-2xl font-bold">Try AUTO REPAIR today.</h3>
      <p class="text-sm text-white mt-1">Free trial • No credit card • Customer service in days</p>
    </div>
    <div class="flex gap-4">
      <a href="Cus_login.php" class="bg-white text-blue-600 px-4 py-2 rounded font-medium hover:bg-gray-100 transition">Sign Up Free</a>
      <a href="Contactus.php" class="border border-white text-white px-4 py-2 rounded font-medium hover:bg-white hover:text-blue-600 transition">Contact Sales</a>
    </div>
  </div>

<!-- Footer -->
<footer class="bg-[#050617] text-white pt-16 pb-12 font-sans mt-6">

  <div class="max-w-7xl mx-auto px-6">
    <div class="grid md:grid-cols-6 sm:grid-cols-3 grid-cols-2 gap-12 text-sm">
      <div>
        <h4 class="text-blue-400 font-bold uppercase mb-4">Get Started</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="appointment.php" class="hover:text-white">Book Appointment</a></li>
          <li><a href="#" class="hover:text-white">Browse Services</a></li>
          <li><a href="#" class="hover:text-white">New Customer Guide</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-blue-400 font-bold uppercase mb-4">Resources</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-white">User Manual</a></li>
          <li><a href="#" class="hover:text-white">FAQs</a></li>
          <li><a href="#" class="hover:text-white">Support Center</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-blue-400 font-bold uppercase mb-4">Pricing</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-white">Service Rates</a></li>
          <li><a href="#" class="hover:text-white">Membership Plans</a></li>
          <li><a href="#" class="hover:text-white">Special Offers</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-blue-400 font-bold uppercase mb-4">Services</h4>
        <ul class="space-y-2 text-gray-400">
            <li><a href="#" class="hover:text-white">Diagnostics</a></li>
            <li><a href="#" class="hover:text-white">Engine Repair</a></li>
            <li><a href="#" class="hover:text-white">Brake Service</a></li>
        </ul>

      </div>
      <div>
        <h4 class="text-blue-400 font-bold uppercase mb-4">Company</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-white">About Us</a></li>
          <li><a href="#" class="hover:text-white">Team</a></li>
          <li><a href="#" class="hover:text-white">Careers</a></li>
        </ul>
      </div>
      <div>
        <h4 class="text-blue-400 font-bold uppercase mb-4">Social</h4>
        <ul class="space-y-2 text-gray-400">
          <li><a href="#" class="hover:text-white">Instagram</a></li>
          <li><a href="#" class="hover:text-white">Facebook</a></li>
          <li><a href="#" class="hover:text-white">LinkedIn</a></li>
        </ul>
      </div>
    </div>
    <div class="mt-12 text-center text-gray-500 text-xs border-t border-gray-800 pt-6">
      &copy; <?= date('Y') ?> AUTO REPAIR. All rights reserved.
    </div>
</footer>
</div>

</html>


