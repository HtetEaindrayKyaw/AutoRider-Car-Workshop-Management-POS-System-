<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Car Workshop Services | Your Car Care Partner</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body>

<?php include('nav.php'); ?>

<!-- Hero Section -->
<section class="bg-cover min-h-[60vh] bg-fixed text-white py-20 flex justify-center items-center text-center" style="background-image: url('Image/Ser3.jpg');">
  <div>
    <h1 class="text-4xl font-semibold">Reliable and Professional Car Services</h1>
    <p class="mt-4 text-xl">We take care of your car, so you can drive with confidence.</p>
  </div>
</section>

<!-- Services Section -->
<section id="services" class="container mx-auto py-20 px-4">
  <h2 class="text-3xl font-semibold text-center mb-12">Our Services</h2>
  <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
<!-- Service Card -->
<div class="relative">
  <div 
    class="bg-white p-6 rounded-lg shadow-lg cursor-pointer hover:bg-green-100 transition duration-300 ease-in-out"
    onmouseenter="showPopup()" 
  >
    <i class="fas fa-tools text-4xl mb-4 mx-auto text-blue-500"></i>
    <h3 class="text-xl font-semibold text-center">General Maintenance</h3>
    <p class="text-center text-gray-600">From oil changes to tire rotations, we keep your car running smooth</p>
  </div>
</div>

<!-- Standard Modal Popup -->
<div 
  id="serviceModal"
  class="fixed inset-0 z-50 hidden items-center justify-center"
  onmouseleave="hidePopup()"
>
  <!-- Background Overlay -->
  <div class="absolute inset-0 bg-black bg-opacity-50 backdrop-blur-sm"></div>

  <!-- Modal Box -->
  <div class="relative z-10 bg-white w-full max-w-3xl p-8 rounded-xl shadow-xl border border-gray-300">
    <!-- Close Button -->
    <button onclick="hidePopup()" class="absolute top-3 right-4 text-gray-400 hover:text-black text-2xl font-bold">&times;</button>

    <!-- Modal Title -->
    <h2 class="text-2xl font-bold text-gray-800 mb-4">General Maintenance</h2>

    <!-- Modal Content -->
    <p class="text-gray-700 text-base leading-relaxed">
      Our general maintenance service keeps your vehicle running at peak performance. 
      It includes oil changes, fluid top-ups, filter replacements, tire rotation, belt inspections, 
      and much more to ensure reliability, fuel efficiency, and safety.
    </p>

    <!-- Optional Button -->
    <div class="mt-6 flex justify-end">
      <button class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">
        Book This Service
      </button>
    </div>
  </div>
</div>

<script>
  function showPopup() {
    const modal = document.getElementById('serviceModal');
    modal.classList.remove('hidden');
    modal.classList.add('flex');
  }

  function hidePopup() {
    const modal = document.getElementById('serviceModal');
    modal.classList.add('hidden');
    modal.classList.remove('flex');
  }
</script>

    <!-- Service Cards -->
    <?php
    $services = [
      ['icon' => 'fas fa-tools', 'title' => 'General Maintenance', 'desc' => 'From oil changes to tire rotations, we keep your car running smooth.'],
      ['icon' => 'fas fa-car-crash', 'title' => 'Brake Service', 'desc' => 'Pads, rotors, and full inspections for reliable stopping power.'],
      ['icon' => 'fas fa-cogs', 'title' => 'Engine Diagnostics', 'desc' => 'Advanced tools to detect and prevent costly engine issues.'],
      ['icon' => 'fas fa-exchange-alt', 'title' => 'Transmission Repair', 'desc' => 'Diagnosis and repair of automatic and manual transmissions.'],
      ['icon' => 'fas fa-car', 'title' => 'Tire Replacement', 'desc' => 'We offer tire balancing, replacement, and seasonal changeovers.'],
      ['icon' => 'fas fa-car-battery', 'title' => 'Battery Replacement', 'desc' => 'Quick and reliable battery testing and replacement service.'],
      ['icon' => 'fas fa-fan', 'title' => 'AC & Climate Control', 'desc' => 'Restore your A/C and heat for maximum comfort year-round.'],
      ['icon' => 'fas fa-car-side', 'title' => 'Suspension & Steering', 'desc' => 'Shock absorbers, struts, and alignment for a smooth ride.'],
      ['icon' => 'fas fa-smog', 'title' => 'Exhaust System Repair', 'desc' => 'Fix noisy mufflers, catalytic converters, and emissions.'],
      ['icon' => 'fas fa-exclamation-triangle', 'title' => 'Check Engine Light', 'desc' => 'We scan and resolve engine warning lights quickly.'],
      ['icon' => 'fas fa-warehouse', 'title' => 'Fleet Maintenance', 'desc' => 'Trusted partner for small business & delivery fleet care.'],
      ['icon' => 'fas fa-truck', 'title' => 'Emergency Roadside Help', 'desc' => '24/7 towing and breakdown response when you need it.'],
    ];

    foreach ($services as $s) {
      echo '
      <div class="bg-white p-6 rounded-lg shadow-lg hover:bg-green-200 hover:shadow-xl transition-all duration-300 ease-in-out">
        <i class="' . $s['icon'] . ' text-4xl mb-4 mx-auto text-blue-500"></i>
        <h3 class="text-xl font-semibold mb-2 text-center">' . $s['title'] . '</h3>
        <p class="text-gray-600 text-center">' . $s['desc'] . '</p>
      </div>';
    }
    ?>
  </div>
</section>

<?php include('footer.php'); ?>

</body>
</html>
