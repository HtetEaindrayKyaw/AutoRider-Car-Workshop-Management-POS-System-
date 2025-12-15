<?php
require 'dbconnection.php';
session_start();

// Auto-invoice number generator
function generateInvoiceNumber($conn) {
    $today = date('Ymd');
    $prefix = "INV-{$today}-";
    $result = $conn->query("SELECT InvoiceNumber FROM purchase WHERE InvoiceNumber LIKE '{$prefix}%' ORDER BY InvoiceNumber DESC LIMIT 1");

    if ($row = $result->fetch_assoc()) {
        $lastNumber = intval(substr($row['InvoiceNumber'], -4));
        $newNumber = str_pad($lastNumber + 1, 4, '0', STR_PAD_LEFT);
    } else {
        $newNumber = '0001';
    }

    return $prefix . $newNumber;
}
// Fetch for form
$suppliers = $conn->query("SELECT SupplierID, SupplierName FROM supplier");
$products = $conn->query("SELECT ProductID, ProductName, Price FROM inventory");
$generatedInvoice = generateInvoiceNumber($conn);
$errors = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $supplierID = trim($_POST['supplier_id']);
    $adminID = $_SESSION['admin_id'] ?? 'ADM001';
    $invoiceNumber = trim($_POST['invoice_number']);
    $purchaseDate = $_POST['purchase_date'];
    $status = 'Ordered';
    $totalAmount = 0.00;

    $productIDs = $_POST['product_id'];
    $quantities = $_POST['quantity'];
    $costPrices = $_POST['cost_price'];

    if (empty($supplierID) || empty($invoiceNumber) || empty($purchaseDate)) {
        $errors[] = "All required fields must be filled.";
    }

    for ($i = 0; $i < count($productIDs); $i++) {
        if ($quantities[$i] <= 0 || $costPrices[$i] <= 0) {
            $errors[] = "Quantity and Cost Price must be greater than 0.";
            break;
        }
    }

    $check = $conn->prepare("SELECT COUNT(*) FROM supplier WHERE SupplierID = ?");
    $check->bind_param("s", $supplierID);
    $check->execute();
    $check->bind_result($exists);
    $check->fetch();
    $check->close();

    if ($exists == 0) {
        $errors[] = "The selected supplier does not exist.";
    }

    if (empty($errors)) {
        for ($i = 0; $i < count($productIDs); $i++) {
            $totalAmount += floatval($quantities[$i]) * floatval($costPrices[$i]);
        }

        // Step 1: Generate custom PurchaseID
$purchaseID = 'Pur_' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);

// Step 2: Insert into purchase
$stmt = $conn->prepare("
    INSERT INTO purchase (PurchaseID, SupplierID, AdminID, PurchaseDate, InvoiceNumber, TotalAmount, Status)
    VALUES (?, ?, ?, ?, ?, ?, ?)
");
$stmt->bind_param("sssssss", $purchaseID, $supplierID, $adminID, $purchaseDate, $invoiceNumber, $totalAmount, $status);

if (!$stmt->execute()) {
    die("Purchase insert failed: " . $stmt->error);
}

// ✅ Step 3: Insert into purchasedetails using SAME $purchaseID
$stmtDetail = $conn->prepare("
    INSERT INTO purchasedetails (PurchaseID, ProductID, Quantity, CostPrice)
    VALUES (?, ?, ?, ?)
");

for ($i = 0; $i < count($productIDs); $i++) {
    $stmtDetail->bind_param("ssii", $purchaseID, $productIDs[$i], $quantities[$i], $costPrices[$i]);
    $stmtDetail->execute();
}

            $stmtDetail->close();
            $stmt->close();

            $_SESSION['success_message'] = "Purchase added successfully!";
            header("Location: purchase_list.php");
            exit();
        } else {
            $errors[] = "Failed to insert purchase: " . $stmt->error;
        }
    }

?>


<!-- Inside your HTML form -->
<!-- <?php if (!empty($errors)): ?>
  <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
    <ul>
      <?php foreach ($errors as $error): ?>
        <li><?php echo htmlspecialchars($error); ?></li>
      <?php endforeach; ?>
    </ul>
  </div>
<?php endif; ?> -->


