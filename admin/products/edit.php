<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$productId = $_GET['id'];

$productSql = "
SELECT *
FROM products
WHERE ProductId = ?
";

$stmt = mysqli_prepare($conn, $productSql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $productId
);

mysqli_stmt_execute($stmt);

$productResult = mysqli_stmt_get_result($stmt);

$product = mysqli_fetch_assoc($productResult);

if (!$product) {
    die("Product not found.");
}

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
            <h1>Edit Product</h1>
            <p>Update made-to-order product information</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <form action="update.php" method="POST">

            <input 
                type="hidden" 
                name="product_id" 
                value="<?= htmlspecialchars($product['ProductId']); ?>">

            <div class="mb-3">
                <label class="form-label">Product Name</label>

                <input 
                    type="text" 
                    name="product_name" 
                    class="form-control"
                    value="<?= htmlspecialchars($product['ProductName']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Category</label>

                <select 
                    name="cat_id" 
                    class="form-control"
                    required>

                    <?php while ($category = mysqli_fetch_assoc($categories)): ?>
                        <option 
                            value="<?= htmlspecialchars($category['CatId']); ?>"
                            <?= $category['CatId'] === $product['CatId'] ? 'selected' : ''; ?>>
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
                    rows="4"><?= htmlspecialchars($product['Description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Product
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>