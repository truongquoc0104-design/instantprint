<?php

require_once '../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$productId = $_POST['product_id'] ?? '';
$productName = trim($_POST['product_name'] ?? '');
$costSettingId = $_POST['cost_setting_id'] ?? '';

$returnPage = 'index.php';

if ($productName === 'Flyer') {
    $returnPage = 'flyers.php';
} elseif ($productName === 'Trifold') {
    $returnPage = 'trifolds.php';
}

if ($productId === '' || $productName === '' || $costSettingId === '') {
    header("Location: " . $returnPage . "?error=missing_cart_fields");
    exit;
}

/*
    Get product.
*/
$productSql = "
SELECT
    ProductId,
    ProductName
FROM products
WHERE ProductId = ?
LIMIT 1
";

$productStmt = mysqli_prepare($conn, $productSql);

if (!$productStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($productStmt, "s", $productId);
mysqli_stmt_execute($productStmt);

$productResult = mysqli_stmt_get_result($productStmt);
$product = mysqli_fetch_assoc($productResult);

if (!$product) {
    header("Location: " . $returnPage . "?error=invalid_product");
    exit;
}

/*
    Get selected cost setting.
*/
$costSql = "
SELECT
    cs.CostSettingId,
    cs.Quantity,
    cs.DirectPrice,
    cs.MarkupPercent,
    cs.TotalCost,
    pt.PaperTypeName,
    ps.PrintSideName,
    cm.ColourModeName,
    ft.FoldTypeName,
    s.SizeName
FROM costsettings cs
JOIN papertypes pt
ON cs.PaperTypeId = pt.PaperTypeId
JOIN printsides ps
ON cs.PrintSideId = ps.PrintSideId
JOIN colourmodes cm
ON cs.ColourModeId = cm.ColourModeId
LEFT JOIN foldtypes ft
ON cs.FoldTypeId = ft.FoldTypeId
JOIN sizes s
ON cs.SizeId = s.SizeId
WHERE cs.CostSettingId = ?
LIMIT 1
";

$costStmt = mysqli_prepare($conn, $costSql);

if (!$costStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($costStmt, "s", $costSettingId);
mysqli_stmt_execute($costStmt);

$costResult = mysqli_stmt_get_result($costStmt);
$cost = mysqli_fetch_assoc($costResult);

if (!$cost) {
    header("Location: " . $returnPage . "?error=invalid_cost_setting");
    exit;
}

/*
    Artwork upload.
*/
$artworkFilePath = null;
$artworkOriginalName = null;
$artworkFileType = null;

if (
    isset($_FILES['artwork_file']) &&
    $_FILES['artwork_file']['error'] !== UPLOAD_ERR_NO_FILE
) {
    if ($_FILES['artwork_file']['error'] !== UPLOAD_ERR_OK) {
        header("Location: " . $returnPage . "?error=upload_failed");
        exit;
    }

    $maxFileSize = 10 * 1024 * 1024;

    if ($_FILES['artwork_file']['size'] > $maxFileSize) {
        header("Location: " . $returnPage . "?error=file_too_large");
        exit;
    }

    $allowedExtensions = [
        'pdf',
        'png',
        'jpg',
        'jpeg'
    ];

    $allowedMimeTypes = [
        'application/pdf',
        'image/png',
        'image/jpeg'
    ];

    $artworkOriginalName = $_FILES['artwork_file']['name'];
    $extension = strtolower(pathinfo($artworkOriginalName, PATHINFO_EXTENSION));

    if (!in_array($extension, $allowedExtensions)) {
        header("Location: " . $returnPage . "?error=invalid_file_type");
        exit;
    }

    $fileInfo = finfo_open(FILEINFO_MIME_TYPE);
    $mimeType = finfo_file($fileInfo, $_FILES['artwork_file']['tmp_name']);
    finfo_close($fileInfo);

    if (!in_array($mimeType, $allowedMimeTypes)) {
        header("Location: " . $returnPage . "?error=invalid_file_type");
        exit;
    }

    $uploadDir = __DIR__ . '/../assets/uploads/artworks/';

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $safeFileName = uniqid('cart_artwork_', true) . '.' . $extension;
    $uploadPath = $uploadDir . $safeFileName;

    if (!move_uploaded_file($_FILES['artwork_file']['tmp_name'], $uploadPath)) {
        header("Location: " . $returnPage . "?error=upload_failed");
        exit;
    }

    $artworkFilePath = 'assets/uploads/artworks/' . $safeFileName;
    $artworkFileType = strtoupper($extension);
}

if (!isset($_SESSION['cart'])) {
    $_SESSION['cart'] = [];
}

/*
    Make each add-to-cart action a separate cart row.
    This allows customer to add same product/options with different artwork.
*/
$cartKey = uniqid('cart_', true);

$quantity = (int)$cost['Quantity'];
$subtotal = (float)$cost['TotalCost'];

$unitPrice = $quantity > 0
    ? round($subtotal / $quantity, 2)
    : $subtotal;

$_SESSION['cart'][$cartKey] = [
    'product_id' => $product['ProductId'],
    'product_name' => $product['ProductName'],
    'cost_setting_id' => $cost['CostSettingId'],
    'paper_type' => $cost['PaperTypeName'],
    'print_side' => $cost['PrintSideName'],
    'colour_mode' => $cost['ColourModeName'],
    'fold_type' => $cost['FoldTypeName'] ?: 'No Fold',
    'size' => $cost['SizeName'],
    'quantity' => $quantity,
    'unit_price' => $unitPrice,
    'subtotal' => $subtotal,
    'artwork_file' => $artworkFilePath,
    'artwork_original_name' => $artworkOriginalName,
    'artwork_file_type' => $artworkFileType
];

header("Location: cart.php?added=1");
exit;