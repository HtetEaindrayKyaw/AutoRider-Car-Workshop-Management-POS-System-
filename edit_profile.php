<?php
// edit_profile.php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

$customerID = $_SESSION['customer_id'];

// Fetch current data
$stmt = $conn->prepare("SELECT * FROM customer WHERE CustomerID = ? LIMIT 1");
$stmt->bind_param("s", $customerID);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();

// Update on POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $firstName = trim($_POST['FirstName'] ?? '');
    $lastName = trim($_POST['LastName'] ?? '');
    $phone = trim($_POST['PhoneNumber'] ?? '');
    $address = trim($_POST['Address'] ?? '');

    // Handle optional image upload
    $profileImage = $customer['profile_Image'];
    if (!empty($_FILES['ProfileImage']['name'])) {
        $fileName = basename($_FILES['ProfileImage']['name']);
        $targetDir = "uploads/customers/";
        $targetPath = $targetDir . uniqid() . "_" . $fileName;
        move_uploaded_file($_FILES['ProfileImage']['tmp_name'], $targetPath);
        $profileImage = $targetPath;
    }

    $update = $conn->prepare("UPDATE customer SET FirstName=?, LastName=?, PhoneNumber=?, Address=?, profile_Image=? WHERE CustomerID=?");
    $update->bind_param("ssssss", $firstName, $lastName, $phone, $address, $profileImage, $customerID);
    $update->execute();

    header("Location: edit_profile.php?updated=1");
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Edit Profile</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <?php include 'nav.php'; ?>


  <div class="max-w-2xl mx-auto bg-white shadow-md rounded-lg mt-10 p-6">
    <h2 class="text-2xl font-semibold text-gray-700 mb-6">Edit Profile</h2>
    <form method="POST" enctype="multipart/form-data" class="space-y-5">
      <div>
        <label class="block text-sm font-medium text-gray-700">Email (read-only)</label>
        <input type="email" value="<?= htmlspecialchars($customer['Email']) ?>" disabled class="w-full px-4 py-2 border rounded bg-gray-100 cursor-not-allowed">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">First Name</label>
        <input type="text" name="FirstName" value="<?= htmlspecialchars($customer['FirstName']) ?>" class="w-full px-4 py-2 border rounded">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Last Name</label>
        <input type="text" name="LastName" value="<?= htmlspecialchars($customer['LastName']) ?>" class="w-full px-4 py-2 border rounded">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Phone Number</label>
        <input type="text" name="PhoneNumber" value="<?= htmlspecialchars($customer['PhoneNumber']) ?>" class="w-full px-4 py-2 border rounded">
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Address</label>
        <textarea name="Address" class="w-full px-4 py-2 border rounded"><?= htmlspecialchars($customer['Address']) ?></textarea>
      </div>
      <div>
        <label class="block text-sm font-medium text-gray-700">Profile Image</label>
        <?php if (!empty($customer['profile_Image'])): ?>
          <img src="<?= htmlspecialchars($customer['profile_Image']) ?>" alt="Profile Image" class="w-24 h-24 rounded-full object-cover mb-2">
        <?php endif; ?>
        <input type="file" name="ProfileImage" accept="image/*" class="block w-full text-sm text-gray-500">
      </div>
      <div class="pt-4">
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Update Profile</button>
      </div>
    </form>
  </div>

  <?php if (isset($_GET['updated'])): ?>
<!-- Overlay -->
<div id="successModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
  <!-- Modal box -->
  <div class="bg-white rounded-lg shadow-lg max-w-md w-full p-6 text-center relative">
    <h2 class="text-xl font-semibold text-green-700 mb-2">Profile Updated!</h2>
    <p class="text-gray-600">You must log out and log in again to see updated session data.</p>

    <div class="mt-5 flex justify-center gap-4">
      <button onclick="document.getElementById('successModal').remove()" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">OK</button>
      <a href="Cus_login.php" class="bg-gray-200 text-gray-700 px-4 py-2 rounded hover:bg-gray-300">Login</a>
    </div>
  </div>
</div>

<!-- Close modal when clicking outside -->
<script>
  window.addEventListener('click', function(e) {
    const modal = document.getElementById('successModal');
    if (e.target === modal) modal.remove();
  });
</script>
<?php endif; ?>


  <?php include 'footer.php'; ?>
</body>
</html>