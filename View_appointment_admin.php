<?php
require 'dbconnection.php';
require_once 'sent_email.php';

if (!isset($_SESSION)) session_start();
if (!isset($_SESSION['admin_id'])) {
  header("Location: adminlogin.php");
  exit();
}
// require_once 'send_email.php';
// sendNotificationEmail($customerEmail, 'Service Completed', $message);


$toastMessage = '';

$filterStatus = $_GET['status'] ?? '';
$filterTech = $_GET['technician'] ?? '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentID = $_POST['appointment_id'] ?? null;
    $newTechID = $_POST['technician_id'] ?? null;
    $newStatus = $_POST['status'] ?? null;

    if ($appointmentID) {
        // Fetch old data
        $stmt = $conn->prepare("SELECT CustomerID, TechnicianID, Status FROM appointment WHERE AppointmentID = ?");
        $stmt->bind_param("s", $appointmentID);
        $stmt->execute();
        $stmt->bind_result($customerID, $oldTechID, $oldStatus);
        $stmt->fetch();
        $stmt->close();

        // 🧠 Assign technician if changed
        if (!empty($newTechID) && $newTechID !== $oldTechID) {
            // Get name
            $stmt = $conn->prepare("SELECT FirstName, LastName FROM technician WHERE TechnicianID = ?");
            $stmt->bind_param("s", $newTechID);
            $stmt->execute();
            $stmt->bind_result($firstName, $lastName);
            $stmt->fetch();
            $stmt->close();

            $techName = $firstName . ' ' . $lastName;
            $message = "👨‍🔧 Technician <b>$techName</b> has been assigned to your appointment.";
            $type = 'Technician Assigned';

            $stmt = $conn->prepare("INSERT INTO notifications (CustomerID, Message, NotificationType, Status) VALUES (?, ?, ?, 'Unread')");
            $stmt->bind_param("sss", $customerID, $message, $type);
            $stmt->execute();
            $stmt->close();

            // ✅ Update technician assignment
            $stmt = $conn->prepare("UPDATE appointment SET TechnicianID = ? WHERE AppointmentID = ?");
            $stmt->bind_param("ss", $newTechID, $appointmentID);
            $stmt->execute();
            $stmt->close();

            // Update tech availability
            $stmt = $conn->prepare("UPDATE technician SET AvailabilityStatus = 'Busy' WHERE TechnicianID = ?");
            $stmt->bind_param("s", $newTechID);
            $stmt->execute();
            $stmt->close();
        }

        // 🧠 Update status if changed
        if (!empty($newStatus) && $newStatus !== $oldStatus) {
            $type = 'Status Change';
            $message = $newStatus === 'Confirmed'
                ? '✅ Your appointment has been <b>confirmed</b>.'
                : "📢 Your appointment status has changed to <b>$newStatus</b>.";

            $stmt = $conn->prepare("INSERT INTO notifications (CustomerID, Message, NotificationType, Status) VALUES (?, ?, ?, 'Unread')");
            $stmt->bind_param("sss", $customerID, $message, $type);
            $stmt->execute();
            $stmt->close();

            $stmt = $conn->prepare("UPDATE appointment SET Status = ? WHERE AppointmentID = ?");
            $stmt->bind_param("ss", $newStatus, $appointmentID);
            $stmt->execute();
            $stmt->close();
        }

        header("Location: View_appointment_admin.php");
        exit();
    }
}

 // Get Customer info for email
