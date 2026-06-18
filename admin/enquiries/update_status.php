<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$enquiryId = $_POST['enquiry_id'] ?? '';
$status = $_POST['status'] ?? 'new';

$allowedStatuses = [
    'new',
    'read',
    'replied'
];

if ($enquiryId === '' || !in_array($status, $allowedStatuses)) {
    setFlash('error', 'Invalid enquiry status update.');
    header("Location: index.php");
    exit;
}

$sql = "
UPDATE enquiries
SET Status = ?
WHERE EnquiryId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "ss",
    $status,
    $enquiryId
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Enquiry status updated successfully.');
    header("Location: view.php?id=" . urlencode($enquiryId));
    exit;
}

setFlash('error', 'Failed to update enquiry status.');
header("Location: view.php?id=" . urlencode($enquiryId));
exit;