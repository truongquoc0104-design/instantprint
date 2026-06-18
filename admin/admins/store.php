<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can create admin accounts.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'You do not have permission to create admin users.');
    header("Location: ../dashboard.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: create.php");
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$role = $_POST['role'] ?? 'admin';
$password = $_POST['password'] ?? '';
$confirmPassword = $_POST['confirm_password'] ?? '';

if ($fullName === '' || $email === '' || $password === '') {
    setFlash('error', 'Full name, email and password are required.');
    header("Location: create.php");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    setFlash('error', 'Invalid email format.');
    header("Location: create.php");
    exit;
}

if ($password !== $confirmPassword) {
    setFlash('error', 'Password and confirm password do not match.');
    header("Location: create.php");
    exit;
}

if (strlen($password) < 6) {
    setFlash('error', 'Password must be at least 6 characters.');
    header("Location: create.php");
    exit;
}

/*
    Only allow valid roles.
*/
if ($role !== 'admin' && $role !== 'super_admin') {
    $role = 'admin';
}

/*
    Check duplicate email
*/
$checkSql = "
SELECT COUNT(*) AS total
FROM admin
WHERE Email = ?
";

$checkStmt = mysqli_prepare($conn, $checkSql);

if (!$checkStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($checkStmt, "s", $email);
mysqli_stmt_execute($checkStmt);

$checkResult = mysqli_stmt_get_result($checkStmt);
$count = mysqli_fetch_assoc($checkResult)['total'];

if ($count > 0) {
    setFlash('error', 'This email is already used by another admin.');
    header("Location: create.php");
    exit;
}

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "
INSERT INTO admin
(
    AdminId,
    FullName,
    Email,
    PasswordHash,
    Role
)
VALUES
(
    UUID(),
    ?,
    ?,
    ?,
    ?
)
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
    $passwordHash,
    $role
);

if (mysqli_stmt_execute($stmt)) {
    setFlash('success', 'Admin user created successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to create admin user: ' . mysqli_error($conn));
header("Location: create.php");
exit;