$stmt = $conn->prepare("
  SELECT c.FirstName, c.LastName, c.Email, a.AppointmentDate, a.AppointmentTime
  FROM appointment a
  JOIN customer c ON a.CustomerID = c.CustomerID
  WHERE a.AppointmentID = ?
");
$stmt->bind_param("s", $deleteAppointmentId);
$stmt->execute();
$stmt->bind_result($firstName, $lastName, $email, $date, $time);
$stmt->fetch();
$stmt->close();

// Send cancellation email
if (!empty($email)) {
  $subject = "❌ Appointment Cancelled – AutoRider";
  $body = "
    Hi $firstName,<br><br>
    Your appointment scheduled for <b>$date</b> at <b>$time</b> has been <span style='color:red'><b>cancelled</b></span> by the admin.<br><br>
    If this was a mistake or you have questions, please <a href='mailto:support@example.com'>contact support</a>.<br><br>
    — AutoRider
  ";
  sendNotificationEmail($email, $subject, $body);
} 

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['delete_appointment'])) {
    $deleteAppointmentId = $_POST['delete_appointment'];

    // Get CustomerID from appointment
    $stmt = $conn->prepare("SELECT CustomerID FROM appointment WHERE AppointmentID = ?");
    $stmt->bind_param("s", $deleteAppointmentId);
    $stmt->execute();
    $stmt->bind_result($customerID);
    $stmt->fetch();
    $stmt->close();

    // Insert cancellation notification
    if (!empty($customerID)) {
        $message = "❌ Your appointment has been <b>canceled</b> by the admin. If this was a mistake, please rebook or contact support.";
        $type = 'Appointment Cancellation';

        $stmt = $conn->prepare("INSERT INTO notifications (CustomerID, Message, NotificationType, Status) VALUES (?, ?, ?, 'Unread')");
        $stmt->bind_param("sss", $customerID, $message, $type);
        $stmt->execute();
        $stmt->close();
    }

    // Delete from service_appointment first
    $stmt = $conn->prepare("DELETE FROM service_appointment WHERE AppointmentID = ?");
    $stmt->bind_param("s", $deleteAppointmentId);
    $stmt->execute();
    $stmt->close();

    // Delete from appointment table
    $stmt = $conn->prepare("DELETE FROM appointment WHERE AppointmentID = ?");
    $stmt->bind_param("s", $deleteAppointmentId);
    $stmt->execute();
    $stmt->close();

    header("Location: View_appointment_admin.php");
    exit();
}


// Continue with rest of page rendering logic (not shown)


$techs = $conn->query("SELECT TechnicianID, FirstName, LastName, Specialization FROM technician ORDER BY FirstName");
$techOptions = [];
while ($t = $techs->fetch_assoc()) {
  $techOptions[] = $t;
}

$conditions = [];
if ($filterStatus !== '') $conditions[] = "a.Status = '" . $conn->real_escape_string($filterStatus) . "'";
if ($filterTech !== '') $conditions[] = "a.TechnicianID = '" . $conn->real_escape_string($filterTech) . "'";
$whereClause = count($conditions) ? 'WHERE ' . implode(' AND ', $conditions) : '';

$query = "
  SELECT 
    a.*, 
    CONCAT(c.FirstName, ' ', c.LastName) AS FullName, 
    c.profile_Image,
   GROUP_CONCAT(DISTINCT CONCAT(s.ServiceName, ' (', sa.Status, ')') SEPARATOR ', ') AS Services,
    t.FirstName AS TechFirst, 
    t.LastName AS TechLast,
    a.TechnicianID
  FROM appointment a
  LEFT JOIN customer c ON a.CustomerID = c.CustomerID
  LEFT JOIN service_appointment sa ON sa.AppointmentID = a.AppointmentID
  LEFT JOIN service s ON sa.ServiceID = s.ServiceID
  LEFT JOIN technician t ON a.TechnicianID = t.TechnicianID
  $whereClause
  GROUP BY a.AppointmentID
  ORDER BY a.CreatedAt DESC
";
$appointments = $conn->query($query);

// Pagination Setup (place AFTER above)
$limit = 6;
$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$offset = ($page - 1) * $limit;

// Count total filtered appointments
$countQuery = "
  SELECT COUNT(DISTINCT a.AppointmentID) AS total
  FROM appointment a
  LEFT JOIN service_appointment sa ON sa.AppointmentID = a.AppointmentID
  LEFT JOIN service s ON sa.ServiceID = s.ServiceID
  $whereClause
";
$totalAppointments = $conn->query($countQuery)->fetch_assoc()['total'];
$total_pages = ceil($totalAppointments / $limit);

// Regenerate the full paginated query
$paginatedQuery = $query . " LIMIT $limit OFFSET $offset";
$appointments = $conn->query($paginatedQuery);

// Get filters from GET request$startDate = $_GET['start_date'] ?? '';
$filterDate    = $_GET['date'] ?? '';
$startDate     = $_GET['start_date'] ?? '';
$endDate       = $_GET['end_date'] ?? '';
$serviceID = $_GET['service'] ?? '';
$technicianID = $_GET['technician'] ?? '';
$status = $_GET['status'] ?? '';
$search = $_GET['search'] ?? '';


