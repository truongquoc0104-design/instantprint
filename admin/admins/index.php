<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can access Admin Users management.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'You do not have permission to access Admin Users.');
    header("Location: ../dashboard.php");
    exit;
}

$sql = "
SELECT
    AdminId,
    FullName,
    Email,
    Role,
    CreatedAt
FROM admin
ORDER BY CreatedAt DESC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Admin Users</h1>
            <p>Manage system administrators</p>
        </div>

        <a href="create.php" class="btn btn-primary">
            Add Admin
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Full Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th>Created At</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($row['FullName']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Email']); ?>
                            </td>

                            <td>
                                <?php if ($row['Role'] === 'super_admin'): ?>
                                    <span class="badge bg-primary">
                                        Super Admin
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        Admin
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['CreatedAt']); ?>
                            </td>

                            <td>
                                <a 
                                    href="edit.php?id=<?= htmlspecialchars($row['AdminId']); ?>" 
                                    class="btn btn-sm btn-warning">
                                    Edit
                                </a>

                                <?php if ($row['AdminId'] !== $_SESSION['admin_id']): ?>
                                    <a 
                                        href="delete.php?id=<?= htmlspecialchars($row['AdminId']); ?>" 
                                        class="btn btn-sm btn-danger"
                                        onclick="return confirm('Are you sure you want to delete this admin user? This action cannot be undone.');">
                                        Delete
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="5" class="text-center">
                            No admin users found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>