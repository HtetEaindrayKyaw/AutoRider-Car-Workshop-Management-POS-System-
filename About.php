<?php
require 'dbconnection.php';

$staff = $conn->query("SELECT * FROM users WHERE Role = 'Technician' LIMIT 3")->fetch_all(MYSQLI_ASSOC);
$managers = $conn->query("SELECT * FROM users WHERE Role = 'Manager' LIMIT 2")->fetch_all(MYSQLI_ASSOC);
$team = array_merge($staff, $managers);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>About Us</title>
  <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.16/dist/tailwind.min.css" rel="stylesheet">
</head>
<body>

<?php include('nav.php'); ?>

<!-- Hero Section -->
<section class="bg-sky-100 py-16">
  <div class="container mx-auto px-6 flex flex-col md:flex-row items-center gap-12">
    <div class="md:w-1/2">
      <img src="Image/About.png" alt="About Illustration" class="w-full max-w-md mx-auto">
    </div>
    <div class="md:w-1/2 text-center md:text-left">
      <h2 class="text-4xl font-bold mb-4">About Us</h2>
      <p class="text-lg mb-6">
        Learn more about our journey, values, and the passionate team behind our services.
      </p>
      <h3 class="text-2xl font-semibold mb-2">Who we are</h3>
      <p class="text-md">
        We are a team of dedicated professionals committed to providing exceptional service. Our goal is to simplify your experience and deliver the best results.
      </p>
    </div>
  </div>
</section>

<!-- Company Introduction -->
<section class="bg-white py-16">
  <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
    <img src="Image/Ser3.jpg" alt="Company Introduction" class="rounded-lg shadow-xl w-full">
    <div>
      <h3 class="text-3xl font-bold mb-4">Our Story</h3>
      <p class="text-lg">
        Founded in 2015, our company has been providing top-quality car services with a mission to ensure customer satisfaction. We began as a small team with a big vision and continue to grow and serve across the country.
      </p>
    </div>
  </div>
</section>

<!-- Mission and Vision -->
<section class="bg-gray-50 py-16">
  <div class="container mx-auto px-6 grid grid-cols-1 md:grid-cols-2 gap-12">
    <div>
      <h3 class="text-3xl font-bold mb-4">Our Mission</h3>
      <p class="text-lg">
        Our mission is to provide top-notch car maintenance and repair services with a focus on customer safety and satisfaction.
      </p>
    </div>
    <div>
      <h3 class="text-3xl font-bold mb-4">Our Vision</h3>
      <p class="text-lg">
        We envision reliable, fast, and accessible service for every car owner. Building trust and long-term relationships is our ultimate goal.
      </p>
    </div>
  </div>
</section>

<!-- Team Section -->
<section class="bg-white py-16">
  <div class="container mx-auto px-6 text-center">
    <h3 class="text-3xl font-bold mb-12">Meet Our Team</h3>
    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-12">
      <?php foreach ($team as $member): ?>
        <?php
          $profileImage = !empty($member['ProfileImage'])
            ? "uploads/admin_profiles/" . htmlspecialchars($member['ProfileImage'])
            : "uploads/admin_profiles/default.jpg";
        ?>
        <div class="flex flex-col items-center">
          <img src="<?= $profileImage ?>" alt="Profile" class="rounded-full w-40 h-40 mb-4 shadow-md object-cover">
          <h4 class="text-xl font-semibold mb-1"><?= htmlspecialchars($member['FirstName'] . ' ' . $member['LastName']) ?></h4>
          <p class="text-gray-600"><?= htmlspecialchars($member['Role']) ?></p>
        </div>
      <?php endforeach; ?>
    </div>
  </div>
</section>
</body>
<?php include('footer.php'); ?>
</html>