$whereParts = ["1=1"];
if (!empty($filterDate)) $whereParts[] = "a.AppointmentDate >= '" . $conn->real_escape_string($startDate) . "'";
if (!empty($endDate)) $whereParts[] = "a.AppointmentDate <= '" . $conn->real_escape_string($endDate) . "'";
if (!empty($serviceID)) $whereParts[] = "s.ServiceID = '" . $conn->real_escape_string($serviceID) . "'";
if (!empty($technicianID)) $whereParts[] = "a.TechnicianID = '" . $conn->real_escape_string($technicianID) . "'";
if (!empty($status)) $whereParts[] = "a.Status = '" . $conn->real_escape_string($status) . "'";
if (!empty($search)) {
$escaped = $conn->real_escape_string($search);
$whereParts[] = "(
c.FirstName LIKE '%$escaped%' OR
c.LastName LIKE '%$escaped%' OR
c.PhoneNumber LIKE '%$escaped%'
)";
}
$whereClause = 'WHERE ' . implode(' AND ', $whereParts);


$page = isset($_GET['page']) ? max(1, intval($_GET['page'])) : 1;
$limit = 6;
$offset = ($page - 1) * $limit;


$countQuery = "
SELECT COUNT(DISTINCT a.AppointmentID) AS total
FROM appointment a
LEFT JOIN customer c ON a.CustomerID = c.CustomerID
LEFT JOIN service_appointment sa ON sa.AppointmentID = a.AppointmentID
LEFT JOIN service s ON sa.ServiceID = s.ServiceID
$whereClause
";
$totalAppointments = $conn->query($countQuery)->fetch_assoc()['total'];
$total_pages = ceil($totalAppointments / $limit);


$query = "
SELECT
a.*,
CONCAT(c.FirstName, ' ', c.LastName) AS FullName,
c.profile_Image,
GROUP_CONCAT(DISTINCT CONCAT(s.ServiceName, ' (', sa.Status, ')') SEPARATOR ', ') AS Services,
t.FirstName AS TechFirst,
t.LastName AS TechLast,
a.TechnicianID
FROM appointment a
LEFT JOIN customer c ON a.CustomerID = c.CustomerID
LEFT JOIN service_appointment sa ON sa.AppointmentID = a.AppointmentID
LEFT JOIN service s ON sa.ServiceID = s.ServiceID
LEFT JOIN technician t ON a.TechnicianID = t.TechnicianID
$whereClause
GROUP BY a.AppointmentID
ORDER BY a.CreatedAt DESC
LIMIT $limit OFFSET $offset
";
$appointments = $conn->query($query);



$total = $conn->query("SELECT COUNT(*) AS total FROM appointment")->fetch_assoc()['total'];
$scheduled = $conn->query("SELECT COUNT(*) AS total FROM appointment WHERE Status = 'Pending'")->fetch_assoc()['total'];
$Confirmed = $conn->query("SELECT COUNT(*) AS total FROM appointment WHERE Status = 'Confirmed'")->fetch_assoc()['total'];
$completed = $conn->query("SELECT COUNT(*) AS total FROM appointment WHERE Status = 'Completed'")->fetch_assoc()['total'];
$canceled = $conn->query("SELECT COUNT(*) AS total FROM appointment WHERE Status = 'Cancelled'")->fetch_assoc()['total'];

// Fetch service options
$serviceOptions = [];
$serviceQuery = $conn->query("SELECT ServiceID, ServiceName FROM service");
while ($row = $serviceQuery->fetch_assoc()) {
    $serviceOptions[] = $row;
}

