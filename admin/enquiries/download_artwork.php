<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';

if (!isset($_GET['id'])) {
    die("Enquiry ID is missing.");
}

$enquiryId = $_GET['id'];

$sql = "
SELECT ArtworkFile
FROM enquiries
WHERE EnquiryId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $enquiryId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$enquiry = mysqli_fetch_assoc($result);

if (!$enquiry || empty($enquiry['ArtworkFile'])) {
    die("Artwork file not found.");
}

$filePathFromDb = $enquiry['ArtworkFile'];

/*
    Full server path
*/
$fullPath = realpath(__DIR__ . '/../../' . $filePathFromDb);

/*
    Upload folder path
*/
$uploadFolder = realpath(__DIR__ . '/../../assets/uploads/artworks');

/*
    Security check:
    Only allow files inside assets/uploads/artworks
*/
if (
    !$fullPath ||
    !$uploadFolder ||
    strpos($fullPath, $uploadFolder) !== 0 ||
    !file_exists($fullPath)
) {
    die("Invalid artwork file.");
}

$fileName = basename($fullPath);
$fileSize = filesize($fullPath);

header('Content-Description: File Transfer');
header('Content-Type: application/octet-stream');
header('Content-Disposition: attachment; filename="' . $fileName . '"');
header('Content-Length: ' . $fileSize);
header('Cache-Control: must-revalidate');
header('Pragma: public');
header('Expires: 0');

readfile($fullPath);
exit;