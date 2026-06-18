<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$sql = "
SELECT
    SpecialId,
    Title,
    Description,
    DiscountType,
    DiscountValue,
    FreeItem,
    MinOrderAmount,
    StartDate,
    EndDate,
    IsActive
FROM specials
ORDER BY CreatedAt DESC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Special Offers</h1>
            <p>Manage discounts and promotions</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            Add Special
        </a>
    </div>
<?php showFlash(); ?>
    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>Value</th>
                    <th>Free Item</th>
                    <th>Min Order</th>
                    <th>Date Range</th>
                    <th>Status</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['Title']); ?></td>

                            <td><?= htmlspecialchars($row['DiscountType']); ?></td>

                            <td>
                                <?php if ($row['DiscountType'] === 'percentage'): ?>
                                    <?= number_format($row['DiscountValue'], 2); ?>%
                                <?php elseif ($row['DiscountType'] === 'fixed'): ?>
                                    $<?= number_format($row['DiscountValue'], 2); ?>
                                <?php else: ?>
                                    N/A
                                <?php endif; ?>
                            </td>

                            <td><?= htmlspecialchars($row['FreeItem'] ?? 'N/A'); ?></td>

                            <td>$<?= number_format($row['MinOrderAmount'], 2); ?></td>

                            <td>
                                <?= htmlspecialchars($row['StartDate']); ?>
                                -
                                <?= htmlspecialchars($row['EndDate']); ?>
                            </td>

                            <td>
                                <?php if ($row['IsActive'] == 1): ?>
                                    <span class="badge bg-success">Active</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">Inactive</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a href="edit.php?id=<?= $row['SpecialId']; ?>" class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a href="delete.php?id=<?= $row['SpecialId']; ?>"
                                   class="btn btn-sm btn-danger"
                                      onclick="return confirm('Are you sure you want to delete this special offer? This action cannot be undone.');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            No special offers found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>