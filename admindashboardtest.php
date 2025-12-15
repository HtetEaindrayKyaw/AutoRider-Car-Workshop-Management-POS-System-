<?php
// admin_dashboard.php
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

require 'dbconnection.php';

$admin_name = $_SESSION['admin_name'];
$admin_email = $_SESSION['admin_email'];
$admin_image = !empty($_SESSION['admin_image']) ? $_SESSION['admin_image'] : '';
$profile_letter = strtoupper(substr($admin_name, 0, 1));

// Fetch dashboard stats
$totalCustomers = $conn->query("SELECT COUNT(*) as count FROM customer")->fetch_assoc()['count'];
$totalAppointments = $conn->query("SELECT COUNT(*) as count FROM appointment")->fetch_assoc()['count'];
$totalOrders = $conn->query("SELECT COUNT(*) as count FROM sales")->fetch_assoc()['count'];
$totalInventory = $conn->query("SELECT COUNT(*) as count FROM inventory")->fetch_assoc()['count'];
$totalTechnicians = $conn->query("SELECT COUNT(*) as count FROM technician")->fetch_assoc()['count'];
$totalBusyTechnicians = $conn->query("SELECT COUNT(*) as count FROM technician WHERE AvailabilityStatus = 'Busy'")->fetch_assoc()['count'];

// Pie chart data: total sold products from inventory
$salesInventory = $conn->query("SELECT i.ProductName, SUM(sd.Quantity) as TotalSold FROM saledetails sd JOIN inventory i ON i.ProductID = sd.ProductID GROUP BY sd.ProductID");
$sales_labels = [];
$sales_data = [];
while ($row = $salesInventory->fetch_assoc()) {
    $sales_labels[] = $row['ProductName'];
    $sales_data[] = (int)$row['TotalSold'];
}

// Fetch monthly data for chart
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
    <title>Admin Dashboard - AUTO RIDER</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-100 min-h-screen font-sans">
    <header class="bg-blue-900 text-white p-4 shadow">
        <div class="max-w-7xl mx-auto flex justify-between items-center">
            <h1 class="text-2xl font-bold tracking-wide">AUTO RIDER - Admin Panel</h1>
            <div class="flex items-center space-x-4">
                <div class="text-right">
                    <div class="font-semibold text-lg"><?= htmlspecialchars($admin_name) ?></div>
                    <div class="text-sm text-gray-200"><?= htmlspecialchars($admin_email) ?></div>
                </div>
                <?php if ($admin_image && file_exists("uploads/admin_profiles/" . $admin_image)) { ?>
                    <img src="uploads/admin_profiles/<?= htmlspecialchars($admin_image) ?>" class="w-10 h-10 rounded-full border-2 border-white object-cover" alt="Profile">
                <?php } else { ?>
                    <div class="w-10 h-10 rounded-full bg-white text-blue-700 flex items-center justify-center font-bold border-2">
                        <?= $profile_letter ?>
                    </div>
                <?php } ?>
            </div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-6 py-8">
        <h2 class="text-3xl font-bold text-gray-800 mb-6">Dashboard Overview</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-blue-500">
                <p class="text-gray-500">Total Customers</p>
                <p class="text-3xl font-bold text-blue-600 mt-1"><?= $totalCustomers ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-green-500">
                <p class="text-gray-500">Appointments</p>
                <p class="text-3xl font-bold text-green-600 mt-1"><?= $totalAppointments ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-yellow-500">
                <p class="text-gray-500">Orders</p>
                <p class="text-3xl font-bold text-yellow-600 mt-1"><?= $totalOrders ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-purple-500">
                <p class="text-gray-500">Inventory Items</p>
                <p class="text-3xl font-bold text-purple-600 mt-1"><?= $totalInventory ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-indigo-500">
                <p class="text-gray-500">Technicians (Total)</p>
                <p class="text-3xl font-bold text-indigo-600 mt-1"><?= $totalTechnicians ?></p>
            </div>
            <div class="bg-white rounded-xl shadow p-5 border-t-4 border-red-500">
                <p class="text-gray-500">Busy Technicians</p>
                <p class="text-3xl font-bold text-red-600 mt-1"><?= $totalBusyTechnicians ?></p>
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-8">
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Sold Inventory Products</h3>
                <canvas id="pieChart" width="280" height="280"></canvas>
            </div>
            <div class="bg-white rounded-xl shadow p-6">
                <h3 class="text-xl font-semibold mb-4">Monthly Reports</h3>
                <canvas id="dashboardChart" height="100"></canvas>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <a href="manage_customers.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Customers</h3>
                <p class="text-gray-600">View, update, or delete customer records.</p>
            </a>
            <a href="view_appointment_admin.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Appointments</h3>
                <p class="text-gray-600">Oversee service appointments and schedules.</p>
            </a>
            <a href="manage_inventory.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Inventory</h3>
                <p class="text-gray-600">Add, update, or remove car accessories and parts.</p>
            </a>
            <a href="manage_category.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Categories</h3>
                <p class="text-gray-600">Add, update, or remove categories.</p>
            </a>
            <a href="manage_supplier.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Supplier</h3>
                <p class="text-gray-600">Add, update, or remove supplier records.</p>
            </a>
            <a href="add_service.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Services</h3>
                <p class="text-gray-600">Define and edit types of services offered.</p>
            </a>
            <a href="manage_orders.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Orders</h3>
                <p class="text-gray-600">Track customer orders and payments.</p>
            </a>
            <a href="manage_technician.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Manage Technician</h3>
                <p class="text-gray-600">Add, update, or remove Technician.</p>
            </a>
            <a href="generate_reports.php" class="bg-white rounded-xl shadow p-6 hover:bg-blue-50 transition">
                <h3 class="text-lg font-semibold">Generate Reports</h3>
                <p class="text-gray-600">View summaries of sales, appointments, and activity logs.</p>
            </a>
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
</body>
</html>
