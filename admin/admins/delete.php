<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can delete admin accounts.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'You do not have permission to delete admin users.');
    header("Location: ../dashboard.php");
    exit;
}

if (!isset($_GET['id'])) {
    setFlash('error', 'Admin ID is missing.');
    header("Location: index.php");
    exit;
}

$adminId = $_GET['id'];

/*
    Prevent current logged-in admin from deleting themselves.
*/
if ($adminId === $_SESSION['admin_id']) {
    setFlash('error', 'You cannot delete your own admin account.');
    header("Location: index.php");
    exit;
}

/*
    Check target admin.
*/
$targetSql = "
SELECT
    AdminId,
    Role
FROM admin
WHERE AdminId = ?
";

$targetStmt = mysqli_prepare($conn, $targetSql);

if (!$targetStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($targetStmt, "s", $adminId);
mysqli_stmt_execute($targetStmt);

$targetResult = mysqli_stmt_get_result($targetStmt);
$targetAdmin = mysqli_fetch_assoc($targetResult);

if (!$targetAdmin) {
    setFlash('error', 'Admin user not found.');
    header("Location: index.php");
    exit;
}

/*
    Prevent deleting the last admin account.
*/
$countSql = "
SELECT COUNT(*) AS total
FROM admin
";

$countResult = mysqli_query($conn, $countSql);
$totalAdmins = mysqli_fetch_assoc($countResult)['total'];

if ($totalAdmins <= 1) {
    setFlash('error', 'Cannot delete the last admin account.');
    header("Location: index.php");
    exit;
}

/*
    Prevent deleting the last Super Admin.
*/
if ($targetAdmin['Role'] === 'super_admin') {
    $superAdminSql = "
    SELECT COUNT(*) AS total
    FROM admin
    WHERE Role = 'super_admin'
    ";

    $superAdminResult = mysqli_query($conn, $superAdminSql);
    $superAdminCount = mysqli_fetch_assoc($superAdminResult)['total'];

    if ($superAdminCount <= 1) {
        setFlash('error', 'Cannot delete the last Super Admin account.');
        header("Location: index.php");
        exit;
    }
}

/*
    Delete admin user.
*/
$sql = "
DELETE FROM admin
WHERE AdminId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $adminId);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Admin user deleted successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to delete admin user: ' . mysqli_error($conn));
header("Location: index.php");
exit;