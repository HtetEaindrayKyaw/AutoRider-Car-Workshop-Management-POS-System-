<?php
session_start();
require 'dbconnection.php';
include('nav.php');

if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

$customerId = $_SESSION['customer_id'];

$sql = "
    SELECT a.AppointmentID, a.AppointmentDate, a.AppointmentTime, a.Status, a.CreatedAt,
           GROUP_CONCAT(s.ServiceName SEPARATOR ', ') AS Services
    FROM appointment a
    LEFT JOIN service_appointment sa ON a.AppointmentID = sa.AppointmentID
    LEFT JOIN service s ON sa.ServiceID = s.ServiceID
    WHERE a.CustomerID = ?
    GROUP BY a.AppointmentID
    ORDER BY a.AppointmentDate DESC
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $customerId);
$stmt->execute();
$result = $stmt->get_result();
$appointments = $result->fetch_all(MYSQLI_ASSOC);
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>My Appointment History</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
  <div class="max-w-6xl mx-auto mt-20 bg-white p-8 shadow-md rounded">
    <h1 class="text-3xl font-bold text-center mb-6 text-blue-700">My Appointment History</h1>

    <?php if (empty($appointments)): ?>
      <p class="text-gray-600 text-center">No appointments found.</p>
    <?php else: ?>
      <div class="overflow-x-auto">
        <table class="min-w-full text-sm border border-gray-300">
          <thead class="bg-blue-600 text-white">
            <tr>
              <th class="py-3 px-4 text-left">Date</th>
              <th class="py-3 px-4 text-left">Time</th>
              <th class="py-3 px-4 text-left">Services</th>
              <th class="py-3 px-4 text-left">Status</th>
              <th class="py-3 px-4 text-left">Created At</th>
              <th class="py-3 px-4 text-left">Action</th>
            </tr>
          </thead>
          <tbody>
            <?php foreach ($appointments as $appt): ?>
              <?php
                $apptDT = new DateTime($appt['AppointmentDate'] . ' ' . $appt['AppointmentTime']);
                $now = new DateTime();
                $hoursDiff = ($apptDT->getTimestamp() - $now->getTimestamp()) / 3600;
                $canCancel = in_array($appt['Status'], ['Pending']);
              ?>
              <tr class="border-b hover:bg-gray-50">
                <td class="py-2 px-4"><?= htmlspecialchars($appt['AppointmentDate']) ?></td>
                <td class="py-2 px-4"><?= htmlspecialchars($appt['AppointmentTime']) ?></td>
                <td class="py-2 px-4"><?= htmlspecialchars($appt['Services']) ?: 'N/A' ?></td>
                <td class="py-2 px-4">
                  <span class="px-2 py-1 rounded text-white
                    <?= 
                      $appt['Status'] === 'Completed' ? 'bg-green-500' :
                      ($appt['Status'] === 'Cancelled' ? 'bg-red-500' : 'bg-yellow-500') 
                    ?>">
                    <?= htmlspecialchars($appt['Status']) ?>
                  </span>
                </td>
                <td class="py-2 px-4 text-gray-600"><?= htmlspecialchars($appt['CreatedAt']) ?></td>
                <td class="py-2 px-4">
                  <?php if ($canCancel): ?>
                    <button
                      class="bg-red-500 hover:bg-red-600 text-white px-3 py-1 rounded"
                      onclick="openCancelModal('<?= $appt['AppointmentID'] ?>')">
                      Cancel
                    </button>
                  <?php else: ?>
                    <span class="text-gray-400 italic">N/A</span>
                  <?php endif; ?>
                </td>
              </tr>
            <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    <?php endif; ?>
  </div>

  <!-- Cancel Modal -->
  <div id="cancelModal" class="hidden fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50">
    <div class="bg-white p-6 rounded shadow-lg w-full max-w-md">
      <p class="text-lg font-semibold mb-4">Are you sure you want to cancel this appointment?</p>
      <div class="flex justify-end space-x-4">
        <button onclick="closeCancelModal()" class="px-4 py-2 bg-gray-300 rounded">No</button>
        <button onclick="confirmCancel()" class="px-4 py-2 bg-red-600 text-white rounded">Yes, Cancel</button>
      </div>
    </div>
  </div>

  <script>
    let selectedAppointmentID = null;

    function openCancelModal(appointmentID) {
      selectedAppointmentID = appointmentID;
      document.getElementById('cancelModal').classList.remove('hidden');
    }

    function closeCancelModal() {
      document.getElementById('cancelModal').classList.add('hidden');
      selectedAppointmentID = null;
    }

    function confirmCancel() {
      fetch('cancel_appointment.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'AppointmentID=' + encodeURIComponent(selectedAppointmentID)
      })
      .then(res => res.json())
      .then(data => {
        if (data.success) {
          alert('Appointment cancelled successfully.');
          window.location.reload();
        } else {
          alert(data.error || 'Failed to cancel.');
        }
      })
      .catch(err => alert('Error: ' + err))
      .finally(() => closeCancelModal());
    }
  </script>
</body>
<?php include('footer.php'); ?>
</html>
