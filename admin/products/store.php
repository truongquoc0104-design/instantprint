<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create.php");
    exit;
}

$productName = trim($_POST['product_name'] ?? '');
$catId = $_POST['cat_id'] ?? '';
$description = trim($_POST['description'] ?? '');

/*
    Products such as Trifold and Flyer are made to order.
    They do not use stock status or product status in the admin UI.
    IsActive is kept internally and defaults to 1.
*/
$isActive = 1;

if ($productName === '' || $catId === '') {
    setFlash('error', 'Product name and category are required.');
    header("Location: create.php");
    exit;
}

$sql = "
INSERT INTO products
(
    ProductId,
    CatId,
    ProductName,
    Description,
    IsActive
)
VALUES
(
    UUID(),
    ?,
    ?,
    ?,
    ?
)
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssi",
    $catId,
    $productName,
    $description,
    $isActive
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Product created successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to create product: ' . mysqli_error($conn));
header("Location: create.php");
exit;