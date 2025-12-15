<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Front Desk Staff') {
    header("Location: adminlogin.php");
    exit();
}


$admin_name = $_SESSION['admin_name'] ?? '';
$admin_email = $_SESSION['admin_email'] ?? '';
$admin_image = $_SESSION['admin_image'] ?? '';
$profile_letter = strtoupper(substr($admin_name, 0, 1));

// Search filters
$customerSearch = $_GET['customer_search'] ?? '';
$appointmentSearch = $_GET['appointment_search'] ?? '';

$customerSQL = "SELECT CustomerID, FirstName, LastName, Email, PhoneNumber, profile_Image FROM customer";
if (!empty($customerSearch)) {
    $escaped = $conn->real_escape_string($customerSearch);
    $customerSQL .= " WHERE FirstName LIKE '%$escaped%' OR LastName LIKE '%$escaped%' OR Email LIKE '%$escaped%'";
}
$customerSQL .= " ORDER BY CreatedAt DESC";
$customers = $conn->query($customerSQL);

$appointmentSQL = "SELECT 
    a.AppointmentID,
    CONCAT(c.FirstName, ' ', c.LastName) AS CustomerName,
    c.Email,
    c.PhoneNumber,
    c.profile_Image,
    a.AppointmentDate,
    a.AppointmentTime,
    a.Status,
    CONCAT(t.FirstName, ' ', t.LastName) AS TechnicianName,
    GROUP_CONCAT(s.ServiceName SEPARATOR ', ') AS Services
