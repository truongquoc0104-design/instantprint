<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$specialId = $_POST['special_id'] ?? '';
$title = trim($_POST['title'] ?? '');
$description = trim($_POST['description'] ?? '');
$discountType = $_POST['discount_type'] ?? '';
$discountValue = $_POST['discount_value'] ?? 0;
$freeItem = trim($_POST['free_item'] ?? '');
$minOrderAmount = $_POST['min_order_amount'] ?? 0;
$startDate = $_POST['start_date'] ?? '';
$endDate = $_POST['end_date'] ?? '';
$isActive = $_POST['is_active'] ?? 1;

if (
    $specialId === '' ||
    $title === '' ||
    $discountType === '' ||
    $startDate === '' ||
    $endDate === ''
) {
    die("Special ID, title, discount type, start date and end date are required.");
}

if ($discountType === 'free_item' && $freeItem === '') {
    die("Free item is required for free item promotions.");
}

if ($discountType !== 'free_item') {
    $freeItem = null;
}

if ($discountType === 'free_item') {
    $discountValue = 0;
}

$sql = "
UPDATE specials
SET
    Title = ?,
    Description = ?,
    DiscountType = ?,
    DiscountValue = ?,
    FreeItem = ?,
    MinOrderAmount = ?,
    StartDate = ?,
    EndDate = ?,
    IsActive = ?
WHERE SpecialId = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "ssssssssss",
    $title,
    $description,
    $discountType,
    $discountValue,
    $freeItem,
    $minOrderAmount,
    $startDate,
    $endDate,
    $isActive,
    $specialId
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
    exit;
}

echo "Error: " . mysqli_error($conn);