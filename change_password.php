<?php
// File: profile_edit.php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: login.php");
    exit;
}

$customerId = $_SESSION['customer_id'];
$errors = [];
$success = false;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
   // Always reload current data to show after POST
$stmt = $conn->prepare("SELECT FirstName, LastName, Email, Address, profile_Image FROM Customer WHERE CustomerID=?");
$stmt->bind_param("i", $customerId);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();


    $imagePath = null;
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] === UPLOAD_ERR_OK) {
        $finfo = new finfo(FILEINFO_MIME_TYPE);
        $mime = $finfo->file($_FILES['profile_image']['tmp_name']);
        $validMimes = ['image/jpeg', 'image/png'];

        if (!in_array($mime, $validMimes)) {
            $errors[] = "Invalid image format.";
        } else {
            $imageInfo = getimagesize($_FILES['profile_image']['tmp_name']);
            if ($imageInfo === false) {
                $errors[] = "Invalid image file.";
            } else {
                $imagePath = 'uploads/' . uniqid() . '_' . basename($_FILES['profile_image']['name']);
                move_uploaded_file($_FILES['profile_image']['tmp_name'], $imagePath);
            }
        }
    }

    $checkStmt = $conn->prepare("SELECT CustomerID FROM Customer WHERE Email = ? AND CustomerID != ?");
    $checkStmt->bind_param("si", $email, $customerId);
    $checkStmt->execute();
    $checkStmt->store_result();

    if ($checkStmt->num_rows > 0) {
        $errors[] = "Email is already taken by another account.";
    }

    if (empty($errors)) {
        try {
            if ($imagePath) {
                $sql = "UPDATE Customer SET FirstName=?, LastName=?, Email=?, Address=?, profile_Image=? WHERE CustomerID=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("sssssi", $firstName, $lastName, $email, $address, $imagePath, $customerId);
            } else {
                $sql = "UPDATE Customer SET FirstName=?, LastName=?, Email=?, Address=? WHERE CustomerID=?";
                $stmt = $conn->prepare($sql);
                $stmt->bind_param("ssssi", $firstName, $lastName, $email, $address, $customerId);
            }

            $stmt->execute();

            $_SESSION['customer_name'] = $firstName . ' ' . $lastName;
            if ($imagePath) {
                $_SESSION['profile_image'] = $imagePath;
            }

            $success = true;
        } catch (mysqli_sql_exception $e) {
            if (strpos($e->getMessage(), 'Duplicate entry') !== false) {
                $errors[] = "This email is already in use by another account.";
            } else {
                $errors[] = "Something went wrong. Please try again.";
            }
        }
    }
} else {
    $stmt = $conn->prepare("SELECT FirstName, LastName, Email, Address, profile_Image FROM Customer WHERE CustomerID=?");
    $stmt->bind_param("i", $customerId);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result->fetch_assoc();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Edit Profile</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <header class="bg-black text-white py-4 px-6 flex items-center justify-between">
        <div class="font-bold text-xl">NEW CONNECT</div>
        <div class="text-sm">Welcome, <?= htmlspecialchars($_SESSION['customer_name'] ?? '') ?></div>
    </header>

    <main class="max-w-5xl mx-auto mt-8 bg-white rounded-xl shadow-lg p-6">
        <?php if ($success): ?>
            <div id="success-popup" class="fixed top-6 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-4 py-2 rounded shadow">
                Profile updated successfully.
            </div>
            <script>
                setTimeout(() => document.getElementById('success-popup')?.remove(), 3000);
            </script>
        <?php endif; ?>

        <div class="flex items-start space-x-6">
            <div class="w-1/4 text-center">
                <label for="imageInput">
                    <img id="preview" src="<?= htmlspecialchars($user['profile_Image'] ?? 'default.jpg') ?>" alt="Profile Image" class="rounded-full w-32 h-32 object-cover mx-auto cursor-pointer hover:opacity-80 transition">
                </label>
                <input type="file" id="imageInput" name="profile_image" class="hidden" form="editForm">
                <p class="mt-2 font-semibold text-lg"> <?= htmlspecialchars($user['FirstName'] . ' ' . $user['LastName']) ?> </p>
                <p class="text-sm text-gray-500">Click image to change</p>
            </div>
            <div class="w-3/4">
                <h2 class="text-2xl font-bold mb-4 border-b pb-2">Edit Profile</h2>
                <?php if (!empty($errors)): ?>
                    <div class="mb-4 p-4 bg-red-100 text-red-700 rounded">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form id="editForm" method="POST" enctype="multipart/form-data" class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium">First Name</label>
                        <input type="text" name="first_name" value="<?= htmlspecialchars($user['FirstName'] ?? '') ?>" required class="mt-1 p-2 border w-full rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Last Name</label>
                        <input type="text" name="last_name" value="<?= htmlspecialchars($user['LastName'] ?? '') ?>" required class="mt-1 p-2 border w-full rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Email</label>
                        <input type="email" name="email" value="<?= htmlspecialchars($user['Email'] ?? '') ?>" required class="mt-1 p-2 border w-full rounded">
                    </div>
                    <div>
                        <label class="block text-sm font-medium">Address</label>
                        <input type="text" name="address" value="<?= htmlspecialchars($user['Address'] ?? '') ?>" class="mt-1 p-2 border w-full rounded">
                    </div>
                    <div class="col-span-2">
                        <button type="submit" class="bg-blue-600 text-white py-2 px-4 rounded hover:bg-blue-700">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </main>

    <script>
        const imageInput = document.getElementById('imageInput');
        const preview = document.getElementById('preview');

        imageInput.addEventListener('change', function (e) {
            const file = e.target.files[0];
            if (file) {
                preview.src = URL.createObjectURL(file);
            }
        });
    </script>
</body>
</html>
