<?php

require_once '../includes/config.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: login.php");
    exit;
}

$email = trim($_POST['email'] ?? '');
$password = trim($_POST['password'] ?? '');

if ($email === '' || $password === '') {
    setFlash('error', 'Please enter both email and password.');
    header("Location: login.php");
    exit;
}

$sql = "
SELECT
    AdminId,
    FullName,
    Email,
    PasswordHash,
    Role
FROM admin
WHERE Email = ?
LIMIT 1
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    setFlash('error', 'Login system error. Please try again.');
    header("Location: login.php");
    exit;
}

mysqli_stmt_bind_param($stmt, "s", $email);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);

if ($admin && password_verify($password, $admin['PasswordHash'])) {
    session_regenerate_id(true);

    $_SESSION['admin_id'] = $admin['AdminId'];
    $_SESSION['admin_name'] = $admin['FullName'];
    $_SESSION['admin_email'] = $admin['Email'];
    $_SESSION['admin_role'] = $admin['Role'];

    header("Location: dashboard.php");
    exit;
}

setFlash('error', 'Invalid email or password.');
header("Location: login.php");
exit;