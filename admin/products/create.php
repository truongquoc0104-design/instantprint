<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$categorySql = "
SELECT CatId, CategoryName
FROM categories
ORDER BY CategoryName ASC
";

$categories = mysqli_query($conn, $categorySql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Add Product</h1>
            <p>Create a new made-to-order print product</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <form action="store.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Product Name</label>

                <input 
                    type="text" 
                    name="product_name" 
                    class="form-control"
                    placeholder="Example: Trifold, Flyer"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>

                <select 
                    name="cat_id" 
                    class="form-control"
                    required>

                    <option value="">Select Category</option>

                    <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                        <option value="<?= htmlspecialchars($category['CatId']); ?>">
                            <?= htmlspecialchars($category['CategoryName']); ?>
                        </option>
                    <?php endwhile; ?>

                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea 
                    name="description" 
                    class="form-control"
                    rows="4"
                    placeholder="Describe what this product is used for"></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Product
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>