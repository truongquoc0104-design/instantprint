<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$catId = $_POST['cat_id'] ?? '';
$categoryName = trim($_POST['category_name'] ?? '');
$description = trim($_POST['description'] ?? '');

if ($catId === '') {
    setFlash('error', 'Category ID is missing.');
    header("Location: index.php");
    exit;
}

if ($categoryName === '') {
    setFlash('error', 'Category name is required.');
    header("Location: edit.php?id=" . urlencode($catId));
    exit;
}

$sql = "
UPDATE categories
SET
    CategoryName = ?,
    Description = ?
WHERE CatId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $categoryName,
    $description,
    $catId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Category updated successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to update category: ' . mysqli_error($conn));
header("Location: edit.php?id=" . urlencode($catId));
exit;