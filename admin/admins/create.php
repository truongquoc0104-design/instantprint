<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

/*
    Only Super Admin can create admin accounts.
*/
if (
    !isset($_SESSION['admin_role']) ||
    $_SESSION['admin_role'] !== 'super_admin'
) {
    setFlash('error', 'You do not have permission to create admin users.');
    header("Location: ../dashboard.php");
    exit;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Add Admin</h1>
            <p>Create a new admin account</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <form action="store.php" method="POST">

            <div class="mb-3">
                <label class="form-label">Full Name</label>

                <input 
                    type="text" 
                    name="full_name" 
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>

                <input 
                    type="email" 
                    name="email" 
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Role</label>

                <select 
                    name="role" 
                    class="form-control"
                    required>

                    <option value="admin">
                        Admin
                    </option>

                    <option value="super_admin">
                        Super Admin
                    </option>

                </select>

                <small class="text-muted">
                    Super Admin can manage admin users. Admin can access the backend but cannot manage admin accounts.
                </small>
            </div>

            <div class="mb-3">
                <label class="form-label">Password</label>

                <input 
                    type="password" 
                    name="password" 
                    class="form-control"
                    required>
            </div>

            <div class="mb-3">
                <label class="form-label">Confirm Password</label>

                <input 
                    type="password" 
                    name="confirm_password" 
                    class="form-control"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">
                Save Admin
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>