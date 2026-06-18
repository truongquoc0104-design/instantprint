<?php

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once 'includes/header.php';

$cart = $_SESSION['cart'] ?? [];
$total = 0;

foreach ($cart as $item) {
    $total += (float)$item['subtotal'];
}

/*
    Get active free item special promotion.
*/
$availableSpecial = null;
$nextSpecial = null;

if (!empty($cart)) {

    $specialSql = "
    SELECT
        SpecialId,
        Title,
        Description,
        DiscountType,
        DiscountValue,
        FreeItem,
        MinOrderAmount
    FROM specials
    WHERE IsActive = 1
    AND DiscountType = 'free_item'
    AND StartDate <= CURDATE()
    AND EndDate >= CURDATE()
    AND MinOrderAmount <= ?
    ORDER BY MinOrderAmount DESC
    LIMIT 1
    ";

    $specialStmt = mysqli_prepare($conn, $specialSql);

    if ($specialStmt) {
        mysqli_stmt_bind_param($specialStmt, "d", $total);
        mysqli_stmt_execute($specialStmt);

        $specialResult = mysqli_stmt_get_result($specialStmt);
        $availableSpecial = mysqli_fetch_assoc($specialResult);
    }

    /*
        If customer is not eligible yet, show what they can unlock.
    */
    if (!$availableSpecial) {
        $nextSpecialSql = "
        SELECT
            SpecialId,
            Title,
            Description,
            DiscountType,
            DiscountValue,
            FreeItem,
            MinOrderAmount
        FROM specials
        WHERE IsActive = 1
        AND DiscountType = 'free_item'
        AND StartDate <= CURDATE()
        AND EndDate >= CURDATE()
        ORDER BY MinOrderAmount ASC
        LIMIT 1
        ";

        $nextSpecialResult = mysqli_query($conn, $nextSpecialSql);

        if ($nextSpecialResult) {
            $nextSpecial = mysqli_fetch_assoc($nextSpecialResult);
        }
    }
}

$errorMessages = [
    'empty_cart' => 'Your cart is empty. Please add at least one product before submitting.',
    'missing_customer_details' => 'Please enter your full name and email.',
    'invalid_email' => 'Please enter a valid email address.',
    'submit_failed' => 'Something went wrong while submitting your order request. Please try again.'
];

$errorKey = $_GET['error'] ?? '';
$errorMessage = $errorMessages[$errorKey] ?? '';

?>

