<?php
require 'dbconnection.php';
session_start();

if (!isset($_SESSION['customer_id'])) {
    header("Location: Cus_login.php");
    exit();
}

$customerId = $_SESSION['customer_id'];

// Mark notification as read
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['read_id'])) {
    $notifId = intval($_POST['read_id']);
    $stmt = $conn->prepare("UPDATE notifications SET Status = 'Read' WHERE NotificationID = ? AND CustomerID = ?");
    $stmt->bind_param("is", $notifId, $customerId);
    $stmt->execute();
    $stmt->close();
    header("Location: notifications.php");
    exit();
}

// Fetch notifications
$notifications = [];
$stmt = $conn->prepare("SELECT NotificationID, Message, NotificationType, SentAt, Status FROM notifications WHERE CustomerID = ? ORDER BY SentAt DESC");
$stmt->bind_param("s", $customerId);
$stmt->execute();
$result = $stmt->get_result();
while ($row = $result->fetch_assoc()) {
    $notifications[] = $row;
}
$stmt->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Notifications</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 text-gray-800">
    <?php include('nav.php'); ?>
    
    <div class="max-w-3xl mx-auto mt-10 bg-white shadow rounded p-6">
        <h2 class="text-2xl font-bold mb-6">📢 Notifications</h2>

        <?php if (empty($notifications)): ?>
            <p class="text-gray-500">No notifications available.</p>
        <?php else: ?>
            <ul class="space-y-4">
                <?php foreach ($notifications as $note): ?>
                    <li class="p-4 rounded border <?= $note['Status'] === 'Unread' ? 'bg-yellow-100 border-yellow-400' : 'bg-gray-100 border-gray-300' ?>">
                        <div class="flex justify-between items-start">
                            <div>
                                <p class="text-xs text-gray-500 mb-1">📅 <?= htmlspecialchars($note['SentAt']) ?> — 
                                    <span class="font-semibold text-blue-700"><?= htmlspecialchars($note['NotificationType']) ?></span>
                                </p>
                                <p class="text-sm text-gray-800 whitespace-pre-line"><?= nl2br(htmlspecialchars($note['Message'])) ?></p>
                            </div>
                            <?php if ($note['Status'] === 'Unread'): ?>
                            <form method="POST">
                                <input type="hidden" name="read_id" value="<?= $note['NotificationID'] ?>">
                                <button type="submit" class="ml-4 text-sm text-blue-600 underline">Mark as read</button>
                            </form>
                            <?php endif; ?>
                        </div>
                    </li>
                <?php endforeach; ?>
            </ul>
        <?php endif; ?>
    </div>
</body>
</html>
