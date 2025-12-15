<?php
require 'dbconnection.php';
session_start();
if (!isset($_SESSION['admin_id'])) {
    header("Location: adminlogin.php");
    exit();
}

// Create supplier
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['add_supplier'])) {
    $name = trim($_POST['supplier_name']);
    $contact = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    if (!empty($name)) {
        $stmt = $conn->prepare("INSERT INTO supplier (SupplierName, ContactPerson, PhoneNumber, Email, Address) VALUES (?, ?, ?, ?, ?)");
        $stmt->bind_param("sssss", $name, $contact, $phone, $email, $address);
        $stmt->execute();
        $_SESSION['success_message'] = "Supplier added successfully!";
        header("Location: manage_supplier.php");
        exit();
    }
}

// Update supplier
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST['edit_supplier'])) {
    $id = $_POST['supplier_id'];
    $name = trim($_POST['supplier_name']);
    $contact = trim($_POST['contact_person']);
    $phone = trim($_POST['phone']);
    $email = trim($_POST['email']);
    $address = trim($_POST['address']);
    if (!empty($name)) {
        $stmt = $conn->prepare("UPDATE supplier SET SupplierName=?, ContactPerson=?, PhoneNumber=?, Email=?, Address=? WHERE SupplierID=?");
        $stmt->bind_param("ssssss", $name, $contact, $phone, $email, $address, $id);
        $stmt->execute();
        $_SESSION['success_message'] = "Supplier updated successfully!";
        header("Location: manage_supplier.php");
        exit();
    }
}

// Delete supplier
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $stmt = $conn->prepare("DELETE FROM supplier WHERE SupplierID = ?");
    $stmt->bind_param("s", $id);
    $stmt->execute();
    $stmt->close();

    $_SESSION['success_message'] = "Supplier deleted successfully!";
    header("Location: manage_supplier.php");
    exit();
}

$result = $conn->query("SELECT * FROM supplier ORDER BY CreatedAt DESC");
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Supplier</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-100 min-h-screen">

<?php if (isset($_SESSION['success_message'])): ?>
  <div id="success-popup" class="fixed top-6 left-1/2 transform -translate-x-1/2 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg z-50 flex items-center gap-3">
    <i class="fas fa-check-circle text-xl"></i>
    <span><?= $_SESSION['success_message'] ?></span>
    <button onclick="document.getElementById('success-popup').remove();" class="ml-3 text-white font-bold text-lg">&times;</button>
  </div>
  <?php unset($_SESSION['success_message']); ?>
<?php endif; ?>

<div class="flex">
  <?php include('admin_nav.php'); ?>

  <div class="flex-1 p-4 md:ml-12">
    <h1 class="text-2xl font-bold text-center mb-6">Manage Supplier</h1>

    <div class="overflow-x-auto">
      <table class="min-w-full bg-white shadow rounded-lg">
        <thead>
          <tr class="bg-sky-100 text-left text-sm uppercase font-semibold text-gray-700">
            <th class="py-3 px-5">Name</th>
            <th class="py-3 px-5">Contact</th>
            <th class="py-3 px-5">Phone</th>
            <th class="py-3 px-5">Email</th>
            <th class="py-3 px-5">Address</th>
            <th class="py-3 px-5 text-center">Actions</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr class="border-t hover:bg-gray-50">
            <td colspan="6">
              <form method="POST" class="flex items-center justify-between gap-2 p-2">
                <input type="hidden" name="supplier_id" value="<?= $row['SupplierID'] ?>">
                <input type="text" name="supplier_name" value="<?= htmlspecialchars($row['SupplierName']) ?>" class="border p-1 rounded w-1/6">
                <input type="text" name="contact_person" value="<?= htmlspecialchars($row['ContactPerson']) ?>" class="border p-1 rounded w-1/6">
                <input type="text" name="phone" value="<?= htmlspecialchars($row['PhoneNumber']) ?>" class="border p-1 rounded w-1/6">
                <input type="email" name="email" value="<?= htmlspecialchars($row['Email']) ?>" class="border p-1 rounded w-1/6">
                <textarea name="address" class="border p-1 rounded w-1/6"><?= htmlspecialchars($row['Address']) ?></textarea>
                <div class="flex gap-2 items-center w-1/6 justify-center">
                  <button type="submit" name="edit_supplier" class="text-blue-600 hover:text-blue-800 text-lg">
                    <i class="fas fa-user-edit"></i>
                  </button>
                  <a href="?delete=<?= $row['SupplierID'] ?>" onclick="return confirm('Are you sure?')" class="text-red-600 hover:text-red-800 text-lg">
                    <i class="fas fa-trash-alt"></i>
                  </a>
                </div>
              </form>
            </td>
          </tr>
          <?php endwhile; ?>
        </tbody>
      </table>
    </div>

    <form method="POST" class="mb-6 bg-white p-6 mt-4 rounded-lg shadow-md w-full max-w-xl mx-auto">
      <h2 class="text-lg font-semibold mb-4">Add New Supplier</h2>
      <input type="text" name="supplier_name" required placeholder="Supplier Name" class="w-full mb-3 p-2 border rounded">
      <input type="text" name="contact_person" required placeholder="Contact Person" class="w-full mb-3 p-2 border rounded">
      <input type="text" name="phone" required placeholder="Phone Number" class="w-full mb-3 p-2 border rounded">
      <input type="email" name="email" required placeholder="Email" class="w-full mb-3 p-2 border rounded">
      <textarea name="address" required placeholder="Address" class="w-full mb-4 p-2 border rounded"></textarea>
      <button type="submit" name="add_supplier" class="bg-blue-600 text-white px-6 py-2 rounded hover:bg-blue-700">Add Supplier</button>
    </form>

  </div>
</div>
<script>
  // Auto-hide popup after 2.5 seconds
  if (document.getElementById('success-popup')) {
    setTimeout(() => {
      document.getElementById('success-popup').remove();
    }, 2500);
  }
</script>
</body>
</html>
