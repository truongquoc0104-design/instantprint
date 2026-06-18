<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    header("Location: index.php");
    exit;
}

$catId = $_GET['id'];

$sql = "
SELECT *
FROM categories
WHERE CatId = ?
";

$stmt = mysqli_prepare($conn, $sql);

mysqli_stmt_bind_param(
    $stmt,
    "s",
    $catId
);

mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);

$category = mysqli_fetch_assoc($result);

if (!$category) {
    die("Category not found.");
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Edit Category</h1>
            <p>Update category information</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <div class="content-card">

        <form action="update.php" method="POST">

            <input 
                type="hidden" 
                name="cat_id" 
                value="<?= htmlspecialchars($category['CatId']); ?>">

            <div class="mb-3">
                <label class="form-label">Category Name</label>

                <input 
                    type="text" 
                    name="category_name" 
                    class="form-control"
                    value="<?= htmlspecialchars($category['CategoryName']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Description</label>

                <textarea 
                    name="description" 
                    class="form-control"
                    rows="4"><?= htmlspecialchars($category['Description'] ?? ''); ?></textarea>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Category
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>