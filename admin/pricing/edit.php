<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$costSettingId = $_GET['id'];

$sql = "
SELECT *
FROM costsettings
WHERE CostSettingId = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param($stmt, "s", $costSettingId);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$pricing = mysqli_fetch_assoc($result);

if (!$pricing) {
    die("Pricing record not found.");
}

$paperTypes = mysqli_query($conn, "
    SELECT PaperTypeId, PaperTypeName
    FROM papertypes
    ORDER BY PaperTypeName ASC
");

$printSides = mysqli_query($conn, "
    SELECT PrintSideId, PrintSideName
    FROM printsides
    ORDER BY PrintSideName ASC
");

$colourModes = mysqli_query($conn, "
    SELECT ColourModeId, ColourModeName
    FROM colourmodes
    ORDER BY ColourModeName ASC
");

$foldTypes = mysqli_query($conn, "
    SELECT FoldTypeId, FoldTypeName
    FROM foldtypes
    ORDER BY FoldTypeName ASC
");

$sizes = mysqli_query($conn, "
    SELECT SizeId, SizeName
    FROM sizes
    ORDER BY SizeName ASC
");

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Edit Pricing</h1>
            <p>Update pricing rule</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card">

        <form action="update.php" method="POST">

            <input type="hidden" name="cost_setting_id" value="<?= htmlspecialchars($pricing['CostSettingId']); ?>">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Paper Type</label>

                    <select name="paper_type_id" class="form-control" required>
                        <?php while ($row = mysqli_fetch_assoc($paperTypes)): ?>
                            <option 
                                value="<?= $row['PaperTypeId']; ?>"
                                <?= $row['PaperTypeId'] === $pricing['PaperTypeId'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['PaperTypeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Print Side</label>

                    <select name="print_side_id" class="form-control" required>
                        <?php while ($row = mysqli_fetch_assoc($printSides)): ?>
                            <option 
                                value="<?= $row['PrintSideId']; ?>"
                                <?= $row['PrintSideId'] === $pricing['PrintSideId'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['PrintSideName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Colour Mode</label>

                    <select name="colour_mode_id" class="form-control" required>
                        <?php while ($row = mysqli_fetch_assoc($colourModes)): ?>
                            <option 
                                value="<?= $row['ColourModeId']; ?>"
                                <?= $row['ColourModeId'] === $pricing['ColourModeId'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['ColourModeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Fold Type</label>

                    <select name="fold_type_id" class="form-control">
                        <option value="">No Fold</option>

                        <?php while ($row = mysqli_fetch_assoc($foldTypes)): ?>
                            <option 
                                value="<?= $row['FoldTypeId']; ?>"
                                <?= $row['FoldTypeId'] === $pricing['FoldTypeId'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['FoldTypeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Size</label>

                    <select name="size_id" class="form-control" required>
                        <?php while ($row = mysqli_fetch_assoc($sizes)): ?>
                            <option 
                                value="<?= $row['SizeId']; ?>"
                                <?= $row['SizeId'] === $pricing['SizeId'] ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($row['SizeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Quantity</label>

                    <input 
                        type="number"
                        name="quantity"
                        class="form-control"
                        value="<?= htmlspecialchars($pricing['Quantity']); ?>"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Direct Price</label>

                    <input 
                        type="number"
                        step="0.01"
                        name="direct_price"
                        class="form-control"
                        value="<?= htmlspecialchars($pricing['DirectPrice']); ?>"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Markup Percent</label>

                    <input 
                        type="number"
                        step="0.01"
                        name="markup_percent"
                        class="form-control"
                        value="<?= htmlspecialchars($pricing['MarkupPercent']); ?>"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total Cost</label>

                    <input 
                        type="number"
                        step="0.01"
                        name="total_cost"
                        class="form-control"
                        value="<?= htmlspecialchars($pricing['TotalCost']); ?>"
                        required>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Update Pricing
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>