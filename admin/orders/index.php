<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$sql = "
SELECT
    o.OrderId,
    o.OrderDate,
    o.OriginalPrice,
    o.DiscountAmount,
    o.TotalPrice,
    o.Status,
    c.FullName,
    c.Email
FROM orders o
JOIN customers c
ON o.CustomerId = c.CustomerId
ORDER BY o.OrderDate DESC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Orders</h1>
            <p>Manage customer orders converted from customer enquiries</p>
        </div>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Order Date</th>
                    <th>Original Price</th>
                    <th>Discount</th>
                    <th>Total</th>
                    <th>Status</th>
                    <th width="120">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($row['FullName']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Email'] ?? 'N/A'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['OrderDate']); ?>
                            </td>

                            <td>
                                $<?= number_format((float)$row['OriginalPrice'], 2); ?>
                            </td>

                            <td>
                                $<?= number_format((float)$row['DiscountAmount'], 2); ?>
                            </td>

                            <td>
                                <strong>
                                    $<?= number_format((float)$row['TotalPrice'], 2); ?>
                                </strong>
                            </td>

                            <td>
                                <?php
                                    $statusClass = 'bg-secondary';

                                    if ($row['Status'] === 'Pending') {
                                        $statusClass = 'bg-warning text-dark';
                                    } elseif ($row['Status'] === 'Processing') {
                                        $statusClass = 'bg-primary';
                                    } elseif ($row['Status'] === 'Completed') {
                                        $statusClass = 'bg-success';
                                    } elseif ($row['Status'] === 'Cancelled') {
                                        $statusClass = 'bg-danger';
                                    }
                                ?>

                                <span class="badge <?= $statusClass; ?>">
                                    <?= htmlspecialchars($row['Status']); ?>
                                </span>
                            </td>

     <td>
    <div class="order-action-buttons">

        <a 
            href="view.php?id=<?= htmlspecialchars($row['OrderId']); ?>" 
            class="admin-action-btn view-btn">
            View
        </a>

        <?php if (
            isset($_SESSION['admin_role']) &&
            $_SESSION['admin_role'] === 'super_admin' &&
            in_array($row['Status'], ['Pending', 'Cancelled'])
        ): ?>
            <form 
                action="delete.php" 
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this order? This action cannot be undone.');">

                <input 
                    type="hidden" 
                    name="order_id" 
                    value="<?= htmlspecialchars($row['OrderId']); ?>">

                <button type="submit" class="admin-action-btn delete-btn">
                    Delete
                </button>
            </form>
        <?php endif; ?>

    </div>
</td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            No orders found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>