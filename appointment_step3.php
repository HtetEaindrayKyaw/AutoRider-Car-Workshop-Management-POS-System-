<?php
// File: appointment_step3.php
// Purpose: Safe header usage + collision-proof AppointmentID generation

// Fail fast on DB errors as exceptions (so we can rollback/handle nicely)
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

require 'dbconnection.php';
if (session_status() === PHP_SESSION_NONE) session_start();

// --- Redirects and validation BEFORE any output ---
if (!isset($_SESSION['customer_id'])) {
    header('Location: Cus_login.php');
    exit();
}

$customerId = $_SESSION['customer_id'];
$error = '';

// Ensure the customer exists (defensive; avoids orphan appointments)
$check = $conn->prepare('SELECT 1 FROM customer WHERE CustomerID = ?');
$check->bind_param('s', $customerId);
$check->execute();
$check->store_result();
if ($check->num_rows === 0) {
    $error = 'Customer ID does not exist in the database.'; // why: block invalid session data
}
$check->close();

$bookedSlots = [];
$appointmentDate = $_POST['date'] ?? '';

// Fetch booked slots for UI feedback (optional safety; not enforcing here)
if ($appointmentDate) {
    $stmt = $conn->prepare('SELECT AppointmentTime FROM appointment WHERE AppointmentDate = ?');
    $stmt->bind_param('s', $appointmentDate);
    $stmt->execute();
    $result = $stmt->get_result();
    while ($row = $result->fetch_assoc()) {
        $bookedSlots[] = $row['AppointmentTime'];
    }
    $stmt->close();
}

// Handle submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $error === '') {
    $appointmentTime = $_POST['time'] ?? '';

    if ($appointmentDate && $appointmentTime) {
        try {
            // Use a transaction to keep ID update + service inserts atomic
            $conn->begin_transaction();

            // Temporary unique ID avoids NOT NULL/UNIQUE issues on AppointmentID
            $tmpId = 'TMP_' . bin2hex(random_bytes(8));

            $insert = $conn->prepare(
                'INSERT INTO appointment (AppointmentID, CustomerID, AppointmentDate, AppointmentTime)
                 VALUES (?, ?, ?, ?)'
            );
            $insert->bind_param('ssss', $tmpId, $customerId, $appointmentDate, $appointmentTime);
            $insert->execute();

            // Derive human-friendly ID from AUTO_INCREMENT to guarantee uniqueness
            $autoId = (int) $conn->insert_id;
            $finalAppointmentId = 'App_' . str_pad((string)$autoId, 4, '0', STR_PAD_LEFT);

            $update = $conn->prepare('UPDATE appointment SET AppointmentID = ? WHERE AutoID = ?');
            $update->bind_param('si', $finalAppointmentId, $autoId);
            $update->execute();
            $update->close();

            // Persist for next steps
            $_SESSION['appointment_id'] = $finalAppointmentId;

            // Attach selected services (if any)
            $selectedServices = $_SESSION['selected_service_ids'] ?? [];
            if (!empty($selectedServices)) {
                $link = $conn->prepare('INSERT INTO service_appointment (AppointmentID, ServiceID) VALUES (?, ?)');
                foreach ($selectedServices as $serviceId) {
                    $serviceId = (string) $serviceId; // why: keep as string to match schema if VARCHAR
                    $link->bind_param('ss', $finalAppointmentId, $serviceId);
                    $link->execute();
                }
                $link->close();
            }

            $conn->commit();

            header('Location: appointment_step4.php');
            exit();
        } catch (Throwable $e) {
            // Rollback on any failure to avoid half-written data
            if ($conn->errno === 0) { // avoid double rollback if connection lost
                $conn->rollback();
            }
            $error = 'Failed to book appointment. Please try again.'; // why: hide internals from users
            // For debugging, you can log $e->getMessage() to a server log
        }
    } else {
        $error = 'Please select both date and time.';
    }
}

// --- Only include nav.php AFTER all header logic ---
include 'nav.php';

