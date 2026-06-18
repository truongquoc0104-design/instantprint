<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    setFlash('error', 'Category ID is missing.');
    header("Location: index.php");
    exit;
}

$catId = $_GET['id'];

/*
    Check if category is used by products.
    If yes, do not delete.
*/
$checkSql = "
SELECT COUNT(*) AS total
FROM products
WHERE CatId = ?
";

$checkStmt = mysqli_prepare($conn, $checkSql);

if (!$checkStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $checkStmt,
    "s",
    $catId
);

mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);

$count = mysqli_fetch_assoc($checkResult)['total'];

if ($count > 0) {
    setFlash('error', 'Cannot delete this category because it is used by products.');
    header("Location: index.php");
    exit;
}

/*
    Delete category
*/
$sql = "
DELETE FROM categories
WHERE CatId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $catId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Category deleted successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to delete category: ' . mysqli_error($conn));
header("Location: index.php");
exit;