FROM appointment a
LEFT JOIN customer c ON a.CustomerID = c.CustomerID
LEFT JOIN technician t ON a.TechnicianID = t.TechnicianID
LEFT JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
LEFT JOIN service s ON sa.ServiceID = s.ServiceID";
if (!empty($appointmentSearch)) {
    $escapedApp = $conn->real_escape_string($appointmentSearch);
    $appointmentSQL .= " WHERE c.FirstName LIKE '%$escapedApp%' OR c.LastName LIKE '%$escapedApp%' OR c.Email LIKE '%$escapedApp%'";
}
$appointmentSQL .= " GROUP BY a.AppointmentID ORDER BY a.AppointmentDate DESC, a.AppointmentTime DESC";
$appointments = $conn->query($appointmentSQL);
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Front Desk Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="flex">
    <aside class="w-64 bg-white shadow-md h-screen p-4">
      <div class="border-b pb-4 mb-4">
        <div class="flex items-center space-x-4">
          <?php if ($admin_image && file_exists("uploads/admin_profiles/" . $admin_image)) { ?>
            <img src="uploads/admin_profiles/<?= htmlspecialchars($admin_image) ?>" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt="Profile">
          <?php } else { ?>
            <div class="w-10 h-10 rounded-full bg-white text-blue-700 flex items-center justify-center font-bold border-2">
              <?= $profile_letter ?>
            </div>
          <?php } ?>
          <div>
            <p class="font-semibold text-gray-800 text-sm"><?= htmlspecialchars($admin_name) ?></p>
            <p class="text-xs text-gray-500 truncate"><?= htmlspecialchars($admin_email) ?></p>
          </div>
        </div>
      </div>
      <a href="logout.php" class="block text-red-600 font-medium hover:underline">Logout</a>
    </aside>

    <main class="flex-1 p-6 space-y-10">
      <h1 class="text-3xl font-bold text-gray-800">Front Desk Dashboard</h1>

      <section class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Customer List</h2>

        <form method="GET" class="mb-4">
          <input type="text" name="customer_search" value="<?= htmlspecialchars($customerSearch) ?>" placeholder="Search customers..." class="border p-2 rounded w-full">
        </form>

        <table class="min-w-full table-auto border text-sm">
          <thead class="bg-blue-100 text-gray-700">
            <tr>
              <th class="px-4 py-2">Profile</th>
              <th class="px-4 py-2">Name</th>
              <th class="px-4 py-2">Email</th>
              <th class="px-4 py-2">Phone</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($c = $customers->fetch_assoc()): ?>
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2">
                <?php
                  $cimg = $c['profile_Image'];
                  $cpath = __DIR__ . "/uploads/profile_images/" . $cimg;
                ?>
                <?php if (!empty($cimg) && file_exists($cpath)): ?>
                  <img src="/Test_Tai/uploads/profile_images/<?= htmlspecialchars($cimg) ?>" class="w-10 h-10 rounded-full object-cover border" alt="Customer">
                <?php else: ?>
                  <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-white font-bold">
                    <?= strtoupper(substr($c['FirstName'], 0, 1)) ?>
                  </div>
                <?php endif; ?>
              </td>
              <td class="px-4 py-2"> <?= htmlspecialchars($c['FirstName'] . ' ' . $c['LastName']) ?> </td>
              <td class="px-4 py-2"> <?= htmlspecialchars($c['Email']) ?> </td>
              <td class="px-4 py-2"> <?= htmlspecialchars($c['PhoneNumber']) ?> </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </section>

      <section class="bg-white p-6 rounded shadow">
        <h2 class="text-xl font-semibold mb-4">Appointments</h2>

        <form method="GET" class="mb-4">
          <input type="text" name="appointment_search" value="<?= htmlspecialchars($appointmentSearch) ?>" placeholder="Search appointments..." class="border p-2 rounded w-full">
        </form>

        <table class="min-w-full table-auto border text-sm">
          <thead class="bg-sky-100 text-gray-700">
            <tr>
              <th class="px-4 py-2">Customer</th>
              <th class="px-4 py-2">Email</th>
              <th class="px-4 py-2">Phone</th>
              <th class="px-4 py-2">Date</th>
              <th class="px-4 py-2">Time</th>
              <th class="px-4 py-2">Services</th>
              <th class="px-4 py-2">Technician</th>
              <th class="px-4 py-2">Status</th>
              <th class="px-4 py-2">Actions</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($row = $appointments->fetch_assoc()): ?>
            <tr class="border-t hover:bg-gray-50">
              <td class="px-4 py-2 flex items-center gap-2">
                <?php
                  $profileImg = $row['profile_Image'];
                  $imgPath = __DIR__ . "/uploads/profile_images/" . $profileImg;
                ?>
                <?php if (!empty($profileImg) && file_exists($imgPath)): ?>
                  <img src="/Test_Tai/uploads/profile_images/<?= htmlspecialchars($profileImg) ?>" class="w-10 h-10 rounded-full object-cover border" alt="Customer Image">
                <?php else: ?>
                  <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-white font-bold text-sm">
                    <?= strtoupper(substr($row['CustomerName'], 0, 1)) ?>
                  </div>
                <?php endif; ?>
                <span><?= htmlspecialchars($row['CustomerName']) ?></span>
              </td>
              <td class="px-4 py-2 text-gray-600"> <?= htmlspecialchars($row['Email']) ?> </td>
              <td class="px-4 py-2 text-gray-600"> <?= htmlspecialchars($row['PhoneNumber']) ?> </td>
              <td class="px-4 py-2"> <?= htmlspecialchars($row['AppointmentDate']) ?> </td>
              <td class="px-4 py-2"> <?= htmlspecialchars($row['AppointmentTime']) ?> </td>
              <td class="px-4 py-2"> <?= htmlspecialchars($row['Services']) ?> </td>
              <td class="px-4 py-2">
                <?= $row['TechnicianName'] ? htmlspecialchars($row['TechnicianName']) : '<span class="text-gray-400">Unassigned</span>' ?>
              </td>
              <td class="px-4 py-2">
                <span class="px-2 py-1 rounded-full text-xs <?=
                  $row['Status'] === 'Completed' ? 'bg-green-100 text-green-800' : (
                  $row['Status'] === 'Cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800') ?>">
                  <?= htmlspecialchars($row['Status']) ?>
                </span>
              </td>
              <td class="px-4 py-2">
                <a href="Frondeskdetails.php?id=<?= $row['AppointmentID'] ?>" class="text-blue-600 hover:underline">View</a>
              </td>
            </tr>
            <?php endwhile; ?>
          </tbody>
        </table>
      </section>
    </main>
  </div>
</body>
</html>
