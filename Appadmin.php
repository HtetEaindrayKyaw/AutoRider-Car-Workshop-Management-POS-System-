<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Appointments</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Main Container -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-5">
            <h1 class="text-xl font-bold mb-6">Admin Dashboard</h1>
            <nav>
                <ul>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Dashboard</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Appointments</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Technicians</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Customers</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Reports</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Settings</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h2 class="text-2xl font-bold text-gray-700 mb-6">Appointment Management</h2>

            <!-- Appointment Table -->
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Appointments</h3>
                <table class="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2">Customer</th>
                            <th class="border border-gray-300 px-4 py-2">Service</th>
                            <th class="border border-gray-300 px-4 py-2">Technician</th>
                            <th class="border border-gray-300 px-4 py-2">Slot</th>
                            <th class="border border-gray-300 px-4 py-2">Status</th>
                            <th class="border border-gray-300 px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-gray-100">
                            <td class="border border-gray-300 px-4 py-2">John Doe</td>
                            <td class="border border-gray-300 px-4 py-2">Oil Change</td>
                            <td class="border border-gray-300 px-4 py-2">Mike Johnson</td>
                            <td class="border border-gray-300 px-4 py-2 text-green-600 font-semibold">Slot 3 (Preparing)</td>
                            <td class="border border-gray-300 px-4 py-2 text-yellow-600 font-semibold">In Progress</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <button class="bg-blue-500 text-white px-3 py-1 rounded">View</button>
                            </td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">Jane Smith</td>
                            <td class="border border-gray-300 px-4 py-2">Brake Repair</td>
                            <td class="border border-gray-300 px-4 py-2">Chris Evans</td>
                            <td class="border border-gray-300 px-4 py-2 text-red-600 font-semibold">Slot 5 (Waiting)</td>
                            <td class="border border-gray-300 px-4 py-2 text-blue-600 font-semibold">Scheduled</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <button class="bg-blue-500 text-white px-3 py-1 rounded">View</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Customer and Appointment Details -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mt-8">
                <!-- Appointment Details -->
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold text-gray-700 mb-4">Appointment Details</h3>
                    <form>
                        <div class="mb-4">
                            <label class="block text-gray-600">Customer Name</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="John Doe" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-600">Service</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="Oil Change" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-600">Technician</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="Mike Johnson" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-600">Slot</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="Slot 3 (Preparing)" readonly>
                        </div>
                    </form>
                </div>

                <!-- Car Details -->
                <div class="bg-white p-6 rounded-lg shadow-lg">
                    <h3 class="text-lg font-bold text-gray-700 mb-4">Car Details</h3>
                    <form>
                        <div class="mb-4">
                            <label class="block text-gray-600">Car Model</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="Toyota Corolla" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-600">License Plate</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="XYZ-1234" readonly>
                        </div>
                        <div class="mb-4">
                            <label class="block text-gray-600">Status</label>
                            <input type="text" class="w-full p-2 border border-gray-300 rounded" value="In Progress" readonly>
                        </div>
                        <div class="mt-4">
                            <button class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                                Mark as Completed
                            </button>
                        </div>
                    </form>
                </div>
            </div>

        </main>
    </div>

</body>
</html>