<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Add Purchase</title>
    <script>
        function addRow() {
            const row = document.querySelector('.product-row-template').cloneNode(true);
            row.classList.remove('hidden', 'product-row-template');
            document.querySelector('#product-rows').appendChild(row);
            attachListeners(row);
        }

        function attachListeners(row) {
            row.querySelectorAll('input').forEach(input => {
                input.addEventListener('input', calculateTotal);
            });
            row.querySelector('.remove-row').addEventListener('click', () => {
                row.remove();
                calculateTotal();
            });
        }

        function calculateTotal() {
            let total = 0;
            document.querySelectorAll('.product-row').forEach(row => {
                const qty = parseFloat(row.querySelector('[name="quantity[]"]').value) || 0;
                const cost = parseFloat(row.querySelector('[name="cost_price[]"]').value) || 0;
                total += qty * cost;
            });
            document.querySelector('#totalAmount').textContent = total.toFixed(2);
        }

        document.addEventListener('DOMContentLoaded', () => {
            document.querySelector('#add-row-btn').addEventListener('click', addRow);
            attachListeners(document.querySelector('.product-row'));
        });
    </script>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="min-h-screen bg-gray-100 p-6">
    <div class="max-w-4xl mx-auto bg-white shadow-md rounded-xl p-8">
        <h1 class="text-3xl font-semibold text-gray-900 mb-6">New Purchase</h1>
        <form method="post" class="space-y-6">
            <div>
                <label class="block text-gray-700 font-medium mb-2">Supplier</label>
                <select name="supplier_id" required class="border border-gray-300 rounded-lg w-full p-2 focus:ring-blue-500">
                    <option value="">-- Select Supplier --</option>
                    <?php while($row = $suppliers->fetch_assoc()): ?>
                        <option value="<?= $row['SupplierID'] ?>"><?= $row['SupplierName'] ?></option>
                    <?php endwhile; ?>
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block">Invoice Number</label>
  <input type="text" name="invoice_number" value="<?php echo htmlspecialchars($generatedInvoice); ?>" readonly class="border rounded p-2 w-full" />

                </div>
                <div>
                    <label class="block text-gray-700 font-medium mb-2">Purchase Date</label>
                    <input type="date" name="purchase_date" value="<?= date('Y-m-d') ?>" class="border border-gray-300 rounded-lg w-full p-2 focus:ring-blue-500">
                </div>
            </div>

            <div>
                <h2 class="text-xl font-semibold text-gray-800 mb-4">Products</h2>
                <div id="product-rows" class="space-y-4">
                    <div class="product-row flex flex-wrap gap-2 bg-gray-50 border border-gray-200 rounded-lg p-4">
                        <select name="product_id[]" required class="border border-gray-300 rounded-md p-2 flex-1 min-w-[150px]">
                             <option value="">-- Select Product --</option>
                            <?php while($product = $products->fetch_assoc()): ?>
                               
                                <option value="<?= $product['ProductID'] ?>"><?= $product['ProductName'] ?></option>
                            <?php endwhile; ?>
                        </select>
                        <input type="number" name="quantity[]" placeholder="Qty" class="border border-gray-300 rounded-md p-2 w-24" required>
                        <input type="number" name="cost_price[]" step="0.01" placeholder="Cost" class="border border-gray-300 rounded-md p-2 w-24" required>
                        <button type="button" class="remove-row text-red-600 hover:underline">Remove</button>
                    </div>
                </div>
                <button type="button" id="add-row-btn" class="mt-3 text-blue-600 hover:underline">+ Add Product</button>
                <div class="mt-5 text-lg font-semibold">Total: $<span id="totalAmount">0.00</span></div>
            </div>

            <div class="pt-6">
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg w-full sm:w-auto">Save Purchase</button>
            </div>
        </form>
    </div>

    <!-- Hidden row template -->
    <div class="product-row product-row-template hidden flex flex-wrap gap-2 bg-gray-50 border border-gray-200 rounded-lg p-4">
        <select name="product_id[]" class="border border-gray-300 rounded-md p-2 flex-1 min-w-[150px]">
            <?php
            $products->data_seek(0);
            while($product = $products->fetch_assoc()): ?>
                <option value="<?= $product['ProductID'] ?>"><?= $product['ProductName'] ?></option>
            <?php endwhile; ?>
        </select>
        <input type="number" name="quantity[]" placeholder="Qty" class="border border-gray-300 rounded-md p-2 w-24">
        <input type="number" name="cost_price[]" placeholder="Cost" class="border border-gray-300 rounded-md p-2 w-24">
        <button type="button" class="remove-row text-red-600 hover:underline">Remove</button>
    </div>
</body>
</html>