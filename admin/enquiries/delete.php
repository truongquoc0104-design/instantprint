<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    setFlash('error', 'Enquiry ID is missing.');
    header("Location: index.php");
    exit;
}

$enquiryId = $_GET['id'];

$sql = "
DELETE FROM enquiries
WHERE EnquiryId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $enquiryId);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Enquiry deleted successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to delete enquiry.');
header("Location: index.php");
exit;