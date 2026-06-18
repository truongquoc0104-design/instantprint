<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$artworkId = $_GET['id'];

$sql = "
SELECT
    a.ArtworkId,
    a.FileName,
    a.FileType,
    a.FilePath,
    a.UploadedAt,

    oi.OrderItemId,
    oi.Quantity,
    oi.UnitPrice,
    oi.Subtotal,

    o.OrderId,
    o.OrderDate,
    o.Status,
    o.TotalPrice,

    p.ProductName,

    c.FullName,
    c.Email,
    c.Phone,
    c.Address,

    pt.PaperTypeName,
    ps.PrintSideName,
    cm.ColourModeName,
    ft.FoldTypeName,
    sz.SizeName

FROM artwork a

JOIN orderitems oi
ON a.OrderItemId = oi.OrderItemId

JOIN orders o
ON oi.OrderId = o.OrderId

JOIN products p
ON oi.ProductId = p.ProductId

JOIN customers c
ON o.CustomerId = c.CustomerId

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

WHERE a.ArtworkId = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $artworkId
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$artwork = mysqli_fetch_assoc($result);

if (!$artwork) {
    die("Artwork not found.");
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Artwork Details</h1>
            <p>Review uploaded artwork file and order information</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card mb-4">

        <h4>Artwork File</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="220">File Name</th>
                <td><?= htmlspecialchars($artwork['FileName']); ?></td>
            </tr>

            <tr>
                <th>File Type</th>
                <td><?= htmlspecialchars($artwork['FileType'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Uploaded At</th>
                <td><?= htmlspecialchars($artwork['UploadedAt']); ?></td>
            </tr>

            <tr>
                <th>File Path</th>
                <td>
                    <?php if (!empty($artwork['FilePath'])): ?>
                        <a 
                            href="<?= htmlspecialchars($artwork['FilePath']); ?>" 
                            target="_blank">
                            <?= htmlspecialchars($artwork['FilePath']); ?>
                        </a>
                    <?php else: ?>
                        N/A
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <?php if (!empty($artwork['FilePath'])): ?>

            <a 
                href="<?= htmlspecialchars($artwork['FilePath']); ?>" 
                target="_blank"
                class="btn btn-success">
                Open Artwork File
            </a>

        <?php endif; ?>

    </div>

    <div class="content-card mb-4">

        <h4>Customer Information</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="220">Customer Name</th>
                <td><?= htmlspecialchars($artwork['FullName']); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($artwork['Email'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($artwork['Phone'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Address</th>
                <td><?= htmlspecialchars($artwork['Address'] ?? 'N/A'); ?></td>
            </tr>
        </table>

    </div>

    <div class="content-card mb-4">

        <h4>Order Information</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="220">Order ID</th>
                <td><?= htmlspecialchars($artwork['OrderId']); ?></td>
            </tr>

            <tr>
                <th>Order Date</th>
                <td><?= htmlspecialchars($artwork['OrderDate']); ?></td>
            </tr>

            <tr>
                <th>Status</th>
                <td><?= htmlspecialchars($artwork['Status']); ?></td>
            </tr>

            <tr>
                <th>Total Price</th>
                <td>$<?= number_format($artwork['TotalPrice'], 2); ?></td>
            </tr>
        </table>

        <a 
            href="../orders/view.php?id=<?= htmlspecialchars($artwork['OrderId']); ?>" 
            class="btn btn-primary">
            View Order
        </a>

    </div>

    <div class="content-card">

        <h4>Print Specifications</h4>

        <table class="table table-bordered mt-3">
            <tr>
                <th width="220">Product</th>
                <td><?= htmlspecialchars($artwork['ProductName']); ?></td>
            </tr>

            <tr>
                <th>Paper Type</th>
                <td><?= htmlspecialchars($artwork['PaperTypeName']); ?></td>
            </tr>

            <tr>
                <th>Print Side</th>
                <td><?= htmlspecialchars($artwork['PrintSideName']); ?></td>
            </tr>

            <tr>
                <th>Colour Mode</th>
                <td><?= htmlspecialchars($artwork['ColourModeName']); ?></td>
            </tr>

            <tr>
                <th>Fold Type</th>
                <td><?= htmlspecialchars($artwork['FoldTypeName'] ?? 'N/A'); ?></td>
            </tr>

            <tr>
                <th>Size</th>
                <td><?= htmlspecialchars($artwork['SizeName']); ?></td>
            </tr>

            <tr>
                <th>Quantity</th>
                <td><?= htmlspecialchars($artwork['Quantity']); ?></td>
            </tr>

            <tr>
                <th>Unit Price</th>
                <td>$<?= number_format($artwork['UnitPrice'], 2); ?></td>
            </tr>

            <tr>
                <th>Subtotal</th>
                <td>$<?= number_format($artwork['Subtotal'], 2); ?></td>
            </tr>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>