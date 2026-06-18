<?php

require_once 'includes/header.php';

$orderId = $_GET['order_id'] ?? '';

?>

<main>

    <section class="cart-section">
        <div class="container">

            <div class="empty-cart-box">

                <span class="eyebrow">
                    Order Request Submitted
                </span>

                <h2>
                    Thank you. Your order request has been submitted.
                </h2>

                <p>
                    Your print order request has been received by InstantPrint. 
                    Our admin team will review the order details and process it shortly.
                </p>

                <?php if ($orderId !== ''): ?>
                    <p>
                        <strong>Order Reference:</strong>
                        <?= htmlspecialchars($orderId); ?>
                    </p>
                <?php endif; ?>

                <div style="margin-top: 24px;">
                    <a href="index.php" class="btn-primary">
                        Back to Home
                    </a>

                    <a href="flyers.php" class="btn-secondary">
                        Continue Shopping
                    </a>
                </div>

            </div>

        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>