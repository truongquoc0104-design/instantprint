<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$sql = "
SELECT
    CustomerId,
    FullName,
    Email,
    Phone,
    Address,
    CreatedAt
FROM customers
ORDER BY CreatedAt DESC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Customers</h1>
            <p>View and manage customer information</p>
        </div>
    </div>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Customer Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Address</th>
                    <th>Created At</th>
                    <th width="120">Action</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td><?= htmlspecialchars($row['FullName']); ?></td>

                            <td><?= htmlspecialchars($row['Email'] ?? 'N/A'); ?></td>

                            <td><?= htmlspecialchars($row['Phone'] ?? 'N/A'); ?></td>

                            <td><?= htmlspecialchars($row['Address'] ?? 'N/A'); ?></td>

                            <td><?= htmlspecialchars($row['CreatedAt']); ?></td>

                           <td>
    <div class="customer-action-buttons">

        <a 
            href="view.php?id=<?= htmlspecialchars($row['CustomerId']); ?>" 
            class="admin-action-btn view-btn">
            View
        </a>

        <?php if (
            isset($_SESSION['admin_role']) &&
            $_SESSION['admin_role'] === 'super_admin'
        ): ?>

            <form 
                action="delete.php" 
                method="POST"
                onsubmit="return confirm('Are you sure you want to delete this customer? Customers with existing orders cannot be deleted.');">

                <input 
                    type="hidden" 
                    name="customer_id" 
                    value="<?= htmlspecialchars($row['CustomerId']); ?>">

                <button type="submit" class="admin-action-btn delete-btn">
                    Delete
                </button>

            </form>

        <?php endif; ?>

    </div>
</td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center">
                            No customers found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>