<!-- request_password_reset.php -->
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Forgot Password</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 flex items-center justify-center h-screen">
  <div class="bg-white p-8 rounded shadow-md max-w-md w-full">
    <h1 class="text-2xl font-bold mb-4 text-center">Forgot Password</h1>
    <form action="reset_request_handler.php" method="POST" class="space-y-4">
      <div>
        <label for="email" class="block font-medium text-sm text-gray-700">Email Address</label>
        <input type="email" name="email" required class="w-full mt-1 border rounded px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500">
      </div>
      <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded">Send Reset Link</button>
    </form>
  </div>
</body>
</html>
