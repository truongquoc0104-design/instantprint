<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: index.php");
    exit;
}

$enquiryId = $_POST['enquiry_id'] ?? '';
$productId = $_POST['product_id'] ?? '';
$costSettingId = $_POST['cost_setting_id'] ?? '';
$discountAmount = $_POST['discount_amount'] ?? '0.00';

if (
    $enquiryId === '' ||
    $productId === '' ||
    $costSettingId === ''
) {
    setFlash('error', 'Please complete all required fields.');
    header("Location: convert_order.php?id=" . urlencode($enquiryId));
    exit;
}

if (!is_numeric($discountAmount)) {
    setFlash('error', 'Discount amount must be numeric.');
    header("Location: convert_order.php?id=" . urlencode($enquiryId));
    exit;
}

$discountAmount = (float)$discountAmount;

/*
    Start transaction.
    This prevents duplicate order creation from the same enquiry.
*/
mysqli_begin_transaction($conn);

try {

    /*
        Lock enquiry row while converting.
        This prevents duplicate conversion if the admin submits twice.
    */
    $enquirySql = "
    SELECT
        EnquiryId,
        FullName,
        Email,
        Phone,
        ConvertedOrderId
    FROM enquiries
    WHERE EnquiryId = ?
    FOR UPDATE
    ";

    $enquiryStmt = mysqli_prepare($conn, $enquirySql);

    if (!$enquiryStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($enquiryStmt, "s", $enquiryId);
    mysqli_stmt_execute($enquiryStmt);

    $enquiryResult = mysqli_stmt_get_result($enquiryStmt);
    $enquiry = mysqli_fetch_assoc($enquiryResult);

    if (!$enquiry) {
        throw new Exception('Enquiry not found.');
    }

    /*
        Stop duplicate conversion.
    */
    if (!empty($enquiry['ConvertedOrderId'])) {
        mysqli_rollback($conn);

        setFlash('error', 'This enquiry has already been converted to an order.');
        header("Location: ../orders/view.php?id=" . urlencode($enquiry['ConvertedOrderId']));
        exit;
    }

    /*
        Validate product.
    */
    $productSql = "
    SELECT ProductId
    FROM products
    WHERE ProductId = ?
    LIMIT 1
    ";

    $productStmt = mysqli_prepare($conn, $productSql);

    if (!$productStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($productStmt, "s", $productId);
    mysqli_stmt_execute($productStmt);

    $productResult = mysqli_stmt_get_result($productStmt);
    $product = mysqli_fetch_assoc($productResult);

    if (!$product) {
        throw new Exception('Selected product was not found.');
    }

    /*
        Get selected cost setting.
    */
    $costSql = "
    SELECT
        CostSettingId,
        Quantity,
        TotalCost
    FROM costsettings
    WHERE CostSettingId = ?
    LIMIT 1
    ";

    $costStmt = mysqli_prepare($conn, $costSql);

    if (!$costStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($costStmt, "s", $costSettingId);
    mysqli_stmt_execute($costStmt);

    $costResult = mysqli_stmt_get_result($costStmt);
    $costSetting = mysqli_fetch_assoc($costResult);

    if (!$costSetting) {
        throw new Exception('Selected cost setting was not found.');
    }

    $quantity = (int)$costSetting['Quantity'];
    $originalPrice = (float)$costSetting['TotalCost'];
    $totalPrice = $originalPrice - $discountAmount;

    if ($totalPrice < 0) {
        $totalPrice = 0;
    }

    $unitPrice = $quantity > 0
        ? round($totalPrice / $quantity, 2)
        : $totalPrice;

    $subtotal = $totalPrice;

    /*
        Generate UUIDs.
    */
    $orderIdQuery = mysqli_query($conn, "SELECT UUID() AS id");
    $orderId = mysqli_fetch_assoc($orderIdQuery)['id'];

    $orderItemIdQuery = mysqli_query($conn, "SELECT UUID() AS id");
    $orderItemId = mysqli_fetch_assoc($orderItemIdQuery)['id'];

    /*
        Find existing customer by email.
    */
    $customerSql = "
    SELECT CustomerId
    FROM customers
    WHERE Email = ?
    LIMIT 1
    ";

    $customerStmt = mysqli_prepare($conn, $customerSql);

    if (!$customerStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param($customerStmt, "s", $enquiry['Email']);
    mysqli_stmt_execute($customerStmt);

    $customerResult = mysqli_stmt_get_result($customerStmt);
    $customer = mysqli_fetch_assoc($customerResult);

    if ($customer) {
        $customerId = $customer['CustomerId'];
    } else {

        $customerIdQuery = mysqli_query($conn, "SELECT UUID() AS id");
        $customerId = mysqli_fetch_assoc($customerIdQuery)['id'];

        $insertCustomerSql = "
        INSERT INTO customers
        (
            CustomerId,
            FullName,
            Email,
            Phone,
            Address
        )
        VALUES
        (
            ?,
            ?,
            ?,
            ?,
            NULL
        )
        ";

        $insertCustomerStmt = mysqli_prepare($conn, $insertCustomerSql);

        if (!$insertCustomerStmt) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $insertCustomerStmt,
            "ssss",
            $customerId,
            $enquiry['FullName'],
            $enquiry['Email'],
            $enquiry['Phone']
        );

        if (!mysqli_stmt_execute($insertCustomerStmt)) {
            throw new Exception(mysqli_error($conn));
        }
    }

    /*
        Create order.
    */
    $orderSql = "
    INSERT INTO orders
    (
        OrderId,
        CustomerId,
        SpecialId,
        OrderDate,
        OriginalPrice,
        DiscountAmount,
        TotalPrice,
        Status
    )
    VALUES
    (
        ?,
        ?,
        NULL,
        NOW(),
        ?,
        ?,
        ?,
        'Pending'
    )
    ";

    $orderStmt = mysqli_prepare($conn, $orderSql);

    if (!$orderStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $orderStmt,
        "ssddd",
        $orderId,
        $customerId,
        $originalPrice,
        $discountAmount,
        $totalPrice
    );

    if (!mysqli_stmt_execute($orderStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    /*
        Create order item.
    */
    $orderItemSql = "
    INSERT INTO orderitems
    (
        OrderItemId,
        OrderId,
        ProductId,
        CostSettingId,
        Quantity,
        UnitPrice,
        Subtotal
    )
    VALUES
    (
        ?,
        ?,
        ?,
        ?,
        ?,
        ?,
        ?
    )
    ";

    $orderItemStmt = mysqli_prepare($conn, $orderItemSql);

    if (!$orderItemStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $orderItemStmt,
        "ssssidd",
        $orderItemId,
        $orderId,
        $productId,
        $costSettingId,
        $quantity,
        $unitPrice,
        $subtotal
    );

    if (!mysqli_stmt_execute($orderItemStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    /*
        Mark enquiry as converted and save the created OrderId.
    */
    $updateEnquirySql = "
    UPDATE enquiries
    SET
        Status = 'replied',
        ConvertedOrderId = ?
    WHERE EnquiryId = ?
    ";

    $updateStmt = mysqli_prepare($conn, $updateEnquirySql);

    if (!$updateStmt) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_stmt_bind_param(
        $updateStmt,
        "ss",
        $orderId,
        $enquiryId
    );

    if (!mysqli_stmt_execute($updateStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    mysqli_commit($conn);

    setFlash('success', 'Enquiry converted to order successfully.');
    header("Location: ../orders/view.php?id=" . urlencode($orderId));
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    setFlash('error', 'Failed to convert enquiry to order: ' . $e->getMessage());
    header("Location: convert_order.php?id=" . urlencode($enquiryId));
    exit;
}