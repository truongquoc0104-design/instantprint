<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$specialId = $_GET['id'];

$sql = "
SELECT *
FROM specials
WHERE SpecialId = ?
";

$stmt = mysqli_prepare($conn, $sql);
mysqli_stmt_bind_param($stmt, "s", $specialId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$special = mysqli_fetch_assoc($result);

if (!$special) {
    die("Special offer not found.");
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Edit Special Offer</h1>
            <p>Update promotion details</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card">

        <form action="update.php" method="POST">

            <input 
                type="hidden" 
                name="special_id" 
                value="<?= htmlspecialchars($special['SpecialId']); ?>">

            <div class="mb-3">
                <label class="form-label">Title</label>

                <input 
                    type="text" 
                    name="title" 
                    class="form-control"
                    value="<?= htmlspecialchars($special['Title']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea 
                    name="description" 
                    class="form-control"
                    rows="4"><?= htmlspecialchars($special['Description'] ?? ''); ?></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount Type</label>

                <select name="discount_type" class="form-control" required>
                    <option value="">Select Type</option>

                    <option 
                        value="percentage"
                        <?= $special['DiscountType'] === 'percentage' ? 'selected' : ''; ?>>
                        Percentage Off
                    </option>

                    <option 
                        value="fixed"
                        <?= $special['DiscountType'] === 'fixed' ? 'selected' : ''; ?>>
                        Fixed Amount Off
                    </option>

                    <option 
                        value="free_item"
                        <?= $special['DiscountType'] === 'free_item' ? 'selected' : ''; ?>>
                        Free Item
                    </option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount Value</label>

                <input 
                    type="number" 
                    step="0.01" 
                    name="discount_value" 
                    class="form-control"
                    value="<?= htmlspecialchars($special['DiscountValue'] ?? 0); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Free Item</label>

                <input 
                    type="text" 
                    name="free_item" 
                    class="form-control"
                    placeholder="Example: 15 free cards"
                    value="<?= htmlspecialchars($special['FreeItem'] ?? ''); ?>">
            </div>

            <div class="mb-3">
                <label class="form-label">Minimum Order Amount</label>

                <input 
                    type="number" 
                    step="0.01" 
                    name="min_order_amount" 
                    class="form-control"
                    value="<?= htmlspecialchars($special['MinOrderAmount'] ?? 0); ?>">
            </div>

            <div class="row">

                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date</label>

                    <input 
                        type="date" 
                        name="start_date" 
                        class="form-control"
                        value="<?= htmlspecialchars($special['StartDate']); ?>"
                        required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date</label>

                    <input 
                        type="date" 
                        name="end_date" 
                        class="form-control"
                        value="<?= htmlspecialchars($special['EndDate']); ?>"
                        required>
                </div>

            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>

                <select name="is_active" class="form-control" required>
                    <option 
                        value="1"
                        <?= $special['IsActive'] == 1 ? 'selected' : ''; ?>>
                        Active
                    </option>

                    <option 
                        value="0"
                        <?= $special['IsActive'] == 0 ? 'selected' : ''; ?>>
                        Inactive
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Special
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>