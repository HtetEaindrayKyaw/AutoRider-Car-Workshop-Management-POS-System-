<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

$success = $error = "";

// Handle DELETE
if (isset($_GET['delete'])) {
    $id = trim($_GET['delete']);
    $stmt = $conn->prepare("DELETE FROM service WHERE ServiceID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->close();
    header("Location: add_service.php");
    exit();
}

// Handle UPDATE
if (isset($_POST['update_service'])) {
    $id = trim($_POST['ServiceID']);
    $name = trim($_POST['service_name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']);

    if ($name && $price && $duration) {
        $stmt = $conn->prepare("UPDATE service SET ServiceName=?, Description=?, Price=?, EstimatedDuration=? WHERE ServiceID=?");
        $stmt->bind_param("ssdss", $name, $desc, $price, $duration, $id);
        if ($stmt->execute()) {
            $success = "Service updated successfully.";
        } else {
            $error = "Failed to update service: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
}

// Handle ADD
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['add_service'])) {
    $res = $conn->query("SELECT MAX(AutoID) AS max_id FROM service");
    $nextId = $res->fetch_assoc()['max_id'] + 1;
    $serviceID = 'Ser_' . str_pad($nextId, 4, '0', STR_PAD_LEFT);

    $name = trim($_POST['service_name']);
    $desc = trim($_POST['description']);
    $price = floatval($_POST['price']);
    $duration = intval($_POST['duration']);

    if ($name && $price && $duration) {
        $stmt = $conn->prepare("INSERT INTO service (ServiceID, ServiceName, Description, Price, EstimatedDuration) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssdi", $serviceID, $name, $desc, $price, $duration);

        if ($stmt->execute()) {
            $success = "Service added successfully.";
        } else {
            $error = "Failed to add service: " . $stmt->error;
        }
        $stmt->close();
    } else {
        $error = "Please fill in all required fields.";
    }
}

// Fetch existing services
$services = [];
$result = $conn->query("SELECT * FROM service");
while ($row = $result->fetch_assoc()) {
    $services[] = $row;
}

// If editing, fetch service info
$edit_service = null;
if (isset($_GET['edit'])) {
    $id = trim($_GET['edit']);
    $stmt = $conn->prepare("SELECT * FROM service WHERE ServiceID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $edit_service = $result->fetch_assoc();
    $stmt->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add New Service</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
<div class="flex min-h-screen">
    <?php include('admin_nav.php'); ?>

    <main class="flex-1 p-6">
        <div class="max-w-3xl mx-auto">
           <div class="bg-white shadow rounded-lg p-6">
  <h2 class="text-xl font-semibold mb-4">
    <?= $edit_service ? 'Edit Service' : 'Add New Service' ?>
  </h2>

  <?php if ($success): ?>
    <div class="mb-4 p-4 bg-green-100 text-green-800 rounded"> <?= $success ?> </div>
  <?php elseif ($error): ?>
    <div class="mb-4 p-4 bg-red-100 text-red-800 rounded"> <?= $error ?> </div>
  <?php endif; ?>

  <form method="POST" action="" class="space-y-4">
    <?php if ($edit_service): ?>
      <input type="hidden" name="ServiceID" value="<?= htmlspecialchars($edit_service['ServiceID']) ?>">
    <?php endif; ?>
    <div>
      <label for="service_name" class="block font-medium">Service Name</label>
      <input type="text" id="service_name" name="service_name" class="w-full border rounded p-2" required value="<?= $edit_service ? htmlspecialchars($edit_service['ServiceName']) : '' ?>">
    </div>
    <div>
      <label for="description" class="block font-medium">Description</label>
      <textarea id="description" name="description" rows="3" class="w-full border rounded p-2"><?= $edit_service ? htmlspecialchars($edit_service['Description']) : '' ?></textarea>
    </div>
    <div>
      <label for="price" class="block font-medium">Price ($)</label>
      <input type="number" step="0.01" id="price" name="price" class="w-full border rounded p-2" required value="<?= $edit_service ? htmlspecialchars($edit_service['Price']) : '' ?>">
    </div>
    <div>
      <label for="duration" class="block font-medium">Estimated Duration (minutes)</label>
      <input type="number" id="duration" name="duration" class="w-full border rounded p-2" required value="<?= $edit_service ? htmlspecialchars($edit_service['EstimatedDuration']) : '' ?>">
    </div>
    <button type="submit" name="<?= $edit_service ? 'update_service' : 'add_service' ?>" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
      <?= $edit_service ? 'Update Service' : 'Add Service' ?>
    </button>
  </form>
</div>

            <div class="mt-6 mb-4">
               <h3 class="text-lg font-semibold mb-4">Filter Services</h3>
                <input type="text" id="live-filter" placeholder="Filter by service name..." class="w-full border p-2 rounded"/>
            </div>

            <?php if (!empty($services)): ?>
                <div class="mt-4 bg-white shadow rounded-lg p-6">
                    <h3 class="text-lg font-semibold mb-4">Existing Services</h3>
                    <div class="overflow-x-auto">
                        <table class="min-w-full table-auto border" id="services-table">
                            <thead class="bg-gray-200">
                                <tr>
                                    <th class="px-4 py-2 border">#</th>
                                    <th class="px-4 py-2 border">Name</th>
                                    <th class="px-4 py-2 border">Description</th>
                                    <th class="px-4 py-2 border">Price ($)</th>
                                    <th class="px-4 py-2 border">Duration (min)</th>
                                    <th class="px-4 py-2 border">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($services as $index => $service): ?>
                                    <tr class="border-t">
                                        <td class="px-4 py-2 border"> <?= $index + 1 ?> </td>
                                        <td class="px-4 py-2 border service-name"> <?= htmlspecialchars($service['ServiceName']) ?> </td>
                                        <td class="px-4 py-2 border"> <?= htmlspecialchars($service['Description']) ?> </td>
                                        <td class="px-4 py-2 border"> <?= number_format($service['Price'], 2) ?> </td>
                                        <td class="px-4 py-2 border"> <?= $service['EstimatedDuration'] ?> </td>
                                         <td class="px-4 py-2 border text-center">
            <a href="?edit=<?php echo $service['ServiceID']; ?>" class="text-blue-600 hover:underline">Edit</a> |
            <a href="?delete=<?php echo $service['ServiceID']; ?>" class="text-red-600 hover:underline" onclick="return confirm('Delete this service?')">Delete</a>
        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            <?php endif; ?>
        </div>
    </main>
</div>
<script>
    const filterInput = document.getElementById('live-filter');
    filterInput.addEventListener('keyup', function() {
        const filterValue = this.value.toLowerCase();
        const rows = document.querySelectorAll('#services-table tbody tr');
        rows.forEach(row => {
            const name = row.querySelector('.service-name').textContent.toLowerCase();
            row.style.display = name.includes(filterValue) ? '' : 'none';
        });
    });
</script>
</body>
</html>
