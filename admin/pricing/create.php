<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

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
            <h1>Add Pricing</h1>
            <p>Create a new pricing rule</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card">

        <form action="store.php" method="POST">

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Paper Type</label>
                    <select name="paper_type_id" class="form-control" required>
                        <option value="">Select Paper Type</option>

                        <?php while ($row = mysqli_fetch_assoc($paperTypes)): ?>
                            <option value="<?= $row['PaperTypeId']; ?>">
                                <?= htmlspecialchars($row['PaperTypeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Print Side</label>
                    <select name="print_side_id" class="form-control" required>
                        <option value="">Select Print Side</option>

                        <?php while ($row = mysqli_fetch_assoc($printSides)): ?>
                            <option value="<?= $row['PrintSideId']; ?>">
                                <?= htmlspecialchars($row['PrintSideName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Colour Mode</label>
                    <select name="colour_mode_id" class="form-control" required>
                        <option value="">Select Colour Mode</option>

                        <?php while ($row = mysqli_fetch_assoc($colourModes)): ?>
                            <option value="<?= $row['ColourModeId']; ?>">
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
                            <option value="<?= $row['FoldTypeId']; ?>">
                                <?= htmlspecialchars($row['FoldTypeName']); ?>
                            </option>
                        <?php endwhile; ?>
                    </select>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">Size</label>
                    <select name="size_id" class="form-control" required>
                        <option value="">Select Size</option>

                        <?php while ($row = mysqli_fetch_assoc($sizes)): ?>
                            <option value="<?= $row['SizeId']; ?>">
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
                        min="1"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Direct Price</label>
                    <input
                        type="number"
                        step="0.01"
                        name="direct_price"
                        class="form-control"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Markup Percent</label>
                    <input
                        type="number"
                        step="0.01"
                        name="markup_percent"
                        class="form-control"
                        value="120"
                        required>
                </div>

                <div class="col-md-4 mb-3">
                    <label class="form-label">Total Cost</label>
                    <input
                        type="number"
                        step="0.01"
                        name="total_cost"
                        class="form-control"
                        required>
                </div>

            </div>

            <button type="submit" class="btn btn-primary">
                Save Pricing
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>