// Get technician options
$technicianOptions = [];
$techQuery = $conn->query("SELECT TechnicianID, FirstName, LastName FROM technician");
while ($row = $techQuery->fetch_assoc()) {
    $technicianOptions[] = $row;
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $appointmentID = $_POST['appointment_id'];
    $newTechID = $_POST['technician_id'] ?? null;
    $newStatus = $_POST['status'] ?? null;

    // Fetch existing values
    $stmt = $conn->prepare("SELECT CustomerID, TechnicianID, Status FROM appointments WHERE AppointmentID = ?");
    $stmt->bind_param("i", $appointmentID);
    $stmt->execute();
    $stmt->bind_result($customerID, $oldTechID, $oldStatus);
    $stmt->fetch();
    $stmt->close();
}
    // ---------------------------
    // 1. Technician Assigned Notification
    // ---------------------------
    if (!empty($newTechID) && $newTechID != $oldTechID) {
        // Get technician name
        $stmt = $conn->prepare("SELECT FirstName, LastName FROM technician WHERE TechnicianID = ?");
        $stmt->bind_param("i", $newTechID);
        $stmt->execute();
        $stmt->bind_result($firstName, $lastName);
        $stmt->fetch();
        $stmt->close();

        $techName = $firstName . ' ' . $lastName;
        $message = "Technician <b>$techName</b> has been assigned to your appointment.";
        $type = 'Technician Assigned';

        $stmt = $conn->prepare("INSERT INTO notifications (CustomerID, Message, NotificationType) VALUES (?, ?, ?)");
        $stmt->bind_param("sss", $customerID, $message, $type);
        $stmt->execute();
        $stmt->close();

        // Update technician in appointment
        $stmt = $conn->prepare("UPDATE appointments SET TechnicianID = ? WHERE AppointmentID = ?");
        $stmt->bind_param("ii", $newTechID, $appointmentID);
        $stmt->execute();
        $stmt->close();
    }

  
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Manage Appointments</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    function openModal(id, techId, status) {
      document.getElementById('modal').classList.remove('hidden');
      document.getElementById('modal-appointment-id').value = id;
      document.getElementById('modal-technician').value = techId || '';
      document.getElementById('modal-status').value = status || 'Pending';
    }
    function closeModal() {
      document.getElementById('modal').classList.add('hidden');
    }
    window.onload = () => {
      const toast = document.getElementById('toast');
      if (toast.textContent.trim() !== '') {
        toast.classList.remove('hidden');
        setTimeout(() => toast.classList.add('hidden'), 3000);
      }
    }
  </script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="flex">
    <?php include('admin_nav.php'); ?>

    <!-- Main Content -->
    <div class="flex-1 p-6 md:ml-8 space-y-10">

      <!-- Toast -->
      <?php if ($toastMessage): ?>
        <div id="toast" class="fixed top-5 right-5 bg-green-500 text-white px-4 py-2 rounded shadow z-50">
          <?= htmlspecialchars($toastMessage) ?>
        </div>
      <?php else: ?>
        <div id="toast" class="hidden"></div>
      <?php endif; ?>

      <!-- Filter Form -->
    <!-- <div class="bg-white p-6 rounded shadow mb-6">
    <form method="GET" class="flex gap-4 items-end">
      <div>
        <label class="block text-sm font-medium">Filter by Status</label>
        <select name="status" class="border p-2 rounded">
          <option value="">-- All --</option>
          <?php foreach (["Pending", "Confirmed", "In Progress", "Completed", "Cancelled"] as $status): ?>
            <option value="<?= $status ?>" <?= $filterStatus === $status ? 'selected' : '' ?>><?= $status ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <div>
        <label class="block text-sm font-medium">Filter by Technician</label>
        <select name="technician" class="border p-2 rounded">
          <option value="">-- All --</option>
          <?php foreach ($techOptions as $tech): ?>
            <option value="<?= $tech['TechnicianID'] ?>" <?= $filterTech == $tech['TechnicianID'] ? 'selected' : '' ?>><?= htmlspecialchars($tech['FirstName'] . ' ' . $tech['LastName']) ?></option>
          <?php endforeach; ?>
        </select>
      </div>
      <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Filter</button>
    </form>
  </div> -->
