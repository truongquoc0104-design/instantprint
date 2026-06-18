<?php

require_once '../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header("Location: cart.php");
    exit;
}

$cart = $_SESSION['cart'] ?? [];

if (empty($cart)) {
    header("Location: cart.php?error=empty_cart");
    exit;
}

$fullName = trim($_POST['full_name'] ?? '');
$email = trim($_POST['email'] ?? '');
$phone = trim($_POST['phone'] ?? '');
$postedSpecialId = $_POST['special_id'] ?? '';

if ($fullName === '' || $email === '') {
    header("Location: cart.php?error=missing_customer_details");
    exit;
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    header("Location: cart.php?error=invalid_email");
    exit;
}

/*
    Calculate cart total.
*/
$originalPrice = 0;

foreach ($cart as $item) {
    $originalPrice += (float)$item['subtotal'];
}

/*
    Promotion logic.
    Free item promotion does not reduce price.
*/
$selectedSpecialId = null;
$discountAmount = 0.00;

if ($postedSpecialId !== '') {

    $specialSql = "
    SELECT
        SpecialId,
        MinOrderAmount,
        DiscountType
    FROM specials
    WHERE SpecialId = ?
    AND IsActive = 1
    AND StartDate <= CURDATE()
    AND EndDate >= CURDATE()
    LIMIT 1
    ";

    $specialStmt = mysqli_prepare($conn, $specialSql);

    if ($specialStmt) {
        mysqli_stmt_bind_param($specialStmt, "s", $postedSpecialId);
        mysqli_stmt_execute($specialStmt);

        $specialResult = mysqli_stmt_get_result($specialStmt);
        $special = mysqli_fetch_assoc($specialResult);

        if (
            $special &&
            $special['DiscountType'] === 'free_item' &&
            $originalPrice >= (float)$special['MinOrderAmount']
        ) {
            $selectedSpecialId = $special['SpecialId'];
        }
    }
}

$totalPrice = $originalPrice - $discountAmount;

if ($totalPrice < 0) {
    $totalPrice = 0;
}

/*
    Generate order UUID.
*/
$orderIdQuery = mysqli_query($conn, "SELECT UUID() AS id");
$orderId = mysqli_fetch_assoc($orderIdQuery)['id'];

mysqli_begin_transaction($conn);

try {

    /*
        Check if customer already exists by email.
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

    mysqli_stmt_bind_param($customerStmt, "s", $email);
    mysqli_stmt_execute($customerStmt);

    $customerResult = mysqli_stmt_get_result($customerStmt);
    $customer = mysqli_fetch_assoc($customerResult);

    if ($customer) {
        $customerId = $customer['CustomerId'];

        /*
            Update latest customer name and phone.
        */
        $updateCustomerSql = "
        UPDATE customers
        SET
            FullName = ?,
            Phone = ?
        WHERE CustomerId = ?
        ";

        $updateCustomerStmt = mysqli_prepare($conn, $updateCustomerSql);

        if (!$updateCustomerStmt) {
            throw new Exception(mysqli_error($conn));
        }

        mysqli_stmt_bind_param(
            $updateCustomerStmt,
            "sss",
            $fullName,
            $phone,
            $customerId
        );

        if (!mysqli_stmt_execute($updateCustomerStmt)) {
            throw new Exception(mysqli_error($conn));
        }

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
            $fullName,
            $email,
            $phone
        );

        if (!mysqli_stmt_execute($insertCustomerStmt)) {
            throw new Exception(mysqli_error($conn));
        }
    }

    /*
        Create order.
        SpecialId will be saved only if the customer selected an eligible promotion.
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
        ?,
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
        "sssddd",
        $orderId,
        $customerId,
        $selectedSpecialId,
        $originalPrice,
        $discountAmount,
        $totalPrice
    );

    if (!mysqli_stmt_execute($orderStmt)) {
        throw new Exception(mysqli_error($conn));
    }

    /*
        Prepare order item insert.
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

    /*
        Prepare artwork insert.
    */
    $artworkSql = "
    INSERT INTO artwork
    (
        ArtworkId,
        OrderItemId,
        FileName,
        FileType
    )
    VALUES
    (
        UUID(),
        ?,
        ?,
        ?
    )
    ";

    $artworkStmt = mysqli_prepare($conn, $artworkSql);

    if (!$artworkStmt) {
        throw new Exception(mysqli_error($conn));
    }

    /*
        Create order items and related artwork records.
    */
    foreach ($cart as $item) {

        $orderItemIdQuery = mysqli_query($conn, "SELECT UUID() AS id");
        $orderItemId = mysqli_fetch_assoc($orderItemIdQuery)['id'];

        $productId = $item['product_id'];
        $costSettingId = $item['cost_setting_id'];
        $quantity = (int)$item['quantity'];
        $unitPrice = (float)$item['unit_price'];
        $subtotal = (float)$item['subtotal'];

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
            Save artwork for this order item if uploaded.
        */
        $artworkFile = $item['artwork_file'] ?? '';
        $artworkFileType = $item['artwork_file_type'] ?? '';

        if (!empty($artworkFile)) {

            mysqli_stmt_bind_param(
                $artworkStmt,
                "sss",
                $orderItemId,
                $artworkFile,
                $artworkFileType
            );

            if (!mysqli_stmt_execute($artworkStmt)) {
                throw new Exception(mysqli_error($conn));
            }
        }
    }

    mysqli_commit($conn);

    /*
        Clear cart after successful order request.
    */
    unset($_SESSION['cart']);

    header("Location: order_success.php?order_id=" . urlencode($orderId));
    exit;

} catch (Exception $e) {

    mysqli_rollback($conn);

    header("Location: cart.php?error=submit_failed");
    exit;
}