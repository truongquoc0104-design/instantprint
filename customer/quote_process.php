<?php

require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$productName = trim($_POST['product_name'] ?? '');
$paperType = trim($_POST['paper_type'] ?? '');
$printSide = trim($_POST['print_side'] ?? '');
$colourMode = trim($_POST['colour_mode'] ?? '');
$foldType = trim($_POST['fold_type'] ?? '');
$quantity = trim($_POST['quantity'] ?? '');
$message = trim($_POST['message'] ?? '');

$allowedProducts = [
    'Flyer',
    'Trifold'
];

if (!in_array($productName, $allowedProducts)) {
    header("Location: index.php?error=invalid_product");
    exit;
}

$returnPage = $productName === 'Trifold'
    ? 'trifolds.php'
    : 'flyers.php';

/*
    Required field validation
*/
if (
    $fullName === '' ||
    $email === '' ||
    $productName === '' ||
    $paperType === '' ||
    $printSide === '' ||
    $colourMode === '' ||
    $quantity === ''
) {
    header("Location: " . $returnPage . "?error=missing_fields");
    exit;
}

if ($productName === 'Trifold' && $foldType === '') {
    header("Location: " . $returnPage . "?error=missing_fold_type");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: " . $returnPage . "?error=invalid_email");
    exit;
}

if (!ctype_digit($quantity) || (int)$quantity <= 0) {
    header("Location: " . $returnPage . "?error=invalid_quantity");
    exit;
}

$quantity = (int)$quantity;

if ($productName === 'Flyer') {
    $foldType = '';
}

if ($message === '') {
    $message = 'Quote request submitted from the customer product page.';
}

/*
    Artwork upload
*/
$artworkFilePath = null;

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

    $originalFileName = $_FILES['artwork_file']['name'];
    $extension = strtolower(pathinfo($originalFileName, PATHINFO_EXTENSION));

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

    $safeFileName = uniqid('artwork_', true) . '.' . $extension;
    $uploadPath = $uploadDir . $safeFileName;

    if (!move_uploaded_file($_FILES['artwork_file']['tmp_name'], $uploadPath)) {
        header("Location: " . $returnPage . "?error=upload_failed");
        exit;
    }

    $artworkFilePath = 'assets/uploads/artworks/' . $safeFileName;
}

/*
    Save enquiry
*/
$sql = "
INSERT INTO enquiries
(
    EnquiryId,
    FullName,
    Email,
    Phone,
    ProductName,
    PaperType,
    PrintSide,
    ColourMode,
    FoldType,
    Quantity,
    ArtworkFile,
    Message,
    Status
)
VALUES
(
    UUID(),
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    ?,
    'new'
)
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ssssssssiss",
    $fullName,
    $email,
    $phone,
    $productName,
    $paperType,
    $printSide,
    $colourMode,
    $foldType,
    $quantity,
    $artworkFilePath,
    $message
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: " . $returnPage . "?success=1");
    exit;
}

header("Location: " . $returnPage . "?error=save_failed");
exit;