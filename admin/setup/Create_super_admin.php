<?php

require_once '../../includes/config.php';

$fullName = 'Manager Super Admin';
$email = 'Manager@instant.nz';
$password = 'Manager123';
$role = 'super_admin';

$passwordHash = password_hash($password, PASSWORD_DEFAULT);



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
    echo "Super Admin already exists.";
    exit;
}

/*
    Create Super Admin
*/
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
    echo "Super Admin created successfully.";
    echo "<br>";
    echo "Email: " . htmlspecialchars($email);
    echo "<br>";
    echo "Password: " . htmlspecialchars($password);
} else {
    echo "Error: " . mysqli_error($conn);
}