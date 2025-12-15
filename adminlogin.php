<?php
session_start();
require 'dbconnection.php';

$errors = [];

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = trim($_POST['email']);
    $password = $_POST['password'];

    if (empty($email) || empty($password)) {
        $errors[] = "Email and password are required.";
    } else {
        $stmt = $conn->prepare("SELECT UserID, FirstName, LastName, Email, PasswordHash, ProfileImage, Role FROM users WHERE Email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows == 1) {
            $admin = $result->fetch_assoc();

            if (password_verify($password, $admin['PasswordHash'])) {
                // ✅ Store session info after successful login
                $_SESSION['admin_id'] = $admin['UserID'];
                $_SESSION['admin_name'] = $admin['FirstName'] . ' ' . $admin['LastName'];
                $_SESSION['admin_email'] = $admin['Email'];
                $_SESSION['admin_image'] = $admin['ProfileImage'];
                $_SESSION['role'] = $admin['Role'];

                // ✅ Redirect based on role
                switch ($_SESSION['role']) {
                    case 'Technician':
                        header("Location: technician_dashboard.php");
                        break;
                    case 'Manager':
                        header("Location: admindashboard.php");
                        break;
                    case 'Front Desk Staff':
                        header("Location: Frontdeskdashboard.php");
                        break;
                    default:
                        header("Location: admindashboard.php");
                        break;
                }
                exit();
            } else {
                $errors[] = "Incorrect password.";
            }
        } else {
            $errors[] = "No admin account found.";
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Admin Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-br from-purple-100 to-purple-300">
  <div class="w-full max-w-5xl bg-white shadow-2xl rounded-2xl flex overflow-hidden">
    <!-- Left side (Form) -->
    <div class="w-full md:w-1/2 p-10">
      <h2 class="text-3xl font-bold text-gray-800 mb-2">User Login</h2>
      <p class="text-sm text-gray-500 mb-6">Sign in to manage the system</p>

      <form method="POST" class="space-y-5">
        <?php if (!empty($errors)): ?>
          <?php foreach ($errors as $error): ?>
            <p class="text-red-600 mb-2"><?= htmlspecialchars($error) ?></p>
          <?php endforeach; ?>
        <?php endif; ?>

        <div>
          <label class="block text-sm font-medium text-gray-700">Email</label>
          <input type="email" name="email" placeholder="admin@example.com" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Password</label>
          <div class="relative">
            <input type="password" name="password" id="password" placeholder="••••••••" class="w-full mt-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-400" required>
            <button type="button" onclick="togglePassword()" class="absolute right-3 top-1/2 transform -translate-y-1/2 text-sm text-purple-500">Show</button>
          </div>
        </div>

         <div class="text-center mt-3">
                            <a href="request_password_reset.php" class="text-sm text-blue-600 hover:text-blue-800">Forgot Password?</a>
                        </div>

        <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded-lg hover:bg-purple-700 transition">Login</button>
      </form>
    </div>

    <!-- Right side (Image/Illustration) -->
    <div class="hidden md:block md:w-1/2 bg-purple-200 flex items-center justify-center relative">
      <div class="w-3/4">
        <img src="Image/Admin.png" alt="3D Illustration" class="w-full">
      </div>
    </div>
  </div>

  <script>
    function togglePassword() {
      const input = document.getElementById('password');
      input.type = input.type === 'password' ? 'text' : 'password';
    }
  </script>
</body>
</html>

