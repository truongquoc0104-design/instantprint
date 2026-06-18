<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$customerId = $_GET['id'];

$sql = "
SELECT *
FROM customers
WHERE CustomerId = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $customerId
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$customer = mysqli_fetch_assoc($result);

if (!$customer) {
    die("Customer not found.");
}

$orderSql = "
SELECT
    OrderId,
    OrderDate,
    OriginalPrice,
    DiscountAmount,
    TotalPrice,
    Status
FROM orders
WHERE CustomerId = ?
ORDER BY OrderDate DESC
";

$orderStmt = mysqli_prepare($conn, $orderSql);

mysqli_stmt_bind_param(
    $orderStmt,
    "s",
    $customerId
);

mysqli_stmt_execute($orderStmt);

$orders = mysqli_stmt_get_result($orderStmt);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Customer Details</h1>
            <p>View customer profile and order history</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card mb-4">

        <h4>Customer Information</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="200">Full Name</th>
                <td><?= htmlspecialchars($customer['FullName']); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($customer['Email'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($customer['Phone'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Address</th>
                <td><?= htmlspecialchars($customer['Address'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Created At</th>
                <td><?= htmlspecialchars($customer['CreatedAt']); ?></td>
            </tr>
        </table>

    </div>

    <div class="content-card">

        <h4>Order History</h4>

        <table class="table table-bordered table-hover align-middle mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Order ID</th>
                    <th>Order Date</th>
                    <th>Original Price</th>
                    <th>Discount</th>
                    <th>Total Price</th>
                    <th>Status</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($orders) > 0): ?>

                    <?php while ($order = mysqli_fetch_assoc($orders)): ?>
                        <tr>
                            <td><?= htmlspecialchars($order['OrderId']); ?></td>

                            <td><?= htmlspecialchars($order['OrderDate']); ?></td>

                            <td>$<?= number_format($order['OriginalPrice'], 2); ?></td>

                            <td>$<?= number_format($order['DiscountAmount'], 2); ?></td>

                            <td>
                                <strong>
                                    $<?= number_format($order['TotalPrice'], 2); ?>
                                </strong>
                            </td>

                            <td>
                                <span class="badge bg-primary">
                                    <?= htmlspecialchars($order['Status']); ?>
                                </span>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            No orders found for this customer.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>