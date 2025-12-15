<?php
session_start();
require 'dbconnection.php';

$errors = [];
$success = '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $firstName = trim($_POST['first_name']);
    $lastName = trim($_POST['last_name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone']);
    $role = $_POST['role'] ?? 'Front Desk Staff';
    $password = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    $profileImageName = null;

    // Image Upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $targetDir = "uploads/admin_profiles/";
        $ext = pathinfo($_FILES["profile_image"]["name"], PATHINFO_EXTENSION);
        $profileImageName = time() . "_" . uniqid() . "." . $ext;
        move_uploaded_file($_FILES["profile_image"]["tmp_name"], $targetDir . $profileImageName);
    }

    // Validations
    if (empty($firstName) || empty($lastName) || empty($email) || empty($password) || empty($confirmPassword)) {
        $errors[] = "All required fields must be filled.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = "Invalid email format.";
    } elseif ($password !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    } else {
        // Check if user already exists
        $stmt = $conn->prepare("SELECT UserID FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $stmt->store_result();

        if ($stmt->num_rows > 0) {
            $errors[] = "A user with this email already exists.";
        } else {
            // Insert user
            $hashedPassword = password_hash($password, PASSWORD_BCRYPT);
            $insert = $conn->prepare("INSERT INTO users (FirstName, LastName, Email, Phone, PasswordHash, ProfileImage, Role) VALUES (?, ?, ?, ?, ?, ?, ?)");
            $insert->bind_param("sssssss", $firstName, $lastName, $email, $phone, $hashedPassword, $profileImageName, $role);

            if ($insert->execute()) {
                // Fetch auto-generated formatted UserID
                $getUserId = $conn->prepare("SELECT UserID FROM users WHERE Email = ?");
                $getUserId->bind_param("s", $email);
                $getUserId->execute();
                $getUserId->bind_result($userId);
                $getUserId->fetch();
                $getUserId->close();

                // Insert into technicians if applicable
                if ($role === 'Technician') {
                    $specialization = $_POST['specialization'] ?? 'General';
                    $availability = $_POST['availability'] ?? 'Available';

                  $insertTech = $conn->prepare("INSERT INTO technician (TechnicianID, FirstName, LastName, PhoneNumber, Email, Specialization, AvailabilityStatus, UserID) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");
                    $insertTech->bind_param("ssssssss", $userId, $firstName, $lastName, $phone, $email, $specialization, $availability, $userId);

                    $insertTech->execute();
                    $insertTech->close();
                }

                $success = "User registered successfully!";
            } else {
                $errors[] = "Something went wrong while creating the user.";
            }

            $insert->close();
        }
        $stmt->close();
    }
}
?>





<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Registration</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
    function toggleSpecializationField() {
        const role = document.querySelector('[name="role"]').value;
        const show = role === 'Technician';
        document.getElementById('specializationField').style.display = show ? 'block' : 'none';
        document.getElementById('availabilityField').style.display = show ? 'block' : 'none';
    }

    function validatePasswordStrength(password) {
        const regex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
        return regex.test(password);
    }

    document.addEventListener("DOMContentLoaded", function () {
        const form = document.querySelector("form");
        form.addEventListener("submit", function (e) {
            const pwd = document.querySelector('[name="password"]').value;
            if (!validatePasswordStrength(pwd)) {
                e.preventDefault();
                alert("Password must be at least 8 characters long and include 1 uppercase letter, 1 number, and 1 special character.");
            }
        });
    });
    </script>
