<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Waiting Room</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <script>
    const waitTime = 3 * 60 * 1000; // 3 minutes in milliseconds

    // Start the waiting room timer
    function startWaitingRoom() {
      const timerElement = document.getElementById('timer');
      let timeLeft = 180; // 3 minutes in seconds

      const timerInterval = setInterval(() => {
        const minutes = Math.floor(timeLeft / 60);
        const seconds = timeLeft % 60;
        timerElement.textContent = `${minutes}:${seconds < 10 ? '0' : ''}${seconds}`;
        timeLeft--;

        if (timeLeft < 0) {
          clearInterval(timerInterval);
          // Redirect to login page after waiting period
          window.location.href = "Cus_login.php"; // Change to your login page
        }
      }, 1000);
    }

    // Initialize waiting room timer on page load
    window.onload = startWaitingRoom;
  </script>
  <style>
    /* Custom animations with Tailwind CSS */
    @tailwind base;
    @tailwind components;
    @tailwind utilities;

    @keyframes pulse-reduce {
      0%, 100% {
        transform: scale(1);
        opacity: 1;
      }
      50% {
        transform: scale(0.5);
        opacity: 0.8;
      }
    }

    .pulse-circle {
      animation: pulse-reduce 2s ease-in-out infinite;
    }
  </style>
</head>
<body class="bg-gray-100 flex items-center justify-center min-h-screen">
  <!-- Waiting Room -->
  <div id="waitingRoom" class="fade-in flex flex-col items-center justify-center bg-blue-100 p-8 rounded-lg shadow-md w-full max-w-md">
    <h2 class="text-2xl font-semibold text-blue-800 mb-4 animate-pulse">Please Wait...</h2>
    <p class="text-blue-700 mb-4 text-center">
      You have exceeded the maximum login attempts. Please wait for 
      <span id="timer" class="font-bold text-lg">3:00</span> before trying again.
    </p>
    <!-- Animated Shrinking and Expanding Circle -->
    <div class="relative flex items-center justify-center w-32 h-32 mb-6">
      <div class="w-full h-full bg-blue-500 rounded-full pulse-circle"></div>
    </div>
    <p class="text-gray-700 text-sm text-center">You will be redirected to the login page shortly.</p>
  </div>
</body>
</html>
