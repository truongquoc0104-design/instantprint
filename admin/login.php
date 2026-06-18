<?php

require_once '../includes/config.php';
require_once '../includes/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (
    isset($_SESSION['admin_id']) &&
    !empty($_SESSION['admin_id'])
) {
    header("Location: dashboard.php");
    exit;
}

?>

<!DOCTYPE html>
<html>
<head>
    <title>Admin Login</title>

    <link rel="stylesheet"
          href="<?= BASE_URL; ?>/assets/css/admin.css?v=24">
</head>

<body>

<div class="login-container">

    <h2>InstantPrint Admin</h2>

    <?php showFlash(); ?>

    <form action="login_process.php" method="POST">

        <input
            type="email"
            name="email"
            placeholder="Email"
            required>

        <input
            type="password"
            name="password"
            placeholder="Password"
            required>

        <button type="submit">
            Login
        </button>

    </form>

</div>

</body>
</html>