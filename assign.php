<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Assign Car - Workshop Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const slots = {
                "Slot 1": true,  // Available
                "Slot 2": false, // Full
                "Slot 3": true,  
                "Slot 4": false, 
                "Slot 5": true   
            };

            document.querySelectorAll(".slot-select").forEach(select => {
                Object.keys(slots).forEach(slot => {
                    const option = document.createElement("option");
                    option.value = slot;
                    option.textContent = slot;
                    if (!slots[slot]) {
                        option.disabled = true; // Disable full slots
                    }
                    select.appendChild(option);
                });
            });
        });
    </script>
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
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Assign Cars</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Technicians</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Reports</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <h2 class="text-2xl font-bold text-gray-700 mb-6">Assign Cars to Technicians</h2>

            <!-- Unassigned Cars Table -->
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Unassigned Cars</h3>
                <table class="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2">Customer</th>
                            <th class="border border-gray-300 px-4 py-2">Car Model</th>
                            <th class="border border-gray-300 px-4 py-2">License Plate</th>
                            <th class="border border-gray-300 px-4 py-2">Select Technician</th>
                            <th class="border border-gray-300 px-4 py-2">Select Slot</th>
                            <th class="border border-gray-300 px-4 py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-gray-100">
                            <td class="border border-gray-300 px-4 py-2">John Doe</td>
                            <td class="border border-gray-300 px-4 py-2">Toyota Corolla</td>
                            <td class="border border-gray-300 px-4 py-2">XYZ-1234</td>
                            <td class="border border-gray-300 px-4 py-2">
                                <select class="w-full p-2 border border-gray-300 rounded">
                                    <option value="">Select Technician</option>
                                    <option value="Mike Johnson">Mike Johnson</option>
                                    <option value="Chris Evans">Chris Evans</option>
                                    <option value="Sarah Lee">Sarah Lee</option>
                                </select>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <select class="slot-select w-full p-2 border border-gray-300 rounded">
                                    <option value="">Select Slot</option>
                                </select>
                            </td>
                            <td class="border border-gray-300 px-4 py-2">
                                <button class="bg-green-500 text-white px-3 py-1 rounded hover:bg-green-600">Assign</button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>

            <!-- Assigned Cars & Slots -->
            <div class="mt-8 bg-white p-6 rounded-lg shadow-lg">
                <h3 class="text-lg font-bold text-gray-700 mb-4">Assigned Cars & Slots</h3>
                <table class="w-full border-collapse border border-gray-200">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border border-gray-300 px-4 py-2">Customer</th>
                            <th class="border border-gray-300 px-4 py-2">Car Model</th>
                            <th class="border border-gray-300 px-4 py-2">License Plate</th>
                            <th class="border border-gray-300 px-4 py-2">Assigned Technician</th>
                            <th class="border border-gray-300 px-4 py-2">Slot</th>
                            <th class="border border-gray-300 px-4 py-2">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr class="bg-gray-100">
                            <td class="border border-gray-300 px-4 py-2">Alice Brown</td>
                            <td class="border border-gray-300 px-4 py-2">Ford Focus</td>
                            <td class="border border-gray-300 px-4 py-2">LMN-9876</td>
                            <td class="border border-gray-300 px-4 py-2">Chris Evans</td>
                            <td class="border border-gray-300 px-4 py-2 text-green-600 font-semibold">Slot 2</td>
                            <td class="border border-gray-300 px-4 py-2 text-yellow-600 font-semibold">Preparing</td>
                        </tr>
                        <tr>
                            <td class="border border-gray-300 px-4 py-2">David Wilson</td>
                            <td class="border border-gray-300 px-4 py-2">BMW X5</td>
                            <td class="border border-gray-300 px-4 py-2">QRS-4321</td>
                            <td class="border border-gray-300 px-4 py-2">Sarah Lee</td>
                            <td class="border border-gray-300 px-4 py-2 text-red-600 font-semibold">Slot 5</td>
                            <td class="border border-gray-300 px-4 py-2 text-blue-600 font-semibold">Waiting</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </main>
    </div>

</body>
</html>
