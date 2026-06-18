<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$orderId = $_GET['id'];

$orderSql = "
SELECT
    o.*,
    c.FullName,
    c.Email,
    c.Phone,
    c.Address,
    s.Title AS SpecialTitle
FROM orders o
JOIN customers c
ON o.CustomerId = c.CustomerId
LEFT JOIN specials s
ON o.SpecialId = s.SpecialId
WHERE o.OrderId = ?
";

$stmt = mysqli_prepare($conn, $orderSql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $orderId);
mysqli_stmt_execute($stmt);

$orderResult = mysqli_stmt_get_result($stmt);
$order = mysqli_fetch_assoc($orderResult);

if (!$order) {
    die("Order not found.");
}

$itemSql = "
SELECT
    oi.OrderItemId,
    oi.Quantity,
    oi.UnitPrice,
    oi.Subtotal,
    p.ProductName,
    pt.PaperTypeName,
    ps.PrintSideName,
    cm.ColourModeName,
    ft.FoldTypeName,
    sz.SizeName,
    a.FileName AS ArtworkFile,
    a.FileType AS ArtworkFileType
FROM orderitems oi
JOIN products p
ON oi.ProductId = p.ProductId
JOIN costsettings cs
ON oi.CostSettingId = cs.CostSettingId
JOIN papertypes pt
ON cs.PaperTypeId = pt.PaperTypeId
JOIN printsides ps
ON cs.PrintSideId = ps.PrintSideId
JOIN colourmodes cm
ON cs.ColourModeId = cm.ColourModeId
LEFT JOIN foldtypes ft
ON cs.FoldTypeId = ft.FoldTypeId
JOIN sizes sz
ON cs.SizeId = sz.SizeId
LEFT JOIN artwork a
ON oi.OrderItemId = a.OrderItemId
WHERE oi.OrderId = ?
";

$itemStmt = mysqli_prepare($conn, $itemSql);

if (!$itemStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($itemStmt, "s", $orderId);
mysqli_stmt_execute($itemStmt);

$items = mysqli_stmt_get_result($itemStmt);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Order Details</h1>
            <p>View customer order request and uploaded artwork</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card mb-4">

        <h4>Customer Information</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="200">Customer Name</th>
                <td><?= htmlspecialchars($order['FullName']); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($order['Email'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($order['Phone'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Address</th>
                <td><?= htmlspecialchars($order['Address'] ?? 'N/A'); ?></td>
            </tr>
        </table>

    </div>

    <div class="content-card mb-4">

        <h4>Order Summary</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="200">Order ID</th>
                <td><?= htmlspecialchars($order['OrderId']); ?></td>
            </tr>

            <tr>
                <th>Order Date</th>
                <td><?= htmlspecialchars($order['OrderDate']); ?></td>
            </tr>

            <tr>
                <th>Special Offer</th>
                <td><?= htmlspecialchars($order['SpecialTitle'] ?? 'None'); ?></td>
            </tr>

            <tr>
                <th>Original Price</th>
                <td>$<?= number_format((float)$order['OriginalPrice'], 2); ?></td>
            </tr>

            <tr>
                <th>Discount</th>
                <td>$<?= number_format((float)$order['DiscountAmount'], 2); ?></td>
            </tr>

            <tr>
                <th>Total Price</th>
                <td>
                    <strong>
                        $<?= number_format((float)$order['TotalPrice'], 2); ?>
                    </strong>
                </td>
            </tr>
        </table>

        <form action="update_status.php" method="POST" class="mt-3">

            <input 
                type="hidden" 
                name="order_id" 
                value="<?= htmlspecialchars($order['OrderId']); ?>">

            <div class="row align-items-end">

                <div class="col-md-4">
                    <label class="form-label">
                        Order Status
                    </label>

                    <select name="status" class="form-control" required>
                        <?php
                            $statuses = [
                                'Pending',
                                'Processing',
                                'Completed',
                                'Cancelled'
                            ];
                        ?>

                        <?php foreach ($statuses as $status): ?>
                            <option 
                                value="<?= $status; ?>"
                                <?= $order['Status'] === $status ? 'selected' : ''; ?>>
                                <?= $status; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary">
                        Update Status
                    </button>
                </div>

            </div>

        </form>

    </div>

    <div class="content-card">

        <h4>Order Items</h4>

        <table class="table table-bordered table-hover align-middle mt-3">
            <thead class="table-dark">
                <tr>
                    <th>Product</th>
                    <th>Paper</th>
                    <th>Side</th>
                    <th>Colour</th>
                    <th>Fold</th>
                    <th>Size</th>
                    <th>Qty</th>
                    <th>Unit Price</th>
                    <th>Subtotal</th>
                    <th width="170">Artwork</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($items) > 0): ?>

                    <?php while ($item = mysqli_fetch_assoc($items)): ?>
                        <tr>
                            <td><?= htmlspecialchars($item['ProductName']); ?></td>

                            <td><?= htmlspecialchars($item['PaperTypeName']); ?></td>

                            <td><?= htmlspecialchars($item['PrintSideName']); ?></td>

                            <td><?= htmlspecialchars($item['ColourModeName']); ?></td>

                            <td><?= htmlspecialchars($item['FoldTypeName'] ?? 'N/A'); ?></td>

                            <td><?= htmlspecialchars($item['SizeName']); ?></td>

                            <td><?= htmlspecialchars($item['Quantity']); ?></td>

                            <td>$<?= number_format((float)$item['UnitPrice'], 2); ?></td>

                            <td>
                                <strong>
                                    $<?= number_format((float)$item['Subtotal'], 2); ?>
                                </strong>
                            </td>

                            <td>
                                <?php if (!empty($item['ArtworkFile'])): ?>

                                    <a 
                                        href="<?= BASE_URL . '/' . htmlspecialchars($item['ArtworkFile']); ?>" 
                                        target="_blank"
                                        class="btn btn-sm btn-success">
                                        View Artwork
                                    </a>

                                    <br>

                                    <small class="text-muted">
                                        <?= htmlspecialchars(basename($item['ArtworkFile'])); ?>

                                        <?php if (!empty($item['ArtworkFileType'])): ?>
                                            (<?= htmlspecialchars($item['ArtworkFileType']); ?>)
                                        <?php endif; ?>
                                    </small>

                                <?php else: ?>

                                    <span class="text-muted">
                                        No artwork
                                    </span>

                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="text-center">
                            No order items found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>