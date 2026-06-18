<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$productId = $_POST['product_id'] ?? '';
$productName = trim($_POST['product_name'] ?? '');
$catId = $_POST['cat_id'] ?? '';
$description = trim($_POST['description'] ?? '');

if ($productId === '' || $productName === '' || $catId === '') {
    setFlash('error', 'Product ID, product name and category are required.');
    header("Location: index.php");
    exit;
}

$sql = "
UPDATE products
SET
    CatId = ?,
    ProductName = ?,
    Description = ?
WHERE ProductId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssss",
    $catId,
    $productName,
    $description,
    $productId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Product updated successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to update product: ' . mysqli_error($conn));
header("Location: edit.php?id=" . urlencode($productId));
exit;