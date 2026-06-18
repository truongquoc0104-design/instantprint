<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$sql = "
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
ORDER BY
    pt.PaperTypeName ASC,
    cs.Quantity ASC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Pricing</h1>
            <p>Manage printing cost settings</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            Add Pricing
        </a>
    </div>
<?php showFlash(); ?>
    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Paper Type</th>
                    <th>Print Side</th>
                    <th>Colour</th>
                    <th>Fold</th>
                    <th>Size</th>
                    <th>Qty</th>
                    <th>Direct Price</th>
                    <th>Markup %</th>
                    <th>Total Cost</th>
                    <th width="170">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['PaperTypeName']); ?></td>
                            <td><?= htmlspecialchars($row['PrintSideName']); ?></td>
                            <td><?= htmlspecialchars($row['ColourModeName']); ?></td>
                            <td><?= htmlspecialchars($row['FoldTypeName'] ?? 'N/A'); ?></td>
                            <td><?= htmlspecialchars($row['SizeName']); ?></td>

                            <td><?= htmlspecialchars($row['Quantity']); ?></td>

                            <td>
                                $<?= number_format($row['DirectPrice'], 2); ?>
                            </td>

                            <td>
                                <?= number_format($row['MarkupPercent'], 2); ?>%
                            </td>

                            <td>
                                <strong>
                                    $<?= number_format($row['TotalCost'], 2); ?>
                                </strong>
                            </td>

                            <td>
                                <a 
                                    href="edit.php?id=<?= $row['CostSettingId']; ?>" 
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a 
                                    href="delete.php?id=<?= $row['CostSettingId']; ?>" 
                                    class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this pricing record? This action cannot be undone.');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="10" class="text-center">
                            No pricing records found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>