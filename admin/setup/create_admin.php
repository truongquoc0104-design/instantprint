<?php

require_once '../../includes/config.php';
require_once '../../includes/functions.php';

$fullName = "System Admin";
$email = "admin@instantprint.com";
$password = "admin123";

$passwordHash = password_hash($password, PASSWORD_DEFAULT);

$sql = "
INSERT INTO admin
(
    AdminId,
    FullName,
    Email,
    PasswordHash
)
VALUES
(
    UUID(),
    ?,
    ?,
    ?
)
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "sss",
    $fullName,
    $email,
    $passwordHash
);

if (mysqli_stmt_execute($stmt)) {
    echo "Admin created successfully.<br>";
    echo "Email: " . $email . "<br>";
    echo "Password: " . $password;
} else {
    echo "Error: " . mysqli_error($conn);
}