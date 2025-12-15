<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin - Customers</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 font-sans">

    <!-- Main Container -->
    <div class="flex min-h-screen">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-900 text-white p-5">
            <h1 class="text-xl font-bold mb-6">Workshop Admin</h1>
            <nav>
                <ul>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Dashboard</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Appointments</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 bg-blue-700 rounded">Customers</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Technicians</a></li>
                    <li class="mb-4"><a href="#" class="block py-2 px-3 hover:bg-gray-700 rounded">Reports</a></li>
                </ul>
            </nav>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 p-6">
            <div class="bg-white p-6 rounded-lg shadow-lg">
                <h2 class="text-2xl font-bold text-gray-700">Customers</h2>

                <!-- Search & Filter -->
                <div class="flex flex-col md:flex-row justify-between items-center mt-4">
                    <input type="text" id="searchCustomer" placeholder="Search by customer name..." class="border p-2 rounded w-full md:w-1/3 mb-4 md:mb-0">
                    
                    <select id="statusFilter" class="border p-2 rounded w-full md:w-1/4">
                        <option value="all">All</option>
                        <option value="active">Active</option>
                        <option value="inactive">Inactive</option>
                    </select>
                </div>

                <!-- Customers Table -->
                <div class="overflow-x-auto mt-6">
                    <table class="w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-200">
                                <th class="border border-gray-300 px-4 py-2 text-left">Customer Name</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Car Number</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Car Type</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Phone</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Status</th>
                                <th class="border border-gray-300 px-4 py-2 text-center">Action</th>
                            </tr>
                        </thead>
                        <tbody id="customerTable">
                            <tr class="bg-gray-100">
                                <td class="border border-gray-300 px-4 py-2">John Doe</td>
                                <td class="border border-gray-300 px-4 py-2">ABC-1234</td>
                                <td class="border border-gray-300 px-4 py-2">Toyota Corolla</td>
                                <td class="border border-gray-300 px-4 py-2">+1 234 567 890</td>
                                <td class="border border-gray-300 px-4 py-2 text-green-600 font-semibold">Active</td>
                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-400">View</button>
                                    <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-400 ml-2">Edit</button>
                                </td>
                            </tr>
                            <tr>
                                <td class="border border-gray-300 px-4 py-2">Jane Smith</td>
                                <td class="border border-gray-300 px-4 py-2">XYZ-5678</td>
                                <td class="border border-gray-300 px-4 py-2">Honda Civic</td>
                                <td class="border border-gray-300 px-4 py-2">+1 987 654 321</td>
                                <td class="border border-gray-300 px-4 py-2 text-red-600 font-semibold">Inactive</td>
                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-400">View</button>
                                    <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-400 ml-2">Edit</button>
                                </td>
                            </tr>
                            <tr class="bg-gray-100">
                                <td class="border border-gray-300 px-4 py-2">Michael Brown</td>
                                <td class="border border-gray-300 px-4 py-2">LMN-9101</td>
                                <td class="border border-gray-300 px-4 py-2">Ford Mustang</td>
                                <td class="border border-gray-300 px-4 py-2">+1 456 789 012</td>
                                <td class="border border-gray-300 px-4 py-2 text-green-600 font-semibold">Active</td>
                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    <button class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-400">View</button>
                                    <button class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-400 ml-2">Edit</button>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
    </div>

</body>
</html>
