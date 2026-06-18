<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$query = "
SELECT 
    CatId,
    CategoryName,
    Description,
    CreatedAt
FROM categories
ORDER BY CreatedAt DESC
";

$result = mysqli_query($conn, $query);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Categories</h1>
            <p>Manage product categories</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            Add Category
        </a>
    </div>
    <?php showFlash(); ?>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Category Name</th>
                    <th>Description</th>
                    <th>Created At</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['CategoryName']); ?></td>

                            <td><?= htmlspecialchars($row['Description'] ?? ''); ?></td>

                            <td><?= htmlspecialchars($row['CreatedAt']); ?></td>

                            <td>
                                <a 
                                    href="edit.php?id=<?= $row['CatId']; ?>" 
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <a 
                                    href="delete.php?id=<?= $row['CatId']; ?>" 
                                    class="btn btn-sm btn-danger"
                                   onclick="return confirm('Are you sure you want to delete this category? This action cannot be undone.');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="4" class="text-center">
                            No categories found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>