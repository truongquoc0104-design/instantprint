<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    setFlash('error', 'Enquiry ID is missing.');
    header("Location: index.php");
    exit;
}

$enquiryId = $_GET['id'];

$enquirySql = "
SELECT
    EnquiryId,
    FullName,
    Email,
    Phone,
    ProductName,
    PaperType,
    PrintSide,
    ColourMode,
    FoldType,
    Quantity,
    ArtworkFile,
    Message,
    Status,
    ConvertedOrderId,
    CreatedAt
FROM enquiries
WHERE EnquiryId = ?
";

$stmt = mysqli_prepare($conn, $enquirySql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $enquiryId);
mysqli_stmt_execute($stmt);

$enquiryResult = mysqli_stmt_get_result($stmt);
$enquiry = mysqli_fetch_assoc($enquiryResult);

if (!$enquiry) {
    setFlash('error', 'Enquiry not found.');
    header("Location: index.php");
    exit;
}

/*
    Prevent duplicate conversion.
    If this enquiry was already converted, go to the existing order.
*/
if (!empty($enquiry['ConvertedOrderId'])) {
    setFlash('error', 'This enquiry has already been converted to an order.');
    header("Location: ../orders/view.php?id=" . urlencode($enquiry['ConvertedOrderId']));
    exit;
}

/*
    Find matching product.
*/
$productSql = "
SELECT
    ProductId,
    ProductName
FROM products
WHERE ProductName LIKE ?
LIMIT 1
";

$productSearch = '%' . $enquiry['ProductName'] . '%';

$productStmt = mysqli_prepare($conn, $productSql);

if (!$productStmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($productStmt, "s", $productSearch);
mysqli_stmt_execute($productStmt);

$productResult = mysqli_stmt_get_result($productStmt);
$product = mysqli_fetch_assoc($productResult);

/*
    Load cost settings.
*/
$costSql = "
SELECT
    cs.CostSettingId,
    cs.Quantity,
    cs.DirectPrice,
    cs.MarkupPercent,
    cs.TotalCost,
    pt.PaperTypeName,
    ps.PrintSideName,
    cm.ColourModeName,
    ft.FoldTypeName,
    s.SizeName
FROM costsettings cs
JOIN papertypes pt
ON cs.PaperTypeId = pt.PaperTypeId
JOIN printsides ps
ON cs.PrintSideId = ps.PrintSideId
JOIN colourmodes cm
ON cs.ColourModeId = cm.ColourModeId
LEFT JOIN foldtypes ft
ON cs.FoldTypeId = ft.FoldTypeId
JOIN sizes s
ON cs.SizeId = s.SizeId
ORDER BY cs.Quantity ASC, pt.PaperTypeName ASC
";

$costSettings = mysqli_query($conn, $costSql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Convert Enquiry to Order</h1>
            <p>Create an order from a customer quote request</p>
        </div>

        <a href="view.php?id=<?= htmlspecialchars($enquiry['EnquiryId']); ?>" class="btn btn-secondary">
            Back
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <h4>Enquiry Summary</h4>

        <table class="table table-bordered">
            <tr>
                <th width="220">Customer</th>
                <td><?= htmlspecialchars($enquiry['FullName']); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($enquiry['Email']); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($enquiry['Phone'] ?? ''); ?></td>
            </tr>

            <tr>
                <th>Product</th>
                <td><?= htmlspecialchars($enquiry['ProductName']); ?></td>
            </tr>

            <tr>
                <th>Requested Quantity</th>
                <td><?= htmlspecialchars($enquiry['Quantity']); ?></td>
            </tr>

            <tr>
                <th>Paper Type</th>
                <td><?= htmlspecialchars($enquiry['PaperType'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Print Side</th>
                <td><?= htmlspecialchars($enquiry['PrintSide'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Colour Mode</th>
                <td><?= htmlspecialchars($enquiry['ColourMode'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Fold Type</th>
                <td><?= htmlspecialchars($enquiry['FoldType'] ?: '-'); ?></td>
            </tr>

            <tr>
                <th>Artwork</th>
                <td>
                    <?php if (!empty($enquiry['ArtworkFile'])): ?>
                        <a 
                            href="<?= BASE_URL . '/' . htmlspecialchars($enquiry['ArtworkFile']); ?>" 
                            target="_blank"
                            class="btn btn-sm btn-success">
                            View Artwork
                        </a>
                    <?php else: ?>
                        <span class="text-muted">No artwork uploaded.</span>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <hr>

        <?php if (!$product): ?>
            <div class="alert alert-warning">
                No matching product was found for this enquiry. Please check the product name in Products.
            </div>
        <?php endif; ?>

        <form action="store_order.php" method="POST">

            <input 
                type="hidden" 
                name="enquiry_id" 
                value="<?= htmlspecialchars($enquiry['EnquiryId']); ?>">

            <input 
                type="hidden" 
                name="product_id" 
                value="<?= htmlspecialchars($product['ProductId'] ?? ''); ?>">

            <div class="mb-3">
                <label class="form-label">Product</label>

                <input 
                    type="text" 
                    class="form-control"
                    value="<?= htmlspecialchars($product['ProductName'] ?? $enquiry['ProductName']); ?>"
                    readonly>
            </div>

            <div class="mb-3">
                <label class="form-label">Cost Setting</label>

                <select name="cost_setting_id" class="form-control" required>
                    <option value="">Select Cost Setting</option>

                    <?php while ($cost = mysqli_fetch_assoc($costSettings)): ?>

                        <?php
                            $label =
                                $cost['PaperTypeName'] . ' | ' .
                                $cost['PrintSideName'] . ' | ' .
                                $cost['ColourModeName'] . ' | ' .
                                ($cost['FoldTypeName'] ?: 'No Fold') . ' | ' .
                                $cost['SizeName'] . ' | Qty: ' .
                                $cost['Quantity'] . ' | Total: $' .
                                number_format((float)$cost['TotalCost'], 2);

                            $selected = '';

                            if ((int)$cost['Quantity'] === (int)$enquiry['Quantity']) {
                                $selected = 'selected';
                            }
                        ?>

                        <option 
                            value="<?= htmlspecialchars($cost['CostSettingId']); ?>"
                            <?= $selected; ?>>
                            <?= htmlspecialchars($label); ?>
                        </option>

                    <?php endwhile; ?>
                </select>

                <small class="text-muted">
                    Select the price/cost setting that matches the customer request.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount Amount</label>

                <input 
                    type="number" 
                    step="0.01" 
                    name="discount_amount" 
                    class="form-control"
                    value="0.00"
                    required>

                <small class="text-muted">
                    Leave as 0.00 if no discount is applied.
                </small>
            </div>

            <button 
                type="submit" 
                class="btn btn-success"
                <?= !$product ? 'disabled' : ''; ?>>
                Create Order
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>