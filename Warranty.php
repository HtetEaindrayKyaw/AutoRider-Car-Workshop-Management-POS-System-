<!DOCTYPE html>
<html>
<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title></title>
	 <script src="https://cdn.tailwindcss.com"></script>
</head>
<body>

	<?php include('nav.php');?>

<section class="bg-blue-100 py-16">
    <div class="container mx-auto px-6">
        <!-- Warranty Page Header -->
        <div class="text-center mb-12">
            <h2 class="text-4xl font-semibold text-black">Our Car Warranty Services</h2>
            <p class="text-lg text-gray-700 mt-4">
                We offer comprehensive warranty services for a wide range of car parts and accessories, ensuring your car stays in excellent condition.
            </p>
        </div>

        <!-- Warranty Car Items Section -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-12 mb-16">
            <!-- Item 1: Car Battery -->
            <div class="flex flex-col items-center bg-white rounded-lg shadow-xl p-6">
                <img src="Image/battery.jpg" alt="Car Battery" class="rounded-lg w-full h-48 object-cover mb-4">
                <h3 class="text-2xl font-semibold text-black mb-2">Car Battery</h3>
                <p class="text-lg text-gray-700 mb-4">
                    Our car batteries come with a 3-year warranty, ensuring reliable power for your vehicle's performance.
                </p>
                <a href="/warranty-details" class="text-blue-600 hover:text-blue-800">Learn More</a>
            </div>

            <!-- Item 2: Brake Pads -->
            <div class="flex flex-col items-center bg-white rounded-lg shadow-xl p-6">
                <img src="Image/break.jpg" alt="Brake Pads" class="rounded-lg w-full h-48 object-cover mb-4">
                <h3 class="text-2xl font-semibold text-black mb-2">Brake Pads</h3>
                <p class="text-lg text-gray-700 mb-4">
                    Our brake pads are covered by a 2-year warranty, ensuring your vehicle stops safely and efficiently.
                </p>
                <a href="/warranty-details" class="text-blue-600 hover:text-blue-800">Learn More</a>
            </div>

            <!-- Item 3: Shock Absorbers -->
            <div class="flex flex-col items-center bg-white rounded-lg shadow-xl p-6">
                <img src="Image/Shock.jpg" alt="Shock Absorbers" class="rounded-lg w-full h-48 object-cover mb-4">
                <h3 class="text-2xl font-semibold text-black mb-2">Shock Absorbers</h3>
                <p class="text-lg text-gray-700 mb-4">
                    Our shock absorbers come with a 3-year warranty, providing optimal comfort and performance while driving.
                </p>
                <a href="/warranty-details" class="text-blue-600 hover:text-blue-800">Learn More</a>
            </div>

            <!-- Item 4: Car Tires -->
            <div class="flex flex-col items-center bg-white rounded-lg shadow-xl p-6">
                <img src="Image/tire.jpg" alt="Car Tires" class="rounded-lg w-full h-48 object-cover mb-4">
                <h3 class="text-2xl font-semibold text-black mb-2">Car Tires</h3>
                <p class="text-lg text-gray-700 mb-4">
                    Our car tires are backed by a 4-year warranty, offering you a smooth and safe driving experience.
                </p>
                <a href="/warranty-details" class="text-blue-600 hover:text-blue-800">Learn More</a>
            </div>

            <!-- Item 5: Car Alternator -->
            <div class="flex flex-col items-center bg-white rounded-lg shadow-xl p-6">
                <img src="Image/Alternator.jpg" alt="Car Alternator" class="rounded-lg w-full h-48 object-cover mb-4">
                <h3 class="text-2xl font-semibold text-black mb-2">Car Alternator</h3>
                <p class="text-lg text-gray-700 mb-4">
                    Our car alternators are covered by a 3-year warranty, ensuring reliable electrical performance.
                </p>
                <a href="/warranty-details" class="text-blue-600 hover:text-blue-800">Learn More</a>
            </div>

            <!-- Item 6: Car Air Filter -->
            <div class="flex flex-col items-center bg-white rounded-lg shadow-xl p-6">
                <img src="Image/AirFilter.jpg" alt="Car Air Filter" class="rounded-lg w-full h-48 object-cover mb-4">
                <h3 class="text-2xl font-semibold text-black mb-2">Car Air Filter</h3>
                <p class="text-lg text-gray-700 mb-4">
                    Our car air filters come with a 2-year warranty, improving air quality and engine efficiency.
                </p>
                <a href="/warranty-details" class="text-blue-600 hover:text-blue-800">Learn More</a>
            </div>
        </div>

        <!-- Call to Action -->
        <div class="text-center mt-12">
            <h3 class="text-2xl font-semibold text-black mb-4">Have Questions About Our Warranty?</h3>
            <p class="text-lg text-gray-700 mb-6">
                If you have any questions or need more information about our warranty services, feel free to contact us.
            </p>
            <a href="/contact" class="px-8 py-3 bg-blue-600 text-white text-xl font-semibold rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                Contact Us
            </a>
        </div>
    </div>
</section>

</body>
</html>