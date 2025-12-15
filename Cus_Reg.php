<?php
// File: customer_register.php
// Purpose: Secure customer registration with CSRF, strong validation, safe image uploads, PRG redirect
// Why these choices:
// - CSRF token prevents cross-site submissions.
// - store_result() avoids mysqlnd dependency for get_result().
// - finfo + getimagesize harden image validation beyond extensions.
// - PRG avoids duplicate form submission on refresh.
// - Address & profile image optional to match business rule; keep client & server in sync.

declare(strict_types=1);
session_start();

require __DIR__ . '/dbconnection.php'; // Must create $conn = new mysqli(...)

// Throw exceptions for mysqli errors; safer than manual checks
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$conn->set_charset('utf8mb4');

// --- CSRF token lifecycle ---
if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
}
$csrfToken = $_SESSION['csrf_token'];

$errors = [];
$old = [
    'first_name' => '',
    'last_name'  => '',
    'email'      => '',
    'phone'      => '',
    'address'    => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // CSRF verify
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!is_string($postedToken) || !hash_equals($csrfToken, $postedToken)) {
        $errors[] = 'Invalid session. Please reload the page and try again.';
    }

    // Gather & normalize
    $firstName        = trim((string)($_POST['first_name'] ?? ''));
    $lastName         = trim((string)($_POST['last_name'] ?? ''));
    $email            = trim((string)($_POST['email'] ?? ''));
    $phone            = trim((string)($_POST['phone'] ?? ''));
    $address          = trim((string)($_POST['address'] ?? ''));
    $password         = (string)($_POST['password'] ?? '');
    $confirmPassword  = (string)($_POST['confirm_password'] ?? '');
    $termsAccepted    = isset($_POST['terms']);

    // Sticky values for re-render
    $old = [
        'first_name' => $firstName,
        'last_name'  => $lastName,
        'email'      => $email,
        'phone'      => $phone,
        'address'    => $address,
    ];

    // Required fields
    if ($firstName === '' || $lastName === '' || $email === '' || $phone === '' || $password === '' || $confirmPassword === '') {
        $errors[] = 'Please fill out all required fields.';
    }

    // Terms must be accepted (server-side)
    if (!$termsAccepted) {
        $errors[] = 'You must accept the Terms and Conditions.';
    }

    // Email format
    if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors[] = 'Invalid email format.';
    }

    // Phone (basic international pattern)
    if ($phone !== '' && !preg_match('/^\+?[0-9\s\-]{7,20}$/', $phone)) {
        $errors[] = 'Invalid phone number.';
    }

    // Password policy
    $pwIssues = [];
    if (strlen($password) < 8)                { $pwIssues[] = 'at least 8 characters'; }
    if (!preg_match('/[A-Z]/', $password))    { $pwIssues[] = 'an uppercase letter'; }
    if (!preg_match('/[a-z]/', $password))    { $pwIssues[] = 'a lowercase letter'; }
    if (!preg_match('/[0-9]/', $password))    { $pwIssues[] = 'a number'; }
    if (!preg_match('/[\W_]/', $password))   { $pwIssues[] = 'a special character'; }
    if ($pwIssues) {
        $errors[] = 'Password must include ' . implode(', ', $pwIssues) . '.';
    }
    if ($password !== $confirmPassword) {
        $errors[] = 'Passwords do not match.';
    }

    // --- Profile Image (optional) ---
    $profileImagePath = null; // Relative path stored in DB
    if (isset($_FILES['profile_image']) && is_array($_FILES['profile_image']) &&
        (string)($_FILES['profile_image']['name'] ?? '') !== '') {

        $file = $_FILES['profile_image'];
        $err  = (int)($file['error'] ?? UPLOAD_ERR_NO_FILE);

        // Map common upload errors
        if ($err !== UPLOAD_ERR_OK) {
            $map = [
                UPLOAD_ERR_INI_SIZE   => 'Image exceeds server limit.',
                UPLOAD_ERR_FORM_SIZE  => 'Image exceeds form limit.',
                UPLOAD_ERR_PARTIAL    => 'Image upload was partial.',
                UPLOAD_ERR_NO_FILE    => 'No image was uploaded.',
                UPLOAD_ERR_NO_TMP_DIR => 'Missing temporary folder on server.',
                UPLOAD_ERR_CANT_WRITE => 'Failed to write image to disk.',
                UPLOAD_ERR_EXTENSION  => 'A PHP extension stopped the upload.',
            ];
            $errors[] = $map[$err] ?? 'Failed to upload profile image.';
        }

        // Size limit (2MB)
        $maxBytes = 2 * 1024 * 1024;
        if (empty($errors) && (int)$file['size'] > $maxBytes) {
            $errors[] = 'Profile image must be 2MB or smaller.';
        }

        // MIME & image integrity
        if (empty($errors)) {
            $finfo = new finfo(FILEINFO_MIME_TYPE);
            $mime  = $finfo->file($file['tmp_name']);
            $ext   = strtolower((string)pathinfo((string)$file['name'], PATHINFO_EXTENSION));

            $allowed = [
                'jpg'  => 'image/jpeg',
                'jpeg' => 'image/jpeg',
                'png'  => 'image/png',
                'gif'  => 'image/gif',
            ];

            if (!isset($allowed[$ext]) || $allowed[$ext] !== $mime) {
                $errors[] = 'Only JPG, JPEG, PNG, or GIF images are allowed.';
            }

            if (!@getimagesize($file['tmp_name'])) {
                $errors[] = 'Uploaded file is not a valid image.';
            }
        }

        // Save file
        if (empty($errors)) {
            $uploadDirFs = __DIR__ . '/uploads/profile_images'; // Filesystem path
            if (!is_dir($uploadDirFs)) {
                if (!mkdir($uploadDirFs, 0755, true) && !is_dir($uploadDirFs)) {
                    $errors[] = 'Server cannot create upload directory.';
                }
            }

            if (empty($errors)) {
                $newFile = sprintf('%s_%s.%s', date('YmdHis'), bin2hex(random_bytes(8)), $ext);
                $destFs  = $uploadDirFs . DIRECTORY_SEPARATOR . $newFile;

                if (!is_uploaded_file($file['tmp_name']) || !move_uploaded_file($file['tmp_name'], $destFs)) {
                    $errors[] = 'Failed to save profile image.';
                } else {
                    @chmod($destFs, 0640); // Least privilege
                    $profileImagePath = 'uploads/profile_images/' . $newFile; // Relative for DB
                }
            }
        }
    }

    // Email uniqueness (recommend UNIQUE index on Customer.Email to enforce at DB level)
    if (empty($errors)) {
        $stmt = $conn->prepare('SELECT 1 FROM Customer WHERE Email = ? LIMIT 1');
        $stmt->bind_param('s', $email);
        $stmt->execute();
        $stmt->store_result();
        if ($stmt->num_rows > 0) {
            $errors[] = 'Email is already registered.';
        }
        $stmt->close();
    }

    // Insert
    if (empty($errors)) {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare(
            'INSERT INTO Customer (FirstName, LastName, Email, PhoneNumber, Address, PasswordHash, profile_Image)
             VALUES (?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->bind_param('sssssss', $firstName, $lastName, $email, $phone, $address, $hash, $profileImagePath);
        $stmt->execute();
        $stmt->close();

        // Flash + PRG
        $_SESSION['success'] = 'Your registration has been successfully completed. You can now log in.';
header('Location: Cus_Reg.php');
exit;

    }
}

function e(string $s): string { return htmlspecialchars($s, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Customer Registration</title>
  <script src="https://cdn.tailwindcss.com"></script>
  <style>
    @keyframes fade-in { from { opacity: 0; transform: translateY(-10px); } to { opacity: 1; transform: translateY(0); } }
    .animate-fade-in { animation: fade-in 0.5s ease-out; }
  </style>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center px-4">
  <div class="bg-white shadow-lg rounded-lg overflow-hidden max-w-5xl w-full grid grid-cols-1 md:grid-cols-2">

    <!-- Left: Branding -->
    <div class="bg-blue-500 text-white p-8 flex flex-col justify-center">
      <h2 class="text-4xl font-bold mb-4">Welcome to Auto Rider</h2>
      <p class="text-lg">Join us today and enjoy the best car workshop experience and product deals.</p>
      <img src="Image/Reg1.jpg" alt="Welcome" class="mt-6 rounded-lg shadow-md" />
    </div>

    <!-- Right: Form -->
    <div class="p-8">
      <h2 class="text-2xl font-semibold text-gray-800 mb-6">Customer Registration</h2>

      <?php if (!empty($errors)): ?>
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
          <ul class="list-disc ml-5">
            <?php foreach ($errors as $error): ?>
              <li><?= e($error) ?></li>
            <?php endforeach; ?>
          </ul>
        </div>
      <?php endif; ?>

      <form action="" method="POST" enctype="multipart/form-data" class="space-y-5" novalidate>
        <input type="hidden" name="csrf_token" value="<?= e($csrfToken) ?>" />

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700" for="first_name">First Name</label>
            <input id="first_name" name="first_name" type="text" required
                   value="<?= e($old['first_name']) ?>"
                   class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700" for="last_name">Last Name</label>
            <input id="last_name" name="last_name" type="text" required
                   value="<?= e($old['last_name']) ?>"
                   class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" />
          </div>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700" for="email">Email</label>
          <input id="email" name="email" type="email" required
                 value="<?= e($old['email']) ?>"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700" for="phone">Phone Number</label>
          <input id="phone" name="phone" type="text" required
                 value="<?= e($old['phone']) ?>"
                 class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" />
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700" for="address">Address <span class="text-gray-400">(optional)</span></label>
          <textarea id="address" name="address" rows="2"
                    class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500"><?= e($old['address']) ?></textarea>
        </div>

        <div>
          <label class="block text-sm font-medium text-gray-700" for="profile_image">Profile Image <span class="text-gray-400">(optional)</span></label>
          <input id="profileImageInput" name="profile_image" type="file" accept="image/*"
                 class="mt-1 block w-full text-sm text-gray-600 file:mr-4 file:py-2 file:px-4 file:border file:border-gray-300 file:rounded-md file:bg-gray-50 file:text-sm file:text-gray-700 hover:file:bg-gray-100" />

          <div class="mt-3">
            <img id="previewImage" src="Image/default-avatar.png" alt="Preview"
                 class="hidden w-32 h-32 rounded-full object-cover border shadow" />
            <p class="text-sm text-gray-500 mt-1">Image preview appears after file selection (max 2MB).</p>
          </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
          <div>
            <label class="block text-sm font-medium text-gray-700" for="password">Password</label>
            <input id="password" name="password" type="password" required
                   class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" />
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700" for="confirm_password">Confirm Password</label>
            <input id="confirm_password" name="confirm_password" type="password" required
                   class="mt-1 block w-full px-4 py-2 border border-gray-300 rounded-md focus:ring-blue-500 focus:border-blue-500" />
          </div>
        </div>

        <div>
          <label class="inline-flex items-center text-sm">
            <input type="checkbox" name="terms" required class="form-checkbox text-blue-600" />
            <span class="ml-2">I agree to the <a href="Cus_terms&condition.php" class="text-blue-600 hover:underline">Terms and Conditions</a></span>
          </label>
        </div>

        <button type="submit" class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white py-2 rounded-md font-semibold transition duration-300">Register</button>
        <p class="text-sm text-center text-gray-600 mt-4">Already have an account? <a href="Cus_login.php" class="text-blue-500 hover:underline">Login here</a></p>
      </form>
    </div>
  </div>

  <!-- Preview Script -->
  <script>
    const input = document.getElementById('profileImageInput');
    const preview = document.getElementById('previewImage');
    input?.addEventListener('change', function () {
      const file = this.files?.[0];
      if (file) {
        const reader = new FileReader();
        reader.onload = function () {
          preview.setAttribute('src', String(reader.result));
          preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
      }
    });
  </script>

  <?php if (isset($_SESSION['success'])): ?>
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    Swal.fire({
      title: 'Registration Successful!',
      text: <?= json_encode($_SESSION['success']) ?>,
      icon: 'success',
      confirmButtonText: 'Go to Login'
    }).then(() => {
      window.location.href = 'Cus_login.php';
    });
  </script>
  <?php unset($_SESSION['success']); ?>
<?php endif; ?>

</body>
</html>
