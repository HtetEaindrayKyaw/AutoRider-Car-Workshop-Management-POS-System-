<?php
require 'dbconnection.php';
session_start();

// Step 1: Check if token is provided
if (!isset($_GET['token']) && !isset($_POST['token'])) {
    die("Invalid or missing token.");
}

// Step 2: Get token from GET or POST
$token = $_GET['token'] ?? $_POST['token'];
$errors = [];
$success = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];

    // Step 3: Validate password fields
    if (empty($newPassword) || empty($confirmPassword)) {
        $errors[] = "Both password fields are required.";
    } elseif ($newPassword !== $confirmPassword) {
        $errors[] = "Passwords do not match.";
    } elseif (strlen($newPassword) < 6) {
        $errors[] = "Password must be at least 6 characters.";
    }

    if (empty($errors)) {
        // Step 4: Verify token
        $stmt = $conn->prepare("SELECT CustomerID, TokenExpiry FROM Customer WHERE ResetToken = ?");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        $customer = $result->fetch_assoc();
        $stmt->close();

        if (!$customer) {
            $errors[] = "Invalid token.";
        } elseif (strtotime($customer['TokenExpiry']) < time()) {
            $errors[] = "Token has expired.";
        } else {
            // Step 5: Hash and update password
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            $update = $conn->prepare("UPDATE Customer SET PasswordHash = ?, ResetToken = NULL, TokenExpiry = NULL WHERE CustomerID = ?");
            $update->bind_param("ss", $hashedPassword, $customer['CustomerID']);
            $update->execute();

            $success = "✅ Your password has been updated successfully.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Reset Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-bold text-center mb-6 text-gray-800">🔒 Reset Password</h2>

    <?php if (!empty($errors)): ?>
      <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-2 rounded mb-4">
        <ul>
          <?php foreach ($errors as $e): ?>
            <li><?= htmlspecialchars($e) ?></li>
          <?php endforeach; ?>
        </ul>
      </div>
    <?php endif; ?>

    <?php if ($success): ?>
      <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-2 rounded mb-4">
        <?= $success ?>
        <br><br>
        <a href="Cus_login.php" class="text-blue-600 underline">Go to login</a>
      </div>
    <?php else: ?>
      <form method="POST" class="space-y-4">
        <input type="hidden" name="token" value="<?= htmlspecialchars($token) ?>">

        <div>
          <label class="block text-sm font-medium text-gray-700">New Password</label>
          <input type="password" name="password" class="w-full mt-1 p-2 border border-gray-300 rounded" required>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700">Confirm Password</label>
          <input type="password" name="confirm_password" class="w-full mt-1 p-2 border border-gray-300 rounded" required>
        </div>

        <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
          🔐 Reset Password
        </button>
      </form>
    <?php endif; ?>
  </div>
</body>
</html>
