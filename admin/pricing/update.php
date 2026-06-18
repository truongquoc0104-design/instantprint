<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$costSettingId = trim($_POST['cost_setting_id'] ?? '');

$paperTypeId = trim($_POST['paper_type_id'] ?? '');
$printSideId = trim($_POST['print_side_id'] ?? '');
$colourModeId = trim($_POST['colour_mode_id'] ?? '');
$foldTypeId = $_POST['fold_type_id'] ?? null;
$sizeId = trim($_POST['size_id'] ?? '');

$quantity = trim($_POST['quantity'] ?? '');
$directPrice = trim($_POST['direct_price'] ?? '');
$markupPercent = trim($_POST['markup_percent'] ?? '');
$totalCost = trim($_POST['total_cost'] ?? '');

if (
    $costSettingId === '' ||
    $paperTypeId === '' ||
    $printSideId === '' ||
    $colourModeId === '' ||
    $sizeId === '' ||
    $quantity === '' ||
    $directPrice === '' ||
    $markupPercent === '' ||
    $totalCost === ''
) {
    setFlash('error', 'All required fields must be completed.');
    header("Location: edit.php?id=" . urlencode($costSettingId));
    exit;
}

if ($foldTypeId === '') {
    $foldTypeId = null;
}

if (!ctype_digit($quantity) || (int)$quantity <= 0) {
    setFlash('error', 'Quantity must be a positive whole number.');
    header("Location: edit.php?id=" . urlencode($costSettingId));
    exit;
}

if (
    !is_numeric($directPrice) ||
    !is_numeric($markupPercent) ||
    !is_numeric($totalCost)
) {
    setFlash('error', 'Direct price, markup percent and total cost must be valid numbers.');
    header("Location: edit.php?id=" . urlencode($costSettingId));
    exit;
}

$quantity = (int)$quantity;
$directPrice = (float)$directPrice;
$markupPercent = (float)$markupPercent;
$totalCost = (float)$totalCost;

if ($directPrice < 0 || $markupPercent < 0 || $totalCost < 0) {
    setFlash('error', 'Pricing values cannot be negative.');
    header("Location: edit.php?id=" . urlencode($costSettingId));
    exit;
}

$sql = "
UPDATE costsettings
SET
    PaperTypeId = ?,
    PrintSideId = ?,
    ColourModeId = ?,
    FoldTypeId = ?,
    SizeId = ?,
    Quantity = ?,
    DirectPrice = ?,
    MarkupPercent = ?,
    TotalCost = ?
WHERE CostSettingId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    setFlash('error', 'Prepare failed: ' . mysqli_error($conn));
    header("Location: edit.php?id=" . urlencode($costSettingId));
    exit;
}

mysqli_stmt_bind_param(
    $stmt,
    "sssssiddds",
    $paperTypeId,
    $printSideId,
    $colourModeId,
    $foldTypeId,
    $sizeId,
    $quantity,
    $directPrice,
    $markupPercent,
    $totalCost,
    $costSettingId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Pricing setting updated successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to update pricing setting: ' . mysqli_error($conn));
header("Location: edit.php?id=" . urlencode($costSettingId));
exit;