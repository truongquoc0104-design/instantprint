<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$specialId = $_GET['id'];

$checkSql = "
SELECT COUNT(*) AS total
FROM orders
WHERE SpecialId = ?
";

$checkStmt = mysqli_prepare($conn, $checkSql);
mysqli_stmt_bind_param($checkStmt, "s", $specialId);
mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);
$count = mysqli_fetch_assoc($checkResult)['total'];

if ($count > 0) {
    die("Cannot delete this special offer because it is already used by orders.");
}

$sql = "
DELETE FROM specials
WHERE SpecialId = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $specialId);

if (mysqli_stmt_execute($stmt)) {
    header("Location: index.php");
    exit;
}

echo "Error: " . mysqli_error($conn);