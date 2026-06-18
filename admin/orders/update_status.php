<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$orderId = $_POST['order_id'] ?? '';
$status = $_POST['status'] ?? '';

$allowedStatuses = [
    'Pending',
    'Processing',
    'Completed',
    'Cancelled'
];

if ($orderId === '') {
    setFlash('error', 'Order ID is missing.');
    header("Location: index.php");
    exit;
}

if (!in_array($status, $allowedStatuses)) {
    setFlash('error', 'Invalid order status.');
    header("Location: view.php?id=" . urlencode($orderId));
    exit;
}

$sql = "
UPDATE orders
SET Status = ?
WHERE OrderId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    setFlash('error', 'Prepare failed: ' . mysqli_error($conn));
    header("Location: view.php?id=" . urlencode($orderId));
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $status,
    $orderId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Order status updated successfully.');
    header("Location: view.php?id=" . urlencode($orderId));
    exit;
}

setFlash('error', 'Failed to update order status: ' . mysqli_error($conn));
header("Location: view.php?id=" . urlencode($orderId));
exit;