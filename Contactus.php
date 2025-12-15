
<?php
require 'dbconnection.php'; // Your DB connection file

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Sanitize input
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $message = trim($_POST['message']);

    // Basic validation (server-side)
    if (!empty($name) && !empty($email) && !empty($message)) {
        $stmt = $conn->prepare("INSERT INTO contactmessages (name, email, message) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $name, $email, $message);

        if ($stmt->execute()) {
            // Redirect back with success message using query string
            header("Location: Contactus.php?status=success");
        } else {
            header("Location: Contactus.php?status=error");
        }

        $stmt->close();
    } else {
        header("Location: Contactus.php?status=empty");
    }
    exit();
}
?>






<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Contact Us</title>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script> <!-- For SweetAlert pop-ups -->
    <script src="https://cdn.jsdelivr.net/npm/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script> <!-- For Lottie animations -->
    <script src="https://cdn.jsdelivr.net/npm/animate.css@4.1.1/animate.min.css"></script>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.16/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>

    <?php include('nav.php');?>

<!-- Hero Section Based on Provided Image -->
<section class="bg-gray-100 py-20 relative">
  <div class="container mx-auto px-6 lg:px-20 flex flex-col-reverse lg:flex-row items-center justify-between">

    <!-- Left Content -->
    <div class="lg:w-1/2 text-center lg:text-left">
      <h1 class="text-4xl font-bold text-gray-800 mb-4">CONTACT US</h1>
      <p class="text-lg text-gray-600 mb-6">
        Have questions about your vehicle or need to schedule a repair? We’re here to help! Whether it's routine maintenance, diagnostics, or emergency assistance, our expert technicians are ready to assist you. Reach out today and let us get your car back on the road safely and efficiently.
      </p>
      <a href="#" class="inline-block bg-pink-600 text-white px-6 py-3 rounded-lg shadow hover:bg-pink-700 transition">READ MORE</a>
    </div>

    <!-- Right Image Only -->
    <div class="lg:w-1/2 relative">
      <div class="bg-white shadow-lg rounded-lg p-8 w-full max-w-md mx-auto relative">
        <img src="Image/Car.png" alt="Overlay Icon" class="absolute top-6 w-20 h-20 z-10">
        <img src="Image/Car.png" alt="Overlay Icon" class="absolute -right-2 bottom-6 w-20 h-20 z-10">
        <img src="Image/contact.jpg" alt="Contact Illustration" class="w-full h-auto mx-auto relative z-0">
      </div>
    </div>

  </div>
</section>


<!-- Contact Section -->
<section class="py-16">
    <div class="container mx-auto px-6">
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-12">
            
            <!-- Left Section (Form) -->
            <div class="bg-white p-8 rounded-lg shadow-md space-y-6 animate__animated animate__fadeIn">
                <p class="text-lg text-gray-600">We'd love to hear from you! Please fill out the form below.</p>

                <!-- Contact Form -->
                   <form id="contactForm" method="POST" action="Contactus.php" class="space-y-4">
                    <div>
                        <label for="name" class="block text-gray-700">Full Name</label>
                        <input type="text" id="name" name="name" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your Full Name">
                    </div>
                    <div>
                        <label for="email" class="block text-gray-700">Email Address</label>
                        <input type="email" id="email" name="email" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" placeholder="Your Email Address">
                    </div>
                    <div>
                        <label for="message" class="block text-gray-700">Message</label>
                        <textarea id="message" name="message" required class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" rows="4" placeholder="Your Message"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-blue-500 text-white py-3 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500">Send Message</button>
                </form>
            </div>

            <!-- Right Section (Map) -->
            <div class="bg-white p-8 rounded-lg shadow-md animate__animated animate__fadeIn">
                <h2 class="text-3xl font-semibold text-gray-800 mb-4">Our Location</h2>
                <!-- Embed Google Map -->
                <div class="aspect-w-16 aspect-h-9">
                    <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2337.024396670035!2d-73.935242!3d40.730610!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x89c2599b0e9f9b49%3A0x73e4ec43fbe9b3e9!2sNew+York!5e0!3m2!1sen!2sus!4v1644546735977!5m2!1sen!2sus" width="100%" height="350" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>
        </div>
    </div>
</section>


<section class="bg-gray-50 py-16">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-semibold text-center text-gray-800 mb-12 animate__animated animate__fadeIn">What Our Customers Say</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            
            <!-- Customer Review 1 -->
            <div class="bg-white p-6 rounded-lg shadow-lg space-y-4 animate__animated animate__fadeIn animate__delay-1s">
                <div class="flex items-center space-x-4">
                    <img src="Image/customer1.jpg" alt="Customer 1" class="w-16 h-16 rounded-full object-cover">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">John Doe</h3>
                        <p class="text-sm text-gray-500">Verified Customer</p>
                    </div>
                </div>
                <p class="text-gray-600">"I had a fantastic experience with the car service team. They were professional, efficient, and took great care of my vehicle. Highly recommend!"</p>
            </div>

            <!-- Customer Review 2 -->
            <div class="bg-white p-6 rounded-lg shadow-lg space-y-4 animate__animated animate__fadeIn animate__delay-2s">
                <div class="flex items-center space-x-4">
                    <img src="Image/customer2.jpg" alt="Customer 2" class="w-16 h-16 rounded-full object-cover">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">Jane Smith</h3>
                        <p class="text-sm text-gray-500">Verified Customer</p>
                    </div>
                </div>
                <p class="text-gray-600">"Amazing service! They were quick to fix my car and got it running like new again. I'll definitely be coming back for future maintenance."</p>
            </div>

            <!-- Customer Review 3 -->
            <div class="bg-white p-6 rounded-lg shadow-lg space-y-4 animate__animated animate__fadeIn animate__delay-3s">
                <div class="flex items-center space-x-4">
                    <img src="Image/customer3.jpg" alt="Customer 3" class="w-16 h-16 rounded-full object-cover">
                    <div>
                        <h3 class="text-xl font-semibold text-gray-800">Michael Brown</h3>
                        <p class="text-sm text-gray-500">Verified Customer</p>
                    </div>
                </div>
                <p class="text-gray-600">"The customer service was outstanding! They kept me updated throughout the entire process and my car is running smoother than ever."</p>
            </div>

        </div>
    </div>
</section>


<script>
<?php if (isset($_GET['status'])): ?>
    <?php if ($_GET['status'] === 'success'): ?>
        Swal.fire({
            icon: 'success',
            title: 'Message Sent!',
            text: 'Thank you for contacting us. We will get back to you soon.',
        });
    <?php elseif ($_GET['status'] === 'error'): ?>
        Swal.fire({
            icon: 'error',
            title: 'Something went wrong!',
            text: 'Please try again later.',
        });
    <?php elseif ($_GET['status'] === 'empty'): ?>
        Swal.fire({
            icon: 'warning',
            title: 'Missing fields!',
            text: 'Please fill out all the fields.',
        });
    <?php endif; ?>
<?php endif; ?>
</script>
</body>
<?php include('footer.php'); ?>
</html>
