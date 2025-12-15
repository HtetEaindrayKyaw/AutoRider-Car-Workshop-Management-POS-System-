<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Terms and Conditions - AUTO RIDER</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center p-4">
  <!-- Button to open modal -->
  <button onclick="document.getElementById('termsModal').classList.remove('hidden')"
          class="bg-blue-600 text-white px-6 py-3 rounded hover:bg-blue-700">
    View Terms and Conditions
  </button>

  <!-- Modal -->
  <!-- Terms & Conditions Modal -->
<div id="termsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
  <div class="bg-white max-w-3xl w-full rounded-lg shadow-lg overflow-hidden">
    <div class="flex justify-between items-center px-6 py-4 border-b">
      <h2 class="text-xl font-bold text-gray-800">Terms & Conditions</h2>
      <button onclick="toggleModal()" class="text-gray-500 hover:text-red-500 text-xl">&times;</button>
    </div>

    <div class="p-6 overflow-y-auto max-h-[70vh] space-y-4 text-sm text-gray-700">
      <p><strong>AUTO RIDER Car Workshop & POS System</strong></p>
      <p><em>Effective Date: [01-January-2025]</em></p>

      <p><strong>1. Introduction</strong><br>
      Welcome to AUTO RIDER. By using our car workshop services or accessing our digital platforms (website, POS, booking system), you agree to the following Terms and Conditions. These terms govern your use of our services, your rights, and responsibilities as a customer.</p>

      <p><strong>2. Acceptance of Terms</strong><br>
      By booking an appointment, creating an account, or engaging our services, you agree to comply with and be bound by these Terms and Conditions.</p>

      <p><strong>3. Services Provided</strong><br>
      AUTO RIDER provides vehicle repair and maintenance services including but not limited to oil changes, diagnostics, brake servicing, tire replacement, engine work, and more. Additional services may be available via our POS platform or appointment system.</p>

      <p><strong>4. Customer Responsibilities</strong><br>
      - Ensure your vehicle information is accurate when booking.<br>
      - Arrive on time for appointments or notify the workshop in case of delays or cancellations.<br>
      - Do not misuse, tamper, or abuse the system or property of the workshop.</p>

      <p><strong>5. Appointment Booking</strong><br>
      - Bookings can be made online or through the front desk.<br>
      - Late arrivals may be rescheduled or incur a delay.<br>
      - Cancellations should be made at least 24 hours in advance.</p>

      <p><strong>6. Payments and Refunds</strong><br>
      - All prices are quoted before service unless otherwise stated.<br>
      - Payments can be made via cash, card, or mobile payment at our POS.<br>
      - Refunds will only be processed for services not rendered or if agreed upon by management.</p>

      <p><strong>7. Warranty and Repairs</strong><br>
      - Certain services may come with a limited-time warranty.<br>
      - The warranty is void if third-party repairs are performed after our service.</p>

      <p><strong>8. Limitation of Liability</strong><br>
      AUTO RIDER shall not be held liable for indirect, incidental, or consequential damages arising from the use of our services or systems. This includes delays, loss of vehicle use, or inaccurate customer data.</p>

      <p><strong>9. Privacy and Data Use</strong><br>
      We respect your privacy. Your data is stored securely and only used to provide better service (e.g., bookings, receipts, communications). Refer to our Privacy Policy for full details.</p>

      <p><strong>10. Termination</strong><br>
      AUTO RIDER reserves the right to refuse or discontinue service to customers who violate these terms or behave abusively toward staff.</p>

      <p><strong>11. Changes to Terms</strong><br>
      We may revise these Terms and Conditions at any time. Customers will be notified of major changes via email or system announcement.</p>

      <p><strong>12. Contact</strong><br>
      AUTO RIDER Car Workshop<br>
      Phone: [Insert Phone Number]<br>
      Email: [Insert Support Email]<br>
      Address: [Insert Workshop Address]</p>

      <div class="text-right">
        <button onclick="toggleModal()" class="mt-4 bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Close</button>
      </div>
    </div>
  </div>
</div>

<!-- Trigger Button Example -->
<button onclick="toggleModal()" class="fixed bottom-4 right-4 z-50 px-4 py-2 bg-gray-800 text-white rounded shadow-md">Terms & Conditions</button>

<script>
  function toggleModal() {
    document.getElementById('termsModal').classList.toggle('hidden');
  }
</script>

</body>
</html>