// From this point, render your HTML using $error, $bookedSlots, etc.
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Appointment - Step 3</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const radios = document.querySelectorAll('input[name="time"]');
      radios.forEach(radio => {
        radio.addEventListener('change', () => {
          radios.forEach(r => r.closest('label').classList.remove('bg-blue-200', 'border-blue-500'));
          if (radio.checked) {
            radio.closest('label').classList.add('bg-blue-200', 'border-blue-500');
          }
        });

        // Set minimum date to today for date picker
        const today = new Date().toISOString().split('T')[0];
        const dateInput = document.querySelector('input[name="date"]');
        if (dateInput) {
          dateInput.setAttribute('min', today);
        }
      });
    });
  </script>
</head>
<body class="bg-gray-100 min-h-screen">
  <!-- Hero Section -->
<section class="bg-sky-100 py-16">
  <div class="max-w-7xl mx-auto px-6 flex flex-col md:flex-row items-center gap-10">
    <div class="md:w-1/2 text-center md:text-left">
      <h2 class="text-4xl font-bold text-blue-800 mb-4">APPOINTMENT BOOKING</h2>
       <p class="text-gray-700 mb-6">
        Easily schedule and manage your car service appointments online. Choose your services, preferred time slot, and let our team take care of the rest.
      </p>
      <a href="#appointment-form" class="inline-block px-6 py-3 bg-indigo-600 text-white rounded hover:bg-indigo-700 transition">Appointment</a>
    </div>
    <div class="md:w-1/2">
      <img src="Image/Appointment.png" alt="Appointment Illustration" class="w-full max-w-md mx-auto">
    </div>
  </div>
</section>
  <main class="max-w-4xl mx-auto mt-24 p-6 bg-white rounded-lg shadow-lg">
    <h2 class="text-3xl font-bold text-center mb-10 text-blue-700">Step 3: Select Date & Time</h2>

    <div class="flex justify-center mb-8">
      <div class="flex items-center space-x-4">
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-600 text-blue-600 font-bold">1</div>
        <div class="h-1 w-12 bg-blue-600"></div>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-600 text-blue-600 font-bold">2</div>
        <div class="h-1 w-12 bg-blue-600"></div>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-4 border-blue-600 text-blue-600  ">3</div>
        <div class="h-1 w-12 bg-gray-300"></div>
        <div class="w-10 h-10 flex items-center justify-center rounded-full border-2 border-gray-300 text-gray-500">4</div>
      </div>
    </div>

    <?php if (isset($error)): ?>
      <div class="bg-red-100 border border-red-300 text-red-700 px-4 py-2 rounded mb-6">
        <?= htmlspecialchars($error) ?>
      </div>
    <?php endif; ?>

    <form method="POST" class="space-y-6">
      <div>
        <label class="block font-medium mb-1">Select Date <span class="text-red-500">*</span></label>
        <input type="date" name="date" class="w-full p-2 border rounded" required>
      </div>

      <div>
        <label class="block font-medium mb-2">Select Time <span class="text-red-500">*</span></label>
        <div class="grid grid-cols-3 gap-2">
          <?php
          $timeSlots = ['09:00', '10:00', '11:00', '13:00', '14:00', '15:00'];
          foreach ($timeSlots as $slot): 
              $isBooked = in_array($slot, $bookedSlots);
          ?>
            <label class="border p-3 rounded text-center cursor-pointer <?= $isBooked ? 'bg-gray-200 cursor-not-allowed opacity-50' : 'bg-gray-50 hover:bg-blue-100' ?>">
              <input type="radio" name="time" value="<?= $slot ?>" class="hidden" <?= $isBooked ? 'disabled' : '' ?>>
              <span class="text-gray-800 font-medium"><?= $slot ?> <?= $isBooked ? '(Booked)' : '' ?></span>
            </label>
          <?php endforeach; ?>
        </div>
      </div>

      <div class="flex justify-between pt-4">
        <a href="appointment_step2.php" class="inline-block px-6 py-2 border border-gray-300 rounded text-gray-700 hover:bg-gray-100">Back</a>
        <button type="submit" class="bg-blue-600 text-white px-8 py-2 rounded hover:bg-blue-700 transition">Next</button>
      </div>
    </form>
  </main>
</body>
<?php include('footer.php'); ?>
</html>
