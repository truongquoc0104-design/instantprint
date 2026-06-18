<?php

require_once '../includes/config.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: contact.php");
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$productName = trim($_POST['product_name'] ?? '');
$message = trim($_POST['message'] ?? '');

if (
    $fullName === '' ||
    $email === '' ||
    $message === ''
) {
    header("Location: contact.php?error=1");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: contact.php?error=1");
    exit;
}

$allowedProducts = [
    '',
    'Flyer',
    'Trifold'
];

if (!in_array($productName, $allowedProducts)) {
    $productName = '';
}

$sql = "
INSERT INTO enquiries
(
    EnquiryId,
    FullName,
    Email,
    Phone,
    ProductName,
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
    'new'
)
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "sssss",
    $fullName,
    $email,
    $phone,
    $productName,
    $message
);

if (mysqli_stmt_execute($stmt)) {
    header("Location: contact.php?success=1");
    exit;
}

header("Location: contact.php?error=1");
exit;