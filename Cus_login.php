<?php
session_start();
require 'dbconnection.php'; // Database connection

$errors = [];

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email    = trim($_POST['email'] ?? '');
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $errors[] = "Email and password are required.";
    } else {
        // Adjust column name: Profile_Image (case-sensitive in PHP array)
        $sql  = "SELECT CustomerID, FirstName, LastName, Email, PasswordHash, Profile_Image 
                 FROM Customer 
                 WHERE Email = ?";
        $stmt = $conn->prepare($sql);

        if ($stmt === false) {
            $errors[] = "Database error. Please try again later.";
        } else {
            $stmt->bind_param("s", $email);
            $stmt->execute();
            $result = $stmt->get_result();

            if ($result && $result->num_rows === 1) {
                $user = $result->fetch_assoc();

                // PasswordHash is assumed to be created by password_hash(...)
                if (password_verify($password, $user['PasswordHash'])) {

                    // Completely reset session so old 'root' values cannot leak in
                    session_regenerate_id(true);   // new session ID
                    $_SESSION = [];                // clear old data

                    $firstName = trim($user['FirstName'] ?? '');
                    $lastName  = trim($user['LastName'] ?? '');
                    $fullName  = trim($firstName . ' ' . $lastName);

                    if ($fullName === '') {
                        $fullName = $user['CustomerID']; // fallback if names empty
                    }

                    $_SESSION['customer_id']   = $user['CustomerID'];
                    $_SESSION['customer_name'] = $fullName;
                    $_SESSION['customer_email'] = $user['Email'];

                    // Use your profile image column; fallback if empty
                    $profileImage = trim($user['Profile_Image'] ?? '');
                    if ($profileImage === '') {
                        $profileImage = 'Image/user.png';
                    }
                    $_SESSION['customer_image'] = $profileImage;

                    // Flag to show welcome toast on Home.php
                    $_SESSION['login_success'] = true;

                    header("Location: Home.php");
                    exit();
                } else {
                    $errors[] = "Incorrect password. Please try again.";
                }
            } else {
                $errors[] = "No account found with this email.";
            }

            $stmt->close();
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-blue-50">

    <!-- Login Section -->
    <section class="flex items-center justify-center min-h-screen py-16">
        <div class="w-full max-w-4xl mx-auto grid grid-cols-1 md:grid-cols-2 gap-8">
            
            <!-- Left Side (Login Form) -->
            <div class="bg-white p-6 shadow-lg rounded-lg">
                <h2 class="text-2xl font-bold text-center text-gray-800 mb-4">Customer Login</h2>
                <p class="text-center text-gray-600 mb-6">Access your account to manage your services and bookings.</p>

                <!-- Error Messages -->
                <?php if (!empty($errors)): ?>
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
                        <ul>
                            <?php foreach ($errors as $error): ?>
                                <li><?= htmlspecialchars($error) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <!-- Login Form -->
                <form action="" method="POST" class="w-full max-w-sm mx-auto">
                    <div class="space-y-4">
                        <!-- Email -->
                        <div class="relative">
                            <label for="email" class="block text-sm font-medium text-gray-700">Email</label>
                            <input type="email" id="email" name="email" required class="mt-2 block w-full p-3 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your email">
                        </div>

                        <!-- Password -->
                        <div class="relative">
                            <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                            <input type="password" id="password" name="password" required class="mt-2 block w-full p-3 border border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" placeholder="Enter your password">
                        </div>

                        <!-- Login Button -->
                        <div>
                            <button type="submit" class="w-full py-2 bg-blue-600 text-white text-lg font-semibold rounded-md hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-opacity-50">
                                Login
                            </button>
                        </div>

                        <!-- Forgot Password Link -->
                        <div class="text-center mt-3">
                            <a href="request_password_reset.php" class="text-sm text-blue-600 hover:text-blue-800">Forgot Password?</a>
                        </div>
                    </div>
                </form>

                <!-- Sign Up Link -->
                <div class="text-center mt-4 text-sm text-gray-600">
                    <p>Don't have an account? <a href="Cus_Reg.php" class="text-blue-600 hover:text-blue-800">Sign up</a></p>
                </div>
            </div>

            <!-- Right Side (Image) -->
            <div class="hidden md:block">
                <img src="Image/Car3.jpg" alt="Login Image" class="w-full h-full object-cover rounded-lg shadow-lg">
            </div>
        </div>
    </section>

</body>
</html>
