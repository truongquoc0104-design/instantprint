<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$sql = "
SELECT
    p.ProductId,
    p.ProductName,
    p.Description,
    p.CreatedAt,
    c.CategoryName
FROM products p
JOIN categories c
ON p.CatId = c.CatId
ORDER BY p.CreatedAt DESC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Products</h1>
            <p>Manage made-to-order print products</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            Add Product
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Product Name</th>
                    <th>Category</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($row['ProductName']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['CategoryName']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Description'] ?? ''); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['CreatedAt']); ?>
                            </td>

                            <td>
                                <a 
                                    href="edit.php?id=<?= htmlspecialchars($row['ProductId']); ?>" 
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a 
                                    href="delete.php?id=<?= htmlspecialchars($row['ProductId']); ?>" 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this product?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No products found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>