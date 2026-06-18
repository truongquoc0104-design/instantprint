<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can update admin accounts.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'You do not have permission to update admin users.');
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$adminId = $_POST['admin_id'] ?? '';
$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role'] ?? 'admin';
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($adminId === '' || $fullName === '' || $email === '') {
    setFlash('error', 'Admin ID, full name and email are required.');
    header("Location: index.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', 'Invalid email format.');
    header("Location: edit.php?id=" . urlencode($adminId));
    exit;
}

/*
    Only allow valid roles.
*/
if ($role !== 'admin' && $role !== 'super_admin') {
    $role = 'admin';
}

/*
    Check current admin record.
*/
$currentSql = "
SELECT AdminId, Role
FROM admin
WHERE AdminId = ?
";

$currentStmt = mysqli_prepare($conn, $currentSql);

if (!$currentStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($currentStmt, "s", $adminId);
mysqli_stmt_execute($currentStmt);

$currentResult = mysqli_stmt_get_result($currentStmt);
$currentAdmin = mysqli_fetch_assoc($currentResult);

if (!$currentAdmin) {
    setFlash('error', 'Admin user not found.');
    header("Location: index.php");
    exit;
}

/*
    Prevent removing the last Super Admin.
*/
if ($currentAdmin['Role'] === 'super_admin' && $role !== 'super_admin') {
    $countSql = "
    SELECT COUNT(*) AS total
    FROM admin
    WHERE Role = 'super_admin'
    ";

    $countResult = mysqli_query($conn, $countSql);
    $superAdminCount = mysqli_fetch_assoc($countResult)['total'];

    if ($superAdminCount <= 1) {
        setFlash('error', 'You cannot remove the last Super Admin account.');
        header("Location: edit.php?id=" . urlencode($adminId));
        exit;
    }
}

/*
    Check duplicate email, excluding current admin.
*/
$checkSql = "
SELECT COUNT(*) AS total
FROM admin
WHERE Email = ?
AND AdminId != ?
";

$checkStmt = mysqli_prepare($conn, $checkSql);

if (!$checkStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($checkStmt, "ss", $email, $adminId);
mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);
$count = mysqli_fetch_assoc($checkResult)['total'];

if ($count > 0) {
    setFlash('error', 'This email is already used by another admin.');
    header("Location: edit.php?id=" . urlencode($adminId));
    exit;
}

/*
    If password is empty, update profile and role only.
    If password is filled, update profile, role and password hash.
*/
if ($password !== '' || $confirmPassword !== '') {

    if ($password !== $confirmPassword) {
        setFlash('error', 'Password and confirm password do not match.');
        header("Location: edit.php?id=" . urlencode($adminId));
        exit;
    }

    if (strlen($password) < 6) {
        setFlash('error', 'Password must be at least 6 characters.');
        header("Location: edit.php?id=" . urlencode($adminId));
        exit;
    }

    $passwordHash = password_hash($password, PASSWORD_DEFAULT);

    $sql = "
    UPDATE admin
    SET
        FullName = ?,
        Email = ?,
        Role = ?,
        PasswordHash = ?
    WHERE AdminId = ?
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
        $role,
        $passwordHash,
        $adminId
    );

} else {

    $sql = "
    UPDATE admin
    SET
        FullName = ?,
        Email = ?,
        Role = ?
    WHERE AdminId = ?
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $stmt,
        "ssss",
        $fullName,
        $email,
        $role,
        $adminId
    );
}

if (mysqli_stmt_execute($stmt)) {

    /*
        If current logged-in admin edited their own account,
        update session values.
    */
    if ($_SESSION['admin_id'] === $adminId) {
        $_SESSION['admin_name'] = $fullName;
        $_SESSION['admin_email'] = $email;
        $_SESSION['admin_role'] = $role;
    }

    setFlash('success', 'Admin user updated successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to update admin user: ' . mysqli_error($conn));
header("Location: edit.php?id=" . urlencode($adminId));
exit;