<?php

require_once __DIR__ . '/../../includes/config.php';

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$cartCount = 0;

if (isset($_SESSION['cart']) && is_array($_SESSION['cart'])) {
    $cartCount = count($_SESSION['cart']);
}

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">

    <meta 
        name="viewport" 
        content="width=device-width, initial-scale=1.0">

    <title>InstantPrint | Professional Printing Services</title>

    <link 
        rel="stylesheet" 
        href="<?= BASE_URL; ?>/assets/css/customer.css?v=141">
</head>

<body>

<header class="site-header">
    <div class="container header-container">

        <a href="<?= BASE_URL; ?>/customer/index.php" class="brand">
            <img 
                src="<?= BASE_URL; ?>/assets/images/instantprint-logo.png" 
                alt="InstantPrint Logo"
                class="brand-logo">
        </a>

        <nav class="main-nav">

            <a href="<?= BASE_URL; ?>/customer/index.php">
                Home
            </a>

            <details class="nav-dropdown">
                <summary>
                    Products
                    <span>▾</span>
                </summary>

                <div class="dropdown-menu">
                    <details class="sub-dropdown">
                        <summary>
                            Marketing Materials
                            <span>›</span>
                        </summary>

                        <div class="sub-dropdown-menu">
                            <a href="<?= BASE_URL; ?>/customer/flyers.php">
                                Flyers
                            </a>

                            <a href="<?= BASE_URL; ?>/customer/trifolds.php">
                                Trifolds
                            </a>
                        </div>
                    </details>
                </div>
            </details>

            <a href="<?= BASE_URL; ?>/customer/about.php">
                About Us
            </a>

            <a href="<?= BASE_URL; ?>/customer/contact.php">
                Contact Us
            </a>

            <a href="<?= BASE_URL; ?>/customer/cart.php" class="cart-nav-link">
                Cart
                <span class="cart-count">
                    <?= $cartCount; ?>
                </span>
            </a>

        </nav>

        <form 
            action="<?= BASE_URL; ?>/customer/search.php" 
            method="GET" 
            class="header-search">

            <input 
                type="text" 
                name="search" 
                placeholder="Search products...">

            <button type="submit">
                Search
            </button>

        </form>

    </div>
</header>