<main>

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">
                Print Cart
            </span>

            <h1>
                Your Cart
            </h1>

            <p>
                Review your selected print products, artwork files and estimated total before submitting your order request.
            </p>
        </div>
    </section>

    <section class="cart-section">
        <div class="container">

            <?php if (isset($_GET['added'])): ?>
                <div class="cart-alert success">
                    Item added to cart successfully.
                </div>
            <?php endif; ?>

            <?php if (isset($_GET['removed'])): ?>
                <div class="cart-alert success">
                    Item removed from cart successfully.
                </div>
            <?php endif; ?>

            <?php if ($errorMessage !== ''): ?>
                <div class="cart-alert error">
                    <?= htmlspecialchars($errorMessage); ?>
                </div>
            <?php endif; ?>

            <?php if (empty($cart)): ?>

                <div class="empty-cart-box">
                    <h2>Your cart is empty</h2>

                    <p>
                        Add flyers or trifolds to your cart to view your estimated total.
                    </p>

                    <a href="index.php#marketing-products" class="btn-primary">
                        View Products
                    </a>
                </div>

            <?php else: ?>

                <div class="cart-layout">

                    <div class="cart-items-card">

                        <h2>Selected Print Items</h2>

                        <table class="cart-table">
                            <thead>
                                <tr>
                                    <th>Product</th>
                                    <th>Options</th>
                                    <th>Artwork</th>
                                    <th>Qty</th>
                                    <th>Subtotal</th>
                                    <th></th>
                                </tr>
                            </thead>

                            <tbody>
                                <?php foreach ($cart as $cartKey => $item): ?>

                                    <?php
                                        $artworkFile = $item['artwork_file'] ?? '';
                                        $artworkOriginalName = $item['artwork_original_name'] ?? '';
                                        $artworkFileType = $item['artwork_file_type'] ?? '';
                                    ?>

                                    <tr>
                                        <td>
                                            <strong>
                                                <?= htmlspecialchars($item['product_name']); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <small>
                                                Paper: <?= htmlspecialchars($item['paper_type']); ?><br>
                                                Side: <?= htmlspecialchars($item['print_side']); ?><br>
                                                Colour: <?= htmlspecialchars($item['colour_mode']); ?><br>
                                                Fold: <?= htmlspecialchars($item['fold_type']); ?><br>
                                                Size: <?= htmlspecialchars($item['size']); ?>
                                            </small>
                                        </td>

                                        <td>
                                            <?php if (!empty($artworkFile)): ?>
                                                <a 
                                                    href="<?= BASE_URL . '/' . htmlspecialchars($artworkFile); ?>" 
                                                    target="_blank"
                                                    class="cart-artwork-link">
                                                    View Artwork
                                                </a>

                                                <br>

                                                <small class="cart-artwork-name">
                                                    <?= htmlspecialchars($artworkOriginalName ?: basename($artworkFile)); ?>
                                                    <?php if (!empty($artworkFileType)): ?>
                                                        (<?= htmlspecialchars($artworkFileType); ?>)
                                                    <?php endif; ?>
                                                </small>
                                            <?php else: ?>
                                                <small class="text-muted">
                                                    No artwork uploaded
                                                </small>
                                            <?php endif; ?>
                                        </td>

                                        <td>
                                            <?= htmlspecialchars($item['quantity']); ?>
                                        </td>

                                        <td>
                                            <strong>
                                                $<?= number_format((float)$item['subtotal'], 2); ?>
                                            </strong>
                                        </td>

                                        <td>
                                            <form action="remove_cart_item.php" method="POST">
                                                <input 
                                                    type="hidden" 
                                                    name="cart_key" 
                                                    value="<?= htmlspecialchars($cartKey); ?>">

                                                <button type="submit" class="cart-remove-btn">
                                                    Remove
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>

                    </div>

                    <div class="cart-summary-card">

                        <h2>Order Summary</h2>

                        <div class="summary-row">
                            <span>Items</span>
                            <strong><?= count($cart); ?></strong>
                        </div>

                        <div class="summary-row total-row">
                            <span>Estimated Total</span>
                            <strong>$<?= number_format($total, 2); ?></strong>
                        </div>

                        <?php if ($availableSpecial): ?>
                            <div class="cart-special-box available">
                                <span class="special-label">
                                    Special Promotion Available
                                </span>

                                <h3>
                                    🎁 <?= htmlspecialchars($availableSpecial['Title']); ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($availableSpecial['Description']); ?>
                                </p>

                                <small>
                                    Eligible because your order total is over 
                                    $<?= number_format((float)$availableSpecial['MinOrderAmount'], 2); ?>.
                                </small>
                            </div>
                        <?php elseif ($nextSpecial): ?>
                            <div class="cart-special-box locked">
                                <span class="special-label">
                                    Promotion Locked
                                </span>

                                <h3>
                                    🎁 <?= htmlspecialchars($nextSpecial['Title']); ?>
                                </h3>

                                <p>
                                    Spend 
                                    $<?= number_format((float)$nextSpecial['MinOrderAmount'], 2); ?> 
                                    or more to unlock this special promotion.
                                </p>
                            </div>
                        <?php endif; ?>

                        <p class="summary-note">
                            This is an estimated total based on the selected print options. 
                            After submitting, the order request will be sent to the InstantPrint admin team for review.
                        </p>

                        <hr>

                        <h3>Customer Details</h3>

                        <form action="submit_cart_order.php" method="POST">

                            <?php if ($availableSpecial): ?>
                                <div class="special-checkbox-box">
                                    <label>
                                        <input 
                                            type="checkbox" 
                                            name="special_id" 
                                            value="<?= htmlspecialchars($availableSpecial['SpecialId']); ?>"
                                            checked>

                                        <span>
                                            Apply promotion:
                                            <strong>
                                                <?= htmlspecialchars($availableSpecial['Title']); ?>
                                            </strong>
                                        </span>
                                    </label>

                                    <small>
                                        This free item will be added to your order request for admin review.
                                    </small>
                                </div>
                            <?php endif; ?>

                            <div class="form-group">
                                <label>Full Name</label>

                                <input 
                                    type="text" 
                                    name="full_name" 
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Email</label>

                                <input 
                                    type="email" 
                                    name="email" 
                                    required>
                            </div>

                            <div class="form-group">
                                <label>Phone</label>

                                <input 
                                    type="text" 
                                    name="phone">
                            </div>

                            <button type="submit" class="btn-primary cart-submit-btn">
                                Submit Order Request
                            </button>

                        </form>

                    </div>

                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>