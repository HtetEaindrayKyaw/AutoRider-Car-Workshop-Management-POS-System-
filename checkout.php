<?php
// checkout.php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

$cartItems = [];
$total = 0;

if (!empty($_SESSION['cart'])) {
    $ids = array_map(function($id) use ($conn) {
        return "'" . $conn->real_escape_string($id) . "'";
    }, array_keys($_SESSION['cart']));
    $idList = implode(',', $ids);

    $result = $conn->query("SELECT * FROM inventory WHERE ProductID IN ($idList)");

    $today = date('Y-m-d');

    while ($row = $result->fetch_assoc()) {
        $pid = $row['ProductID'];
        if (!isset($_SESSION['cart'][$pid])) continue;

        $qty = $_SESSION['cart'][$pid];

        $promoQ = $conn->query("
            SELECT DiscountPercent 
            FROM promotiondetails pd 
            JOIN promotion p ON pd.PromotionID = p.PromotionID 
            WHERE pd.ProductID = '{$conn->real_escape_string($pid)}' 
              AND p.StartDate <= '$today' 
              AND p.EndDate >= '$today' 
            LIMIT 1
        ");

        $discount = ($promoQ && $promoQ->num_rows > 0) ? $promoQ->fetch_assoc()['DiscountPercent'] : null;

        $row['OriginalPrice'] = $row['Price'];

        if ($discount) {
            $row['DiscountPercent'] = $discount;
            $row['Price'] = round($row['Price'] * (1 - $discount / 100), 2);
        }

        $row['quantity'] = $qty;
        $cartItems[] = $row;
        $total += $row['Price'] * $qty;
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Checkout</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 py-10">
  <div class="max-w-4xl mx-auto bg-white p-6 rounded shadow">
    <h1 class="text-2xl font-bold mb-6">Checkout Summary</h1>

    <?php if (!empty($cartItems)): ?>
     <table class="w-full mb-8">
          <thead>
            <tr class="text-left border-b">
              <!-- <th class="p-2">Image</th> -->
              <th class="p-2">Product</th>
              <th class="p-2">Price</th>
              <th class="p-2">Quantity</th>
              <th class="p-2">Subtotal</th>
            </tr>
          </thead>
          <tbody>
              <?php foreach ($cartItems as $item): ?>
                <tr class="border-t">
                 <!--  <td class="p-2">
                    <img src="uploads/products/<?= htmlspecialchars($item['Image1']) ?>" alt="Product Image" class="w-16 h-16 object-contain">
                  </td> -->
                  <td class="p-2"><?= htmlspecialchars($item['ProductName']) ?></td>
                  <td class="p-2">\$<?= number_format($item['Price'], 2) ?></td>
                  <td class="p-2">
                    x<?= $item['quantity'] ?>
                    <input type="hidden" name="items[<?= $item['ProductID'] ?>][qty]" value="<?= $item['quantity'] ?>">
                    <input type="hidden" name="items[<?= $item['ProductID'] ?>][price]" value="<?= $item['Price'] ?>">
                  </td>
                  <td class="p-2">
                    <?php if (isset($item['DiscountPercent'])): ?>
                      <span class="text-green-700 font-semibold">
                        \$<?= number_format($item['Price'] * $item['quantity'], 2) ?>
                      </span><br>
                      <span class="text-gray-400 line-through text-sm">
                        \$<?= number_format($item['OriginalPrice'] * $item['quantity'], 2) ?>
                      </span><br>
                      <span class="text-red-500 text-xs">
                        Promo <?= number_format($item['DiscountPercent'], 2) ?>%
                      </span>
                    <?php else: ?>
                      \$<?= number_format($item['Price'] * $item['quantity'], 2) ?>
                    <?php endif; ?>
                  </td>
                </tr>
              <?php endforeach; ?>
            </tbody>
        </table>

      <div class="text-right mb-6">
        <span class="text-xl font-bold">Total: \$<?= number_format($total, 2) ?></span>
      </div>

      <form action="Confirm_checkout.php" method="POST" onsubmit="return validatePaymentInputs()">
        <input type="hidden" name="total" value="<?= $total ?>">

        <h2 class="text-lg font-semibold mb-2">Delivery Information</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
          <input type="text" name="receiver_name" placeholder="Receiver Name" class="p-2 border rounded" required>
          <input type="text" name="phone_number" placeholder="Phone Number" class="p-2 border rounded" required>
          <select name="city" id="city" class="p-2 border rounded" required onchange="updateTownshipAndCost()">
            <option value="">-- Select City --</option>
            <option value="Yangon">Yangon</option>
            <option value="Mandalay">Mandalay</option>
            <option value="Naypyidaw">Naypyidaw</option>
            <option value="Other">Other</option>
          </select>
          <select name="township" id="township" class="p-2 border rounded" required>
            <option value="">-- Select Township --</option>
          </select>
          <input type="text" name="address" id="address" class="p-2 border rounded col-span-2" placeholder="Full Address" required>

          <div class="col-span-2">
            <label for="delivery_cost_display"name="delivery_cost" class="font-medium block mb-1">Delivery Cost</label>
            <input type="text" id="delivery_cost_display" class="p-2 border rounded bg-gray-100 w-full" disabled>
            <input type="hidden" name="delivery_cost" id="delivery_cost">
          </div>
        </div>

        <h2 class="text-lg font-semibold mb-2">Select Payment Method</h2>
        <div class="flex gap-6 mb-6">
          <label class="flex items-center gap-2 p-2 border rounded shadow-sm cursor-pointer">
            <input type="radio" name="payment_method" value="Paypal" required>
            <span class="flex items-center gap-1 font-medium">
              <i class="fab fa-paypal text-blue-600"></i> PayPal
            </span>
          </label>
          <label class="flex items-center gap-2 p-2 border rounded shadow-sm cursor-pointer">
            <input type="radio" name="payment_method" value="Visa" required>
            <span class="flex items-center gap-1 font-medium text-sky-600">
              <i class="fab fa-cc-visa"></i> Visa
            </span>
          </label>
          <label class="flex items-center gap-2 p-2 border rounded shadow-sm cursor-pointer">
            <input type="radio" name="payment_method" value="MasterCard" required>
            <span class="flex items-center gap-1 font-medium text-red-600">
              <i class="fab fa-cc-mastercard"></i> MasterCard
            </span>
          </label>
        </div>

        <div id="paypal-fields" class="hidden bg-blue-50 p-4 rounded border transition-all duration-300 ease-in-out">
          <h3 class="font-semibold text-lg mb-2">Pay with PayPal</h3>
          <input type="email" name="paypal_email" class="w-full p-2 border rounded" placeholder="PayPal Email">
        </div>

        <div id="credit-fields" class="hidden bg-gray-50 p-4 border rounded space-y-4">
          <h3 class="font-semibold text-lg mb-2">Payment Details</h3>
          <input type="text" name="card_holder" class="w-full p-2 border rounded" placeholder="Card Holder">
          <input type="text" name="card_number" class="w-full p-2 border rounded" placeholder="Card Number">
          <div class="flex gap-4">
            <input type="text" name="exp_month" class="w-1/2 p-2 border rounded" placeholder="MM">
            <input type="text" name="exp_year" class="w-1/2 p-2 border rounded" placeholder="YY">
          </div>
          <input type="text" name="cvc" class="w-full p-2 border rounded" placeholder="CVC">
        </div>

        <div class="text-right mt-6">
          <button type="submit" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">Confirm & Pay</button>
        </div>
      </form>
    <?php else: ?>
      <p class="text-gray-600">Your cart is empty.</p>
    <?php endif; ?>
  </div>

  <script>
    const townshipSelect = document.getElementById('township');
    const addressField = document.getElementById('address');
    const deliveryCostInput = document.getElementById('delivery_cost');
    const deliveryCostDisplay = document.getElementById('delivery_cost_display');

    const yangonTownships = {
      "Hlaing": 2.50,
      "Mayangone": 3.00,
      "Kamayut": 2.00,
      "Thingangyun": 2.75
    };

    function updateTownshipAndCost() {
      const city = document.getElementById('city').value;
      townshipSelect.innerHTML = '';
      if (city === 'Yangon') {
        addressField.disabled = false;
        for (const [township, cost] of Object.entries(yangonTownships)) {
          const option = document.createElement('option');
          option.value = township;
          option.textContent = `${township} - $${cost.toFixed(2)}`;
          townshipSelect.appendChild(option);
        }
        const firstCost = Object.values(yangonTownships)[0];
        deliveryCostInput.value = firstCost;
        deliveryCostDisplay.value = `$${firstCost.toFixed(2)}`;
      } else if (city === 'Other' || city === 'Mandalay' || city === 'Naypyidaw') {
        const option = document.createElement('option');
        option.value = 'Other';
        option.textContent = 'N/A';
        townshipSelect.appendChild(option);
        deliveryCostInput.value = 5.00;
        deliveryCostDisplay.value = "$5.00";
        addressField.disabled = false;
      } else {
        deliveryCostInput.value = '';
        deliveryCostDisplay.value = '';
        addressField.disabled = true;
      }
    }

    townshipSelect.addEventListener('change', function () {
      const selected = townshipSelect.value;
      if (yangonTownships[selected]) {
        deliveryCostInput.value = yangonTownships[selected];
        deliveryCostDisplay.value = `$${yangonTownships[selected].toFixed(2)}`;
      }
    });

    document.querySelectorAll('input[name="payment_method"]').forEach(radio => {
      radio.addEventListener('change', e => {
        const credit = document.getElementById('credit-fields');
        const paypal = document.getElementById('paypal-fields');
        const method = e.target.value;
        credit.classList.add('hidden');
        paypal.classList.add('hidden');
        if (method === 'Paypal') {
          paypal.classList.remove('hidden');
        } else {
          credit.classList.remove('hidden');
        }
      });
    });

    function validatePaymentInputs() {
      const method = document.querySelector('input[name="payment_method"]:checked')?.value;
      if (method === 'Paypal') {
        const email = document.querySelector('[name="paypal_email"]');
        if (!email || email.value.trim() === '') {
          alert('Please enter your PayPal email.');
          email.focus();
          return false;
        }
      } else {
        const requiredFields = ['card_holder', 'card_number', 'exp_month', 'exp_year', 'cvc'];
        for (const name of requiredFields) {
          const input = document.querySelector(`[name="${name}"]`);
          if (!input || input.value.trim() === '') {
            alert(`Please fill out the ${name.replace('_', ' ')} field.`);
            input.focus();
            return false;
          }
        }
      }
      return true;
    }
  </script>
</body>
</html>
