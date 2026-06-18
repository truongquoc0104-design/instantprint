<?php

$host = "localhost";
$username = "root";
$password = "root";
$database = "instantprintdb";

$conn = mysqli_connect(
    $host,
    $username,
    $password,
    $database
);

if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

mysqli_set_charset($conn, "utf8mb4");

define('BASE_URL', '');
define('SITE_NAME', 'InstantPrint Admin');