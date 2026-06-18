<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can edit admin accounts.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'You do not have permission to edit admin users.');
    header("Location: ../dashboard.php");
    exit;
}

if (!isset($_GET['id'])) {
    setFlash('error', 'Admin ID is missing.');
    header("Location: index.php");
    exit;
}

$adminId = $_GET['id'];

$sql = "
SELECT
    AdminId,
    FullName,
    Email,
    Role
FROM admin
WHERE AdminId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $adminId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$admin = mysqli_fetch_assoc($result);

if (!$admin) {
    setFlash('error', 'Admin user not found.');
    header("Location: index.php");
    exit;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Edit Admin</h1>
            <p>Update admin account information</p>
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
                name="admin_id" 
                value="<?= htmlspecialchars($admin['AdminId']); ?>">

            <div class="mb-3">
                <label class="form-label">Full Name</label>

                <input 
                    type="text" 
                    name="full_name" 
                    class="form-control"
                    value="<?= htmlspecialchars($admin['FullName']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input 
                    type="email" 
                    name="email" 
                    class="form-control"
                    value="<?= htmlspecialchars($admin['Email']); ?>"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>

                <select 
                    name="role" 
                    class="form-control"
                    required>

                    <option 
                        value="admin"
                        <?= $admin['Role'] === 'admin' ? 'selected' : ''; ?>>
                        Admin
                    </option>

                    <option 
                        value="super_admin"
                        <?= $admin['Role'] === 'super_admin' ? 'selected' : ''; ?>>
                        Super Admin
                    </option>

                </select>

                <small class="text-muted">
                    Super Admin can manage admin users. Admin can access the backend but cannot manage admin accounts.
                </small>
            </div>

            <hr>

            <p class="text-muted">
                Leave password fields empty if you do not want to change the password.
            </p>

            <div class="mb-3">
                <label class="form-label">New Password</label>

                <input 
                    type="password" 
                    name="password" 
                    class="form-control">
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm New Password</label>

                <input 
                    type="password" 
                    name="confirm_password" 
                    class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">
                Update Admin
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>