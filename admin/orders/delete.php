<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can delete orders.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'Only Super Admin can delete orders.');
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$orderId = $_POST['order_id'] ?? '';

if ($orderId === '') {
    setFlash('error', 'Order ID is missing.');
    header("Location: index.php");
    exit;
}

/*
    Get order status.
*/
$orderSql = "
SELECT 
    OrderId,
    Status
FROM orders
WHERE OrderId = ?
";

$orderStmt = mysqli_prepare($conn, $orderSql);

if (!$orderStmt) {
    setFlash('error', 'Prepare failed: ' . mysqli_error($conn));
    header("Location: index.php");
    exit;
}

mysqli_stmt_bind_param($orderStmt, "s", $orderId);
mysqli_stmt_execute($orderStmt);

$orderResult = mysqli_stmt_get_result($orderStmt);
$order = mysqli_fetch_assoc($orderResult);

if (!$order) {
    setFlash('error', 'Order not found.');
    header("Location: index.php");
    exit;
}

/*
    Only allow delete for Pending or Cancelled orders.
*/
if (!in_array($order['Status'], ['Pending', 'Cancelled'])) {
    setFlash('error', 'Only Pending or Cancelled orders can be deleted.');
    header("Location: view.php?id=" . urlencode($orderId));
    exit;
}

/*
    Collect artwork file paths before deleting database records.
*/
$artworkFiles = [];

$artworkSql = "
SELECT 
    a.FileName
FROM artwork a
JOIN orderitems oi
ON a.OrderItemId = oi.OrderItemId
WHERE oi.OrderId = ?
";

$artworkStmt = mysqli_prepare($conn, $artworkSql);

if ($artworkStmt) {
    mysqli_stmt_bind_param($artworkStmt, "s", $orderId);
    mysqli_stmt_execute($artworkStmt);

    $artworkResult = mysqli_stmt_get_result($artworkStmt);

    while ($artwork = mysqli_fetch_assoc($artworkResult)) {
        if (!empty($artwork['FileName'])) {
            $artworkFiles[] = $artwork['FileName'];
        }
    }
}

mysqli_begin_transaction($conn);

try {

    /*
        If this order came from an enquiry, reset the enquiry.
    */
    $resetEnquirySql = "
    UPDATE enquiries
    SET 
        ConvertedOrderId = NULL,
        Status = 'read'
    WHERE ConvertedOrderId = ?
    ";

    $resetEnquiryStmt = mysqli_prepare($conn, $resetEnquirySql);

    if ($resetEnquiryStmt) {
        mysqli_stmt_bind_param($resetEnquiryStmt, "s", $orderId);

        if (!mysqli_stmt_execute($resetEnquiryStmt)) {
            throw new Exception(mysqli_error($conn));
        }
    }

    /*
        Delete artwork records first.
        artwork depends on orderitems.
    */
    $deleteArtworkSql = "
    DELETE a
    FROM artwork a
    JOIN orderitems oi
    ON a.OrderItemId = oi.OrderItemId
    WHERE oi.OrderId = ?
    ";

    $deleteArtworkStmt = mysqli_prepare($conn, $deleteArtworkSql);

    if (!$deleteArtworkStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($deleteArtworkStmt, "s", $orderId);

    if (!mysqli_stmt_execute($deleteArtworkStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    /*
        Delete order items second.
    */
    $deleteItemsSql = "
    DELETE FROM orderitems
    WHERE OrderId = ?
    ";

    $deleteItemsStmt = mysqli_prepare($conn, $deleteItemsSql);

    if (!$deleteItemsStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($deleteItemsStmt, "s", $orderId);

    if (!mysqli_stmt_execute($deleteItemsStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    /*
        Delete order last.
    */
    $deleteOrderSql = "
    DELETE FROM orders
    WHERE OrderId = ?
    ";

    $deleteOrderStmt = mysqli_prepare($conn, $deleteOrderSql);

    if (!$deleteOrderStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($deleteOrderStmt, "s", $orderId);

    if (!mysqli_stmt_execute($deleteOrderStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_commit($conn);

    /*
        Delete physical artwork files after database deletion succeeds.
    */
    $uploadFolder = realpath(__DIR__ . '/../../assets/uploads/artworks');

    foreach ($artworkFiles as $filePath) {
        $fullPath = realpath(__DIR__ . '/../../' . $filePath);

        if (
            $fullPath &&
            $uploadFolder &&
            strpos($fullPath, $uploadFolder) === 0 &&
            file_exists($fullPath)
        ) {
            unlink($fullPath);
        }
    }

    setFlash('success', 'Order deleted successfully.');
    header("Location: index.php");
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    setFlash('error', 'Failed to delete order: ' . $e->getMessage());
    header("Location: view.php?id=" . urlencode($orderId));
    exit;
}