<section class="">
  <h2 class="text-3xl font-bold text-gray-800 mb-1">Appointments</h2>
  <p class="text-gray-500 mb-6">Admin dashboard for customer bookings</p>

  <!-- Summary Cards -->
  <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-4 mb-8">
    <div class="bg-white shadow rounded p-4">
      <p class="text-sm text-gray-500">Total (filtered)</p>
      <p class="text-2xl font-bold text-blue-700"><?= $total ?></p>
    </div>
    <div class="bg-white shadow rounded p-4">
      <p class="text-sm text-gray-500">Pending</p>
      <p class="text-2xl font-bold text-blue-700"><?= $scheduled ?></p>
    </div>
    <div class="bg-white shadow rounded p-4">
      <p class="text-sm text-gray-500">Confirmed</p>
      <p class="text-2xl font-bold text-blue-700"><?= $Confirmed ?></p>
    </div>
    <div class="bg-white shadow rounded p-4">
      <p class="text-sm text-gray-500">Completed</p>
      <p class="text-2xl font-bold text-blue-700"><?= $completed ?></p>
    </div>
    <div class="bg-white shadow rounded p-4">
      <p class="text-sm text-gray-500">Canceled/No-show</p>
      <p class="text-2xl font-bold text-blue-700"><?= $canceled ?></p>
    </div>
  </div>

  <!-- Filter Form -->
 <form method="GET" id="filter-form" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 xl:grid-cols-6 gap-4 mb-4">
    <div>
      <label class="text-sm text-gray-600 mb-1 block">Start Date</label>
      <input type="date" name="start_date" class="w-full px-3 py-2 border rounded" value="<?= htmlspecialchars($startDate) ?>">
    </div>
    <div>
      <label class="text-sm text-gray-600 mb-1 block">End Date</label>
      <input type="date" name="end_date" class="w-full px-3 py-2 border rounded" value="<?= htmlspecialchars($endDate) ?>">
    </div>
    <div>
      <label class="text-sm text-gray-600 mb-1 block">Service</label>
      <select name="service" class="w-full px-3 py-2 border rounded">
        <option value="">All services</option>
        <?php foreach ($serviceOptions as $service): ?>
          <option value="<?= $service['ServiceID'] ?>" <?= $serviceID === $service['ServiceID'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($service['ServiceName']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-sm text-gray-600 mb-1 block">Technician</label>
      <select name="technician" class="w-full px-3 py-2 border rounded">
        <option value="">All technicians</option>
        <?php foreach ($technicianOptions as $tech): ?>
          <option value="<?= $tech['TechnicianID'] ?>" <?= $technicianID === $tech['TechnicianID'] ? 'selected' : '' ?>>
            <?= htmlspecialchars($tech['FirstName'] . ' ' . $tech['LastName']) ?>
          </option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-sm text-gray-600 mb-1 block">Status</label>
      <select name="status" class="w-full px-3 py-2 border rounded">
        <option value="">All statuses</option>
        <?php foreach (['Pending', 'Confirmed', 'Completed', 'Canceled', 'No-show'] as $stat): ?>
          <option value="<?= $stat ?>" <?= $status === $stat ? 'selected' : '' ?>><?= $stat ?></option>
        <?php endforeach; ?>
      </select>
    </div>
    <div>
      <label class="text-sm text-gray-600 mb-1 block">Search</label>
      <input type="text" name="search" class="w-full px-3 py-2 border rounded" value="<?= htmlspecialchars($search) ?>" placeholder="Name, phone, plate, model...">
    </div>
    <div class="sm:col-span-2 xl:col-span-6 flex justify-end mt-2">
      <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Apply Filters</button>
    </div>
  </form>


  <div class="flex gap-4 mt-2">
    <button type="submit" form="filter-form" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Filter</button>
    <a href="view_appointment_admin.php" class="bg-gray-200 px-6 py-2 rounded text-gray-700 hover:bg-gray-300">Clear filters</a>
  </div>
</section>

  <div class="bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-6">Appointment Management</h2>
    <table class="w-full border">
      <thead class="bg-gray-200">
        <tr>
          <th class="p-2 text-left">Customer</th>
          <th class="p-2 text-left">Service(s)</th>
          <th class="p-2 text-left">Date</th>
          <th class="p-2 text-left">Time</th>
          <th class="p-2 text-left">Status</th>
          <th class="p-2 text-left">Technician</th>
          <th class="p-2 text-left">Assign Technician</th>
          <th class="p-2 text-left">Cancel</th>
          <th class="p-2 text-left">View Details</th>
        </tr>
      </thead>
      <tbody>
        <?php while ($row = $appointments->fetch_assoc()): ?>
        <tr class="border-t">
          <td class="p-2 flex items-center gap-2">
            <?php
              $profileImg = $row['profile_Image'];
              $imgPath = __DIR__ . "/uploads/profile_images/" . $profileImg;

              if (!empty($profileImg) && file_exists($imgPath)): ?>
                <img src="/Test_Tai/uploads/profile_images/<?= htmlspecialchars($profileImg) ?>" class="w-10 h-10 rounded-full object-cover border" alt="Customer Image">
            <?php else: ?>
                <div class="w-10 h-10 rounded-full bg-gray-300 flex items-center justify-center text-white font-bold text-sm">
                  <?= strtoupper(substr($row['FullName'], 0, 1)) ?>
                </div>
            <?php endif; ?>
            <span><?= htmlspecialchars($row['FullName']) ?></span>
          </td>

          <td class="p-2"><?= htmlspecialchars($row['Services'] ?? 'N/A') ?></td>
          <td class="p-2"><?= htmlspecialchars($row['AppointmentDate']) ?></td>
          <td class="p-2"><?= htmlspecialchars($row['AppointmentTime']) ?></td>
          <td class="p-2 text-yellow-600"><?= htmlspecialchars($row['Status']) ?></td>
          <td class="p-2">
            <?= $row['TechFirst'] ? htmlspecialchars($row['TechFirst'] . ' ' . $row['TechLast']) : '<span class="text-gray-500">Not Assigned</span>' ?>
          </td>
          <td class="p-2">
            <button onclick="openModal('<?= $row['AppointmentID'] ?>', '<?= $row['TechnicianID'] ?>', '<?= $row['Status'] ?>')" class="bg-blue-600 text-white px-3 py-1 rounded hover:bg-blue-700">Assign</button>
          </td>
         
            <td class="p-2">
                <form method="POST" onsubmit="return confirm('Are you sure you want to cancel this appointment?');">
                 <input type="hidden" name="delete_appointment" value="<?= $row['AppointmentID'] ?>">
                  <button type="submit" class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">Cancel</button>
                </form>
          </td>
          
          <td class="p-2">
            <a href="appointment_details.php?id=<?= $row['AppointmentID'] ?>" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">View</a>
          </td>

        </tr>
        <?php endwhile; ?>
      </tbody>
    </table>
    <div class="mt-6 flex justify-center space-x-2">
  <?php for ($i = 1; $i <= $total_pages; $i++): ?>
    <a href="?<?= http_build_query(array_merge($_GET, ['page' => $i])) ?>"
       class="px-4 py-2 rounded <?= $i == $page ? 'bg-blue-600 text-white' : 'bg-white text-blue-600 border border-blue-600' ?>">
      <?= $i ?>
    </a>
  <?php endfor; ?>
</div>
  </div>

  <!-- Modal -->
  <div id="modal" class="fixed inset-0 bg-black bg-opacity-30 hidden flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow-md w-full max-w-md">
      <h3 class="text-xl font-bold mb-4">Assign Technician</h3>
      <form id="modal-form" method="POST">
        <input type="hidden" name="appointment_id" id="modal-appointment-id">

        <label class="block mb-2 font-medium">Select Technician</label>
        <select name="technician_id" id="modal-technician" class="w-full border p-2 rounded mb-4">
 <option value="">-- Select --</option>
<?php foreach ($techOptions as $tech): ?>
  <option value="<?= $tech['TechnicianID'] ?>">
    <?= htmlspecialchars($tech['FirstName'] . ' ' . $tech['LastName']) ?>
    (<?= htmlspecialchars($tech['Specialization']) ?>)
  </option>
<?php endforeach; ?>

</select>


        <label class="block mb-2 font-medium">Status</label>
        <select name="status" id="modal-status" class="w-full border p-2 rounded mb-4">
          <option value="Pending">Pending</option>
          <option value="Confirmed">Confirmed</option>
          <option value="In Progress">In Progress</option>
          <option value="Completed">Completed</option>
          <option value="Cancelled">Cancelled</option>
        </select>

        <div class="flex justify-end gap-3">
          <button type="button" onclick="closeModal()" class="px-4 py-2 border rounded hover:bg-gray-100">Cancel</button>
          <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save</button>
        </div>
      </form>
    </div>
  </div>
  </div>
</body>

</html>
