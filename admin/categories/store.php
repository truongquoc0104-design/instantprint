<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create.php");
    exit;
}

$categoryName = trim($_POST['category_name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($categoryName === '') {
    setFlash('error', 'Category name is required.');
    header("Location: create.php");
    exit;
}

$sql = "
INSERT INTO categories
(
    CatId,
    CategoryName,
    Description
)
VALUES
(
    UUID(),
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
    "ss",
    $categoryName,
    $description
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Category created successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to create category: ' . mysqli_error($conn));
header("Location: create.php");
exit;