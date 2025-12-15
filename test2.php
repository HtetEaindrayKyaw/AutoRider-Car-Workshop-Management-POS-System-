<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
  <title>Admin Dashboard</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800 flex min-h-screen">

  <!-- Sidebar -->
  <aside class="w-64 bg-white shadow-md hidden md:block">
    <div class="p-6 border-b">
      <h1 class="text-2xl font-bold">CarWorkshop</h1>
    </div>
    <nav class="p-6 space-y-4 text-sm">
      <a href="#" class="block text-blue-600 font-medium">Dashboard</a>
      <a href="#" class="block hover:text-blue-600">Technicians</a>
      <a href="#" class="block hover:text-blue-600">Customers</a>
      <a href="#" class="block hover:text-blue-600">Service Requests</a>
      <a href="#" class="block hover:text-blue-600">Reports</a>
      <a href="#" class="block hover:text-blue-600">Settings</a>
    </nav>
  </aside>

  <!-- Main Panel -->
  <div class="flex-1 flex flex-col">

    <!-- Top Bar -->
    <header class="bg-white shadow p-4 flex justify-between items-center">
      <h2 class="text-xl font-semibold">Admin Dashboard</h2>
      <div class="flex items-center space-x-3">
        <span class="text-sm text-gray-600">Admin</span>
        <img src="https://i.pravatar.cc/40" class="w-8 h-8 rounded-full" alt="Avatar" />
      </div>
    </header>

    <!-- Dashboard Content -->
    <main class="p-6 space-y-6">

      <!-- Summary Cards -->
      <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">
        <div class="bg-white p-4 rounded shadow text-center">
          <h3 class="text-2xl font-bold">128</h3>
          <p class="text-sm text-gray-500">Total Jobs</p>
        </div>
        <div class="bg-white p-4 rounded shadow text-center">
          <h3 class="text-2xl font-bold">24</h3>
          <p class="text-sm text-gray-500">Active Technicians</p>
        </div>
        <div class="bg-white p-4 rounded shadow text-center">
          <h3 class="text-2xl font-bold">$12,430</h3>
          <p class="text-sm text-gray-500">Monthly Revenue</p>
        </div>
      </div>

      <!-- Recent Services Table -->
      <div class="bg-white p-4 rounded shadow">
        <h4 class="text-lg font-semibold mb-4">Recent Service Requests</h4>
        <table class="w-full text-sm table-auto">
          <thead class="bg-gray-50 text-left">
            <tr>
              <th class="p-2">Customer</th>
              <th class="p-2">Vehicle</th>
              <th class="p-2">Service</th>
              <th class="p-2">Date</th>
              <th class="p-2 text-right">Status</th>
            </tr>
          </thead>
          <tbody>
            <tr class="border-t hover:bg-gray-50">
              <td class="p-2">Sarah Connor</td>
              <td class="p-2">Toyota Corolla</td>
              <td class="p-2">Oil Change</td>
              <td class="p-2">Sept 23</td>
              <td class="p-2 text-right text-green-600">Completed</td>
            </tr>
            <tr class="border-t hover:bg-gray-50">
              <td class="p-2">Kyle Reese</td>
              <td class="p-2">Honda Accord</td>
              <td class="p-2">Brake Repair</td>
              <td class="p-2">Sept 22</td>
              <td class="p-2 text-right text-yellow-600">In Progress</td>
            </tr>
            <tr class="border-t hover:bg-gray-50">
              <td class="p-2">John Smith</td>
              <td class="p-2">Ford F-150</td>
              <td class="p-2">Tire Rotation</td>
              <td class="p-2">Sept 21</td>
              <td class="p-2 text-right text-gray-600">Pending</td>
            </tr>
          </tbody>
        </table>
      </div>

    </main>

  </div>

</body>
</html>
