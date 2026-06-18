<?php

$currentPath = $_SERVER['REQUEST_URI'];

function isActive($path)
{
    global $currentPath;

    return strpos($currentPath, $path) !== false ? 'active' : '';
}

$isSuperAdmin = isset($_SESSION['admin_role']) 
    && $_SESSION['admin_role'] === 'super_admin';

?>

<aside class="admin-sidebar">

    <div class="sidebar-brand">
    <a href="<?= BASE_URL; ?>/admin/dashboard.php">
        <img 
            src="<?= BASE_URL; ?>/assets/images/instantprint-logo.png" 
            alt="InstantPrint Logo"
            class="admin-sidebar-logo">
    </a>
</div>

    <nav class="sidebar-nav">

        <a 
            href="<?= BASE_URL; ?>/admin/dashboard.php"
            class="<?= isActive('/admin/dashboard.php'); ?>">
            Dashboard
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/products/index.php"
            class="<?= isActive('/admin/products'); ?>">
            Products
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/categories/index.php"
            class="<?= isActive('/admin/categories'); ?>">
            Categories
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/pricing/index.php"
            class="<?= isActive('/admin/pricing'); ?>">
            Pricing
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/orders/index.php"
            class="<?= isActive('/admin/orders'); ?>">
            Orders
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/customers/index.php"
            class="<?= isActive('/admin/customers'); ?>">
            Customers
        </a>
        <a 
            href="<?= BASE_URL; ?>/admin/enquiries/index.php"
            class="<?= isActive('/admin/enquiries'); ?>">
             Enquiries
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/specials/index.php"
            class="<?= isActive('/admin/specials'); ?>">
            Specials
        </a>

        <a 
            href="<?= BASE_URL; ?>/admin/artworks/index.php"
            class="<?= isActive('/admin/artworks'); ?>">
            Artwork Files
        </a>

        <?php if ($isSuperAdmin): ?>
            <a 
                href="<?= BASE_URL; ?>/admin/admins/index.php"
                class="<?= isActive('/admin/admins'); ?>">
                Admin Users
            </a>
        <?php endif; ?>

        <a 
            href="<?= BASE_URL; ?>/admin/logout.php"
            class="logout-link">
            Logout
        </a>

    </nav>

</aside>