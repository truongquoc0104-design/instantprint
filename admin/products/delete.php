<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    setFlash('error', 'Product ID is missing.');
    header("Location: index.php");
    exit;
}

$productId = $_GET['id'];


$checkSql = "
SELECT COUNT(*) AS total
FROM orderitems
WHERE ProductId = ?
";

$checkStmt = mysqli_prepare($conn, $checkSql);

if (!$checkStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $checkStmt,
    "s",
    $productId
);

mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);

$count = mysqli_fetch_assoc($checkResult)['total'];

if ($count > 0) {
    setFlash('error', 'Cannot delete this product because it is already used in orders.');
    header("Location: index.php");
    exit;
}

/*
    Delete product
*/
$sql = "
DELETE FROM products
WHERE ProductId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $productId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Product deleted successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to delete product: ' . mysqli_error($conn));
header("Location: index.php");
exit;