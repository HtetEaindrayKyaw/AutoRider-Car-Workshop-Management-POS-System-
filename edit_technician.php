<?php
require 'dbconnection.php';
if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) {
  http_response_code(401);
  echo "Unauthorized";
  exit();
}

$technicianID = $_GET['id'] ?? '';
if (!$technicianID) {
  http_response_code(400);
  echo "Technician ID is required.";
  exit();
}

$stmt = $conn->prepare("SELECT * FROM technician WHERE TechnicianID = ? LIMIT 1");
$stmt->bind_param("s", $technicianID);
$stmt->execute();
$result = $stmt->get_result();
$technician = $result->fetch_assoc();

if (!$technician) {
  http_response_code(404);
  echo "Technician not found.";
  exit();
}
?>

<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <script src="https://cdn.tailwindcss.com"></script>
  <title>Edit technician</title>
</head>
<body>
  <div class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
    <div class="bg-white p-6 rounded-xl w-full max-w-xl shadow-lg relative">
      <h2 class="text-xl font-bold mb-4">Edit Technician</h2>
      <form method="POST" action="update_technician.php">

        <input type="hidden" name="TechnicianID" value="<?php echo htmlspecialchars($technician['TechnicianID']); ?>">

        <div class="grid grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium">First Name</label>
            <input type="text" name="FirstName" value="<?php echo htmlspecialchars($technician['FirstName']); ?>" class="w-full border rounded px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium">Last Name</label>
            <input type="text" name="LastName" value="<?php echo htmlspecialchars($technician['LastName']); ?>" class="w-full border rounded px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium">Email</label>
            <input type="email" name="Email" value="<?php echo htmlspecialchars($technician['Email']); ?>" class="w-full border rounded px-3 py-2">
          </div>
          <div>
            <label class="block text-sm font-medium">Phone</label>
            <input type="text" name="PhoneNumber" value="<?php echo htmlspecialchars($technician['PhoneNumber']); ?>" class="w-full border rounded px-3 py-2">
          </div>
          <div class="col-span-2">
            <label class="block text-sm font-medium">Specialization</label>
            <input type="text" name="Specialization" value="<?php echo htmlspecialchars($technician['Specialization']); ?>" class="w-full border rounded px-3 py-2">
          </div>
        </div>

        <div class="mt-6 flex justify-end space-x-2">
          <a href="manage_technician.php" class="bg-gray-300 px-4 py-2 rounded hover:bg-gray-400 inline-block text-center">Cancel</a>
          <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Update</button>
        </div>
      </form>
      <button onclick="closeModal()" class="absolute top-2 right-2 text-gray-500 hover:text-red-500 text-lg">&times;</button>
    </div>
  </div>

  <script>
    function closeModal() {
      document.getElementById('modalContainer').innerHTML = '';
      document.getElementById('modalContainer').classList.add('hidden');
    }

    document.getElementById('editTechnicianForm').addEventListener('submit', async function(e) {
      e.preventDefault();
      const formData = new FormData(this);

      const response = await fetch('update_technician.php', {
        method: 'POST',
        body: formData
      });

      const result = await response.text();
      alert(result);
      closeModal();
      location.reload();
    });
  </script>
</body>
</html>