</head>
<body class="bg-gradient-to-br from-purple-100 to-purple-300">
<div class="flex items-center justify-center min-h-screen">
    <div class="bg-white shadow-md rounded-lg w-full max-w-4xl grid grid-cols-1 md:grid-cols-2 overflow-hidden">

        <div class="bg-[#B57BD1] text-white p-10">
            <h2 class="text-2xl font-bold mb-4">INFOMATION</h2>
            <p class="text-l leading-relaxed mb-6">
                Welcome to the Car Workshop & POS Management System. This platform is designed for administrators, front desk staff, and technicians to collaboratively manage workshop operations, staff coordination, customer appointments, and point-of-sale activities.
            </p>
            <p class="text-l italic mb-6">
                Admins can oversee users, services, and sales reports. Front desk staff can handle customer bookings and invoicing. Technicians can track assigned jobs and update service statuses in real-time.
            </p>
            <a href="adminlogin.php" class="bg-white text-black px-4 py-2 rounded shadow hover:bg-gray-100 font-semibold inline-block">Have An Account</a>
        </div>

        <form method="POST" enctype="multipart/form-data" class="bg-white p-10">
            <h2 class="text-xl font-bold text-gray-700 mb-6">REGISTER FORM</h2>

            <?php foreach ($errors as $error): ?>
                <p class="text-red-600 text-sm mb-2"><?= htmlspecialchars($error) ?></p>
            <?php endforeach; ?>

            <?php if ($success): ?>
            <div id="successModal" class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-50 z-50">
                <div class="bg-white p-6 rounded shadow-lg text-center transform scale-95 opacity-0 transition duration-300" id="modalBox">
                    <h3 class="text-lg font-semibold mb-2 text-green-600">Success!</h3>
                    <p class="text-gray-700 mb-4"><?= $success ?></p>
                    <button onclick="document.getElementById('successModal').remove();" class="bg-green-600 text-white px-4 py-2 rounded">OK</button>
                </div>
            </div>
            <script>
            window.onload = function () {
                const box = document.getElementById("modalBox");
                setTimeout(() => {
                    box.classList.remove("scale-95", "opacity-0");
                    box.classList.add("scale-100", "opacity-100");
                }, 100);
            };
            </script>
            <?php endif; ?>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div><input type="text" name="first_name" placeholder="First Name" class="w-full px-3 py-2 border rounded" required></div>
                <div><input type="text" name="last_name" placeholder="Last Name" class="w-full px-3 py-2 border rounded" required></div>
            </div>
            <div class="mt-4"><input type="email" name="email" placeholder="Your Email" class="w-full px-3 py-2 border rounded" required></div>
            <div class="mt-4"><input type="text" name="phone" placeholder="Phone" class="w-full px-3 py-2 border rounded"required></div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                <div><input type="password" name="password" placeholder="Password" class="w-full px-3 py-2 border rounded" required></div>
                <div><input type="password" name="confirm_password" placeholder="Confirm Password" class="w-full px-3 py-2 border rounded" required></div>
            </div>
            <div class="mt-4">
               <select name="role" class="w-full px-3 py-2 border rounded" required onchange="toggleSpecializationField()">
    <option value="" disabled selected>Select your Role</option>
    <option value="Manager">Manager</option>
    <option value="Staff">Front Desk Staff</option>
    <option value="Technician">Technician</option>
</select>

            </div>
            <div class="mt-4 hidden" id="specializationField">
                <input type="text" name="specialization" placeholder="Specialization" class="w-full px-3 py-2 border rounded">
            </div>
            <div class="mt-4 hidden" id="availabilityField">
                <select name="availability" class="w-full px-3 py-2 border rounded">
                    <option value="Available">Available</option>
                    <option value="Busy">Busy</option>
                </select>
            </div>
            <div class="mt-4">
                <input type="file" name="profile_image" accept="image/*" class="w-full" required>
            </div>
            <div class="mt-4">
                <label class="inline-flex items-center">
                    <input type="checkbox" required class="form-checkbox text-blue-600">
                    <span class="ml-2 text-sm">I agree to the <a href="terms&condition.php" class="text-blue-600 hover:underline">Terms and Conditions</a></span>
                </label>
            </div>
            <button type="submit" class="mt-6 w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">Register</button>
        </form>
    </div>
</div>
</body>
</html>
