<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can delete customers.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'Only Super Admin can delete customer records.');
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$customerId = $_POST['customer_id'] ?? '';

if ($customerId === '') {
    setFlash('error', 'Customer ID is missing.');
    header("Location: index.php");
    exit;
}

/*
    Check customer exists.
*/
$customerSql = "
SELECT
    CustomerId,
    FullName,
    Email
FROM customers
WHERE CustomerId = ?
";

$customerStmt = mysqli_prepare($conn, $customerSql);

if (!$customerStmt) {
    setFlash('error', 'Prepare failed: ' . mysqli_error($conn));
    header("Location: index.php");
    exit;
}

mysqli_stmt_bind_param($customerStmt, "s", $customerId);
mysqli_stmt_execute($customerStmt);

$customerResult = mysqli_stmt_get_result($customerStmt);
$customer = mysqli_fetch_assoc($customerResult);

if (!$customer) {
    setFlash('error', 'Customer not found.');
    header("Location: index.php");
    exit;
}

/*
    Check if customer has existing orders.
    Customers linked to orders should not be deleted because orders are business records.
*/
$orderCheckSql = "
SELECT COUNT(*) AS total
FROM orders
WHERE CustomerId = ?
";

$orderCheckStmt = mysqli_prepare($conn, $orderCheckSql);

if (!$orderCheckStmt) {
    setFlash('error', 'Prepare failed: ' . mysqli_error($conn));
    header("Location: index.php");
    exit;
}

mysqli_stmt_bind_param($orderCheckStmt, "s", $customerId);
mysqli_stmt_execute($orderCheckStmt);

$orderCheckResult = mysqli_stmt_get_result($orderCheckStmt);
$orderCheck = mysqli_fetch_assoc($orderCheckResult);

if ((int)$orderCheck['total'] > 0) {
    setFlash(
        'error',
        'This customer cannot be deleted because they have existing orders. You can keep the customer record for order history.'
    );
    header("Location: index.php");
    exit;
}

/*
    Delete customer only if no orders exist.
*/
$deleteSql = "
DELETE FROM customers
WHERE CustomerId = ?
";

$deleteStmt = mysqli_prepare($conn, $deleteSql);

if (!$deleteStmt) {
    setFlash('error', 'Prepare failed: ' . mysqli_error($conn));
    header("Location: index.php");
    exit;
}

mysqli_stmt_bind_param($deleteStmt, "s", $customerId);

if (mysqli_stmt_execute($deleteStmt)) {
    setFlash('success', 'Customer deleted successfully.');
    header("Location: index.php");
    exit;
}

setFlash('error', 'Failed to delete customer: ' . mysqli_error($conn));
header("Location: index.php");
exit;