<!-- forgot_password.php -->
<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Forgot Password</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
    <div class="bg-white p-8 rounded shadow max-w-md w-full">
        <h2 class="text-2xl font-bold mb-4 text-center">Forgot Password</h2>
        <?php if (isset($_SESSION['reset_message'])): ?>
            <p class="text-green-600 mb-4"><?= $_SESSION['reset_message']; unset($_SESSION['reset_message']); ?></p>
        <?php endif; ?>

        <form method="POST" action="reset_request_handler.php">
            <label class="block mb-2">Email Address</label>
            <input type="email" name="email" required class="w-full border border-gray-300 p-2 rounded mb-4">
            <button type="submit" class="w-full bg-blue-600 text-white py-2 rounded hover:bg-blue-700">
                Send Reset Link
            </button>
        </form>
    </div>
</body>
</html>
