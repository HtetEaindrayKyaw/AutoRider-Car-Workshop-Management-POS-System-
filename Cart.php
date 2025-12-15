<?php
// cart.php
session_start();
require 'dbconnection.php';

if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

// Handle Add-to-Cart from Product Page
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['product_id'])) {
    $id = $_POST['product_id'];
    $qty = isset($_POST['quantity']) ? max(1, intval($_POST['quantity'])) : 1;

    if (!isset($_SESSION['cart'][$id])) {
        $_SESSION['cart'][$id] = $qty;
    } else {
        $_SESSION['cart'][$id] += $qty;
    }

    header("Location: cart.php");
    exit();
}

// Handle checkout redirection and save latest quantities
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['go_checkout'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $_SESSION['cart'][$id] = max(1, intval($qty));
    }
    header("Location: checkout.php");
    exit();
}

// Handle quantity update
$cappedItems = $_SESSION['toast_capped'] ?? [];
unset($_SESSION['toast_capped']);
$capped_items = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update'], $_POST['quantities'])) {
    foreach ($_POST['quantities'] as $id => $qty) {
        $qty = max(1, intval($qty));
        $stockRes = $conn->query("SELECT StockQuantity FROM inventory WHERE ProductID = '$id'");
        if ($stockRes && $stock = $stockRes->fetch_assoc()) {
            $stockQty = (int)$stock['StockQuantity'];
            if ($qty > $stockQty) {
                $_SESSION['cart'][$id] = $stockQty;
                $capped_items[] = $id;
            } else {
                $_SESSION['cart'][$id] = $qty;
            }
        }
    }
    $_SESSION['toast_capped'] = $capped_items;
    header("Location: cart.php");
    exit();
}

// Remove item
if (isset($_GET['remove'])) {
    $remove_id = $_GET['remove'];
    unset($_SESSION['cart'][$remove_id]);
    header("Location: cart.php");
    exit();
}

// Fetch cart items
$cart_items = [];
if (!empty($_SESSION['cart'])) {
    $ids = array_map(fn($v) => "'" . $conn->real_escape_string($v) . "'", array_keys($_SESSION['cart']));
    $idList = implode(',', $ids);
    $result = $conn->query("SELECT * FROM inventory WHERE ProductID IN ($idList)");
    $today = date('Y-m-d');

    while ($row = $result->fetch_assoc()) {
        $pid = $row['ProductID'];
        $qty = $_SESSION['cart'][$pid];

        $promoQ = $conn->query("SELECT DiscountPercent FROM promotiondetails pd JOIN promotion p ON pd.PromotionID = p.PromotionID WHERE pd.ProductID = '$pid' AND p.StartDate <= '$today' AND p.EndDate >= '$today' LIMIT 1");
        $discount = ($promoQ && $promoQ->num_rows > 0) ? $promoQ->fetch_assoc()['DiscountPercent'] : null;

        $row['OriginalPrice'] = $row['Price'];
        if ($discount) {
            $row['DiscountPercent'] = $discount;
            $row['Price'] = round($row['Price'] * (1 - $discount / 100), 2);
        }

        $row['quantity'] = $qty;
        $cart_items[] = $row;
    }
}
?>



<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Shopping Cart</title>
  <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="p-6">
  <?php include('nav.php');?>

  <div class="container mx-auto">
    <h1 class="text-2xl font-bold mb-4">Your Shopping Cart</h1>
    <?php if (empty($cart_items)): ?>
      <p class="text-gray-600">Your cart is empty.</p>
    <?php else: ?>
      <form method="POST">
        <table class="w-full bg-white shadow rounded mb-4">
         <thead class="bg-blue-100">
  <tr>
    <th class="p-2 text-left">Image</th> <!-- New Column -->
    <th class="p-2 text-left">Product</th>
    <th class="p-2 text-left">Price</th>
    <th class="p-2 text-left">Quantity</th>
    <th class="p-2 text-left">Subtotal</th>
    <th class="p-2 text-left">Action</th>
  </tr>
</thead>

         <tbody>
  <?php $total = 0; ?>
  <?php foreach ($cart_items as $item): ?>
    <?php $subtotal = $item['Price'] * $item['quantity']; $total += $subtotal; ?>
    <tr class="border-t">
      <td class="p-2">
        <?php if (!empty($item['ProductImage']) && file_exists('uploads/products/' . $item['ProductImage'])): ?>
          <img src="uploads/products/<?= htmlspecialchars($item['ProductImage']) ?>" class="w-16 h-16 object-cover rounded">
        <?php else: ?>
          <span class="text-gray-400">No Image</span>
        <?php endif; ?>
      </td>
      <td class="p-2"><?= htmlspecialchars($item['ProductName']) ?></td>
      <td class="p-2">$<?= number_format($item['Price'], 2) ?></td>
      <td class="p-2">
      <input type="number" name="quantities[<?= $item['ProductID'] ?>]" value="<?= $item['quantity'] ?>" min="1"
              max="<?= $item['StockQuantity'] ?>"
              data-price="<?= $item['Price'] ?>"
              class="w-20 border p-1 rounded quantity-input"
      >

    </td>
      <td class="p-2" id="subtotal-<?= $item['ProductID'] ?>">
          $<?= number_format($subtotal, 2) ?>
      </td>

      <td class="p-2">
        <a href="?remove=<?= $item['ProductID'] ?>" class="text-red-600 hover:underline">Remove</a>
      </td>
    </tr>
  <?php endforeach; ?>
</tbody>

        </table>
        <div class="flex justify-between items-center">
        <h2 class="text-xl font-semibold">Total: <span id="cart-total">$<?= number_format($total, 2) ?></span></h2>
          <div>
            <a href="view_inventory.php" class="bg-yellow-500 text-white px-4 py-2 rounded hover:bg-yellow-600">Update Cart</a>
            <button type="submit" name="go_checkout" class="ml-4 bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
  Checkout
</button>


          </div>
        </div>
      </form>
    <?php endif; ?>
  </div>

  <script>
document.querySelectorAll('.quantity-input').forEach(input => {
  input.addEventListener('input', function () {
    const price = parseFloat(this.dataset.price);
    const id = this.dataset.id;
    const qty = parseInt(this.value) || 1;

    const subtotalCell = document.querySelector(`#subtotal-${id}`);
    if (subtotalCell) {
      subtotalCell.textContent = `$` + (price * qty).toFixed(2);
    }

    updateCartTotal();
  });
});

function updateCartTotal() {
  let total = 0;
  document.querySelectorAll('.quantity-input').forEach(input => {
    const qty = parseInt(input.value) || 1;
    const price = parseFloat(input.dataset.price);
    total += qty * price;
  });
  document.querySelector('#cart-total').textContent = `$` + total.toFixed(2);
}
</script>

<?php if (!empty($cappedItems)): ?>
  <div id="toast" class="fixed bottom-6 right-6 bg-red-600 text-white px-4 py-2 rounded shadow">
    Quantity adjusted: Max stock applied to some items.
  </div>
  <script>
    setTimeout(() => {
      document.getElementById('toast').style.display = 'none';
    }, 3000);
  </script>
<?php endif; ?>


</body>
<?php include('footer.php'); ?>
</html>
