<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Add Special Offer</h1>
            <p>Create a new promotion</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card">

        <form action="store.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Title</label>
                <input type="text" name="title" class="form-control" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>
                <textarea name="description" class="form-control" rows="4"></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount Type</label>
                <select name="discount_type" class="form-control" required>
                    <option value="">Select Type</option>
                    <option value="percentage">Percentage Off</option>
                    <option value="fixed">Fixed Amount Off</option>
                    <option value="free_item">Free Item</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Discount Value</label>
                <input type="number" step="0.01" name="discount_value" class="form-control" value="0">
                <small class="text-muted">
                    Example: 20 for 20% off. Use 0 for free item promotions.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Free Item</label>
                <input type="text" name="free_item" class="form-control" placeholder="Example: 15 free cards">
            </div>

            <div class="mb-3">
                <label class="form-label">Minimum Order Amount</label>
                <input type="number" step="0.01" name="min_order_amount" class="form-control" value="0">
            </div>

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="form-label">Start Date</label>
                    <input type="date" name="start_date" class="form-control" required>
                </div>

                <div class="col-md-6 mb-3">
                    <label class="form-label">End Date</label>
                    <input type="date" name="end_date" class="form-control" required>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Status</label>
                <select name="is_active" class="form-control" required>
                    <option value="1">Active</option>
                    <option value="0">Inactive</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Special
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>