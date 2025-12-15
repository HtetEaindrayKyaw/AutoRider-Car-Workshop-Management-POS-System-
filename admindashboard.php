<?php
// admin_dashboard.php

session_start();
if (!isset($_SESSION['admin_id']) || $_SESSION['role'] !== 'Manager') {
    header("Location: adminlogin.php");
    exit();
}



require 'dbconnection.php';

$admin_name = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];
$admin_image = !empty($_SESSION['admin_image']) ? $_SESSION['admin_image'] : '';
$profile_letter = strtoupper(substr($admin_name, 0, 1));

$totalCustomers = $conn->query("SELECT COUNT(*) as count FROM customer")->fetch_assoc()['count'];
$totalAppointments = $conn->query("SELECT COUNT(*) as count FROM appointment")->fetch_assoc()['count'];
$totalOrders = $conn->query("SELECT COUNT(*) as count FROM sales")->fetch_assoc()['count'];
$totalInventory = $conn->query("SELECT COUNT(*) as count FROM inventory")->fetch_assoc()['count'];
$totalTechnicians = $conn->query("SELECT COUNT(*) as count FROM technician")->fetch_assoc()['count'];
$totalBusyTechnicians = $conn->query("SELECT COUNT(*) as count FROM technician WHERE AvailabilityStatus = 'Busy'")->fetch_assoc()['count'];

$salesInventory = $conn->query("SELECT i.ProductName, SUM(sd.Quantity) as TotalSold FROM saledetails sd JOIN inventory i ON i.ProductID = sd.ProductID GROUP BY sd.ProductID");
$sales_labels = [];
$sales_data = [];
while ($row = $salesInventory->fetch_assoc()) {
    $sales_labels[] = $row['ProductName'];
    $sales_data[] = (int)$row['TotalSold'];
}

$monthly_appointments = [];
$monthly_orders = [];
for ($i = 1; $i <= 12; $i++) {
    $month = str_pad($i, 2, "0", STR_PAD_LEFT);
    $monthly_appointments[] = (int) $conn->query("SELECT COUNT(*) as total FROM appointment WHERE MONTH(AppointmentDate) = $i")->fetch_assoc()['total'];
    $monthly_orders[] = (int) $conn->query("SELECT COUNT(*) as total FROM sales WHERE MONTH(SaleDate) = $i")->fetch_assoc()['total'];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
   <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 font-sans">
  <div class="flex">

   <?php include 'admin_nav.php'; ?>
  
    <main class="flex-1 p-6">
      <header class="flex justify-between items-center mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Welcome, <?= htmlspecialchars($admin_name) ?></h2>
        <div class="flex items-center gap-4">
          <span class="text-gray-600">Email: <?= htmlspecialchars($admin_email) ?></span>
       <?php if ($admin_image && file_exists("uploads/admin_profiles/" . $admin_image)) { ?>
                    <img src="uploads/admin_profiles/<?= htmlspecialchars($admin_image) ?>" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt="Profile">
                <?php } else { ?>
                    <div class="w-10 h-10 rounded-full bg-white text-blue-700 flex items-center justify-center font-bold border-2">
                        <?= $profile_letter ?>
                    </div>
                <?php } ?>
        </div>
      </header>

      <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-6">
        <div class="bg-white p-4  rounded-xl shadow text-center border-t-4 border-blue-500">
          <h3 class="text-sm text-gray-500">Customers</h3>
          <p class="text-2xl font-bold text-blue-600 mt-1"><?= $totalCustomers ?></p>
        </div>
        <div class="bg-white p-4 rounded-xl  shadow text-center border-t-4 border-green-500">
          <h3 class="text-sm text-gray-500">Appointments</h3>
          <p class="text-2xl font-bold text-green-600 mt-1"><?= $totalAppointments ?></p>
        </div>
        <div class="bg-white p-4 rounded-xl  shadow text-center border-t-4 border-yellow-500">
          <h3 class="text-sm text-gray-500">Orders</h3>
          <p class="text-2xl font-bold text-yellow-600 mt-1"><?= $totalOrders ?></p>
        </div>
        <div class="bg-white p-4 rounded-xl  shadow text-center border-t-4 border-purple-500">
          <h3 class="text-sm text-gray-500">Inventory Items</h3>
          <p class="text-2xl font-bold text-purple-600 mt-1"><?= $totalInventory ?></p>
        </div>
        <div class="bg-white p-4 rounded-xl  shadow text-center border-t-4 border-sky-500">
          <h3 class="text-sm text-gray-500">Technicians</h3>
          <p class="text-2xl font-bold text-sky-600 mt-1"><?= $totalTechnicians ?></p>
        </div>
        <div class="bg-white p-4 rounded-xl  shadow text-center border-t-4 border-red-500">
          <h3 class="text-sm text-gray-500">Busy Technicians</h3>
          <p class="text-2xl font-bold text-red-500 mt-1"><?= $totalBusyTechnicians ?></p>
        </div>
      </div>

      <div class="bg-white p-6 rounded shadow">
        <h3 class="text-lg font-semibold mb-4 text-gray-800">Top Selling Products</h3>
        <ul class="list-disc pl-5 text-gray-700">
          <?php foreach ($sales_labels as $i => $product): ?>
            <li><?= htmlspecialchars($product) ?> - <?= $sales_data[$i] ?> sold</li>
          <?php endforeach; ?>
        </ul>
      </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8 m-6">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Sold Inventory Products</h3>
                <canvas id="pieChart" width="280" height="280"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Monthly Reports</h3>
                <canvas id="dashboardChart" height="100"></canvas>
            </div>
        </div>
    </main>
 

<script>
        const ctxBar = document.getElementById('dashboardChart').getContext('2d');
        new Chart(ctxBar, {
            type: 'bar',
            data: {
                labels: ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun', 'Jul', 'Aug', 'Sep', 'Oct', 'Nov', 'Dec'],
                datasets: [
                    {
                        label: 'Appointments',
                        data: <?= json_encode($monthly_appointments) ?>,
                        backgroundColor: 'rgba(59, 130, 246, 0.6)',
                        borderColor: 'rgba(59, 130, 246, 1)',
                        borderWidth: 1
                    },
                    {
                        label: 'Orders',
                        data: <?= json_encode($monthly_orders) ?>,
                        backgroundColor: 'rgba(16, 185, 129, 0.6)',
                        borderColor: 'rgba(16, 185, 129, 1)',
                        borderWidth: 1
                    }
                ]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    },
                    title: {
                        display: true,
                        text: 'Monthly Appointments and Orders'
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        const ctxPie = document.getElementById('pieChart').getContext('2d');
        new Chart(ctxPie, {
            type: 'pie',
            data: {
                labels: <?= json_encode($sales_labels) ?>,
                datasets: [{
                    data: <?= json_encode($sales_data) ?>,
                    backgroundColor: [
                        '#1d4ed8', '#10b981', '#f59e0b', '#ef4444', '#8b5cf6', '#14b8a6', '#f43f5e'
                    ]
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    title: {
                        display: true,
                        text: 'Sold Inventory Products by Quantity'
                    }
                }
            }
        });
    </script>

    </div>
</body>
</html>
