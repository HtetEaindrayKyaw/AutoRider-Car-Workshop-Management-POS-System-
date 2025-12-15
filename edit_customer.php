<?php
// File: C:/xampp/htdocs/Test_Tai/edit_customer.php
require 'dbconnection.php';
session_start();

// Show PHP errors during dev only
error_reporting(E_ALL);
ini_set('display_errors', '1');

if (!isset($_SESSION['admin_id'])) {
    header('Location: adminlogin.php');
    exit();
}

// Validate id (CustomerID is VARCHAR(10) per schema)
$customer_id = isset($_GET['id']) ? trim($_GET['id']) : '';
if ($customer_id === '') {
    http_response_code(400);
    die('Invalid customer ID.');
}

// Helper to render error inline instead of die() on POST
function render_with_error(mysqli $conn, string $customer_id, string $message, array $posted = []) : void {
    // Re-fetch current row for form repopulation
    $stmt = $conn->prepare('SELECT * FROM customer WHERE CustomerID = ?');
    $stmt->bind_param('s', $customer_id);
    $stmt->execute();
    $result = $stmt->get_result();
    $customer = $result->fetch_assoc();
    $stmt->close();

    if (!$customer) {
        http_response_code(404);
        die('No customer found with that ID.');
    }

    // Override with posted values so user sees what they tried
    foreach (['FirstName' => 'first_name', 'LastName' => 'last_name', 'Email' => 'email', 'PhoneNumber' => 'phone'] as $col => $postKey) {
        if (isset($posted[$postKey])) {
            $customer[$col] = $posted[$postKey];
        }
    }

    // Minimal inline template (same Tailwind as original)
    ?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <title>Edit Customer</title>
        <script src="https://cdn.tailwindcss.com"></script>
    </head>
    <body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-6">
        <h1 class="text-2xl font-bold mb-4">Edit Customer</h1>
        <div class="mb-4 p-3 bg-red-50 border border-red-200 text-red-700 rounded">
            <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8'); ?>
        </div>
        <form method="POST" class="bg-white p-6 rounded shadow-md max-w-xl mx-auto">
            <div class="mb-4">
                <label class="block font-semibold mb-1">First Name</label>
                <input type="text" name="first_name" value="<?= htmlspecialchars($customer['FirstName']) ?>" required class="w-full px-4 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Last Name</label>
                <input type="text" name="last_name" value="<?= htmlspecialchars($customer['LastName']) ?>" required class="w-full px-4 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Email</label>
                <input type="email" name="email" value="<?= htmlspecialchars($customer['Email']) ?>" required class="w-full px-4 py-2 border rounded">
            </div>
            <div class="mb-4">
                <label class="block font-semibold mb-1">Phone</label>
                <input type="text" name="phone" value="<?= htmlspecialchars($customer['PhoneNumber']) ?>" required class="w-full px-4 py-2 border rounded">
            </div>
            <div class="flex justify-between">
                <a href="manage_customers.php" class="text-blue-600 hover:underline">Cancel</a>
                <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Changes</button>
            </div>
        </form>
    </div>
    </body>
    </html>
    <?php
    exit();
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Normalize inputs
    $first_name = trim($_POST['first_name'] ?? '');
    $last_name  = trim($_POST['last_name'] ?? '');
    $email_raw  = trim($_POST['email'] ?? '');
    $email      = strtolower($email_raw); // why: enforce consistent uniqueness
    $phone      = trim($_POST['phone'] ?? '');

    if ($first_name === '' || $last_name === '' || $email === '' || $phone === '') {
        render_with_error($conn, $customer_id, 'All fields are required.', $_POST);
    }

    // Fetch existing row
    $stmt = $conn->prepare('SELECT Email FROM customer WHERE CustomerID = ?');
    $stmt->bind_param('s', $customer_id);
    $stmt->execute();
    $existing = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$existing) {
        http_response_code(404);
        die('Customer not found.');
    }

    $existing_email = strtolower(trim($existing['Email']));

    // If email changed (case-insensitive), check for duplicates in other rows
    if ($email !== $existing_email) {
        $stmt = $conn->prepare('SELECT CustomerID FROM customer WHERE Email = ? AND CustomerID <> ? LIMIT 1');
        $stmt->bind_param('ss', $email, $customer_id);
        $stmt->execute();
        $dup = $stmt->get_result()->fetch_assoc();
        $stmt->close();

        if ($dup) {
            render_with_error($conn, $customer_id, 'Email is already in use by another customer.', $_POST);
        }
    }

    // Transaction for safety
    $conn->begin_transaction();
    try {
        $stmt = $conn->prepare('UPDATE customer SET FirstName = ?, LastName = ?, Email = ?, PhoneNumber = ? WHERE CustomerID = ?');
        $stmt->bind_param('sssss', $first_name, $last_name, $email, $phone, $customer_id);
        $stmt->execute();
        $stmt->close();
        $conn->commit();
    } catch (mysqli_sql_exception $e) {
        $conn->rollback();
        // 1062 = duplicate key; show friendly message
        if ($e->getCode() === 1062) {
            render_with_error($conn, $customer_id, 'Email must be unique. Another account already uses this email.', $_POST);
        }
        throw $e; // rethrow other DB errors
    }

    header('Location: manage_customers.php');
    exit();
}

// Initial GET: fetch customer and render form
$stmt = $conn->prepare('SELECT * FROM customer WHERE CustomerID = ?');
$stmt->bind_param('s', $customer_id);
$stmt->execute();
$result = $stmt->get_result();
$customer = $result->fetch_assoc();
$stmt->close();

if (!$customer) {
    http_response_code(404);
    die('No customer found with ID ' . htmlspecialchars($customer_id, ENT_QUOTES, 'UTF-8'));
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Customer</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
<div class="container mx-auto px-4 py-6">
    <h1 class="text-2xl font-bold mb-6">Edit Customer</h1>

    <form method="POST" class="bg-white p-6 rounded shadow-md max-w-xl mx-auto">
        <div class="mb-4">
            <label class="block font-semibold mb-1">First Name</label>
            <input type="text" name="first_name" value="<?= htmlspecialchars($customer['FirstName']) ?>" required class="w-full px-4 py-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Last Name</label>
            <input type="text" name="last_name" value="<?= htmlspecialchars($customer['LastName']) ?>" required class="w-full px-4 py-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($customer['Email']) ?>" required class="w-full px-4 py-2 border rounded">
        </div>
        <div class="mb-4">
            <label class="block font-semibold mb-1">Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($customer['PhoneNumber']) ?>" required class="w-full px-4 py-2 border rounded">
        </div>

        <div class="flex justify-between">
            <a href="manage_customers.php" class="text-blue-600 hover:underline">Cancel</a>
            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">Save Changes</button>
        </div>
    </form>
</div>
</body>
</html>
