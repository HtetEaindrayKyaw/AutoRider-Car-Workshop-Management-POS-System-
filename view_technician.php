<?php
require 'dbconnection.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: adminlogin.php");
  exit();
}

$technicianID = $_GET['id'] ?? '';
if (!$technicianID) {
  echo "Invalid technician ID";
  exit();
}

$stmt = $conn->prepare("SELECT * FROM technician WHERE TechnicianID = ? LIMIT 1");
$stmt->bind_param("s", $technicianID);
$stmt->execute();
$result = $stmt->get_result();
$technician = $result->fetch_assoc();

if (!$technician) {
  echo "Technician not found.";
  exit();
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>View Technician</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
  <div class="max-w-2xl mx-auto mt-10 bg-white shadow-md p-6 rounded-lg">
    <h2 class="text-2xl font-bold mb-4">Technician Details</h2>
    <div class="grid grid-cols-2 gap-4">
      <div><strong>ID:</strong> <?php echo htmlspecialchars($technician['TechnicianID']); ?></div>
      <div><strong>Name:</strong> <?php echo htmlspecialchars($technician['FirstName'] . ' ' . $technician['LastName']); ?></div>
      <div><strong>Email:</strong> <?php echo htmlspecialchars($technician['Email']); ?></div>
      <div><strong>Phone:</strong> <?php echo htmlspecialchars($technician['PhoneNumber']); ?></div>
      <div><strong>Specialization:</strong> <?php echo htmlspecialchars($technician['Specialization']); ?></div>
      <div><strong>Status:</strong>
        <span class="inline-block px-3 py-1 rounded-full text-sm <?php echo $technician['AvailabilityStatus'] === 'Available' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'; ?>">
          <?php echo $technician['AvailabilityStatus']; ?>
        </span>
      </div>
    </div>
    <div class="mt-6">
      <a href="manage_technician.php" class="text-blue-600 hover:underline">&larr; Back to Technician List</a>
    </div>
  </div>
</body>
</html>
