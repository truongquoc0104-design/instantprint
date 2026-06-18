<?php

require_once '../includes/config.php';

$specialSql = "
SELECT *
FROM specials
WHERE IsActive = 1
LIMIT 4
";

$specialOffers = mysqli_query($conn, $specialSql);
$hasSpecialOffers = $specialOffers && mysqli_num_rows($specialOffers) > 0;

require_once 'includes/header.php';

?>

<main>

   <section class="hero hero-pro">
    <div class="container hero-grid">

        <div class="hero-content hero-panel">
            <span class="eyebrow">
                InstantPrint NZ
            </span>

            <h1>
                Made-to-order printing for flyers, trifolds and marketing campaigns.
            </h1>

            <p>
                InstantPrint helps schools, organisations and local businesses create 
                professional printed materials with custom options, artwork upload 
                and admin-reviewed quote requests.
            </p>

            <div class="hero-actions">
                <a href="#marketing-products" class="btn-primary">
                    Start a Quote
                </a>

                <a href="about.php" class="btn-secondary">
                    Learn More
                </a>
            </div>

            <div class="hero-trust-row">

                <div class="hero-trust-item">
                    <strong>25+ Years</strong>
                    <span>Education sector experience</span>
                </div>

                <div class="hero-trust-item">
                    <strong>Custom Print</strong>
                    <span>Flyers and trifolds</span>
                </div>

                <div class="hero-trust-item">
                    <strong>Artwork Upload</strong>
                    <span>Admin reviewed orders</span>
                </div>

            </div>
        </div>

    </div>
</section>

    <section class="categories-section">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">Our Categories</span>

                <h2>
                    Printing services for everyday business needs
                </h2>

                <p>
                    The current website focuses on Marketing Materials, while the system 
                    also supports Posters, Booklets and Certificates.
                </p>
            </div>

            <div class="category-grid">

                <div class="category-card featured-card">
                    <span class="category-tag">Main Focus</span>

                    <h3>Marketing Materials</h3>

                    <p>
                        Flyers and trifolds for enrolments, events, campaigns, information 
                        packs and mail drops.
                    </p>

                    <a href="#marketing-products">
                        Explore Marketing Materials →
                    </a>
                </div>

                <div class="category-card">
                    <h3>Posters</h3>

                    <p>
                        Large-format print materials for classrooms, displays, events 
                        and promotional campaigns.
                    </p>
                </div>

                <div class="category-card">
                    <h3>Booklets</h3>

                    <p>
                        Multi-page resources for prospectuses, learning materials and 
                        organisation information packs.
                    </p>
                </div>

                <div class="category-card">
                    <h3>Certificates</h3>

                    <p>
                        Professionally printed certificates for graduations, awards and 
                        recognition.
                    </p>
                </div>

            </div>

        </div>
    </section>

    <section class="quote-process-section">

        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">Simple Print Ordering Process</span>

                <h2>
                    How Our Quote Process Works
                </h2>

                <p>
                    InstantPrint provides made-to-order printing, so customers can submit 
                    their print requirements and artwork before the final order is confirmed 
                    by the admin team.
                </p>
            </div>

            <div class="quote-process-grid">

                <div class="quote-process-card">
                    <div class="process-number">1</div>

                    <h3>Select a Product</h3>

                    <p>
                        Choose a marketing product such as flyers or trifolds.
                    </p>
                </div>

                <div class="quote-process-card">
                    <div class="process-number">2</div>

                    <h3>Submit Print Details</h3>

                    <p>
                        Select paper type, print side, colour mode, quantity and upload 
                        your artwork.
                    </p>
                </div>

                <div class="quote-process-card">
                    <div class="process-number">3</div>

                    <h3>Admin Reviews Request</h3>

                    <p>
                        The InstantPrint admin team checks the enquiry, artwork and pricing 
                        requirements.
                    </p>
                </div>

                <div class="quote-process-card">
                    <div class="process-number">4</div>

                    <h3>Order Is Created</h3>

                    <p>
                        Once confirmed, the enquiry is converted into an order and production 
                        can begin.
                    </p>
                </div>

            </div>

        </div>

    </section>

    <section class="popular-products" id="marketing-products">
        <div class="container">

            <div class="section-heading">
                <span class="eyebrow">Most Popular</span>

                <h2>
                    Marketing Materials
                </h2>

                <p>
                    Our current product focus is on made-to-order flyers and trifolds.
                </p>
            </div>

            <div class="product-grid">

                <div class="product-card">
                    <div class="product-visual flyer-visual">
                    </div>

                    <div class="product-body">
                        <h3>Flyers</h3>

                        <p>
                            Ideal for promotions, announcements, campaigns and 
                            everyday communication.
                        </p>

                        <a href="flyers.php">
                            Request Quote for Flyers →
                        </a>
                    </div>
                </div>

                <div class="product-card">
                    <div class="product-visual trifold-visual">
                    </div>

                    <div class="product-body">
                        <h3>Trifolds</h3>

                        <p>
                            Perfect for enrolments, open days, information packs 
                            and professional presentations.
                        </p>

                        <a href="trifolds.php">
                            Request Quote for Trifolds →
                        </a>
                    </div>
                </div>

            </div>

        </div>
    </section>

    <section class="cta-section">
        <div class="container cta-box">
            <div>
                <h2>
                    Need custom printed marketing materials?
                </h2>

                <p>
                    Send us your enquiry and the InstantPrint team will help you choose 
                    the right product, paper and quantity.
                </p>
            </div>

            <a href="contact.php" class="btn-primary">
                Contact Us
            </a>
        </div>
    </section>

</main>

<?php if ($hasSpecialOffers): ?>
    <div class="special-popup-overlay" id="specialPopup">

        <div class="special-popup-box">

            <button type="button" class="special-popup-close" id="closeSpecialPopup">
                &times;
            </button>

            <div class="special-popup-header">
                <span>Special Offers</span>

                <h2>
                    Current InstantPrint Deals
                </h2>

                <p>
                    These offers are managed by the admin team and are available for eligible print enquiries.
                </p>
            </div>

            <div class="special-popup-grid">

                <?php while ($special = mysqli_fetch_assoc($specialOffers)): ?>

                    <?php
                        $title = $special['Title'] ?? 'Special Offer';
                        $description = $special['Description'] ?? '';

                        $discountType = $special['DiscountType'] ?? '';
                        $discountValue = $special['DiscountValue'] ?? null;
                        $freeItem = $special['FreeItem'] ?? '';

                        $minOrderAmount = $special['MinOrderAmount'] ?? 0;
                        $startDate = $special['StartDate'] ?? '';
                        $endDate = $special['EndDate'] ?? '';

                        $offerText = 'Special offer available';

                        if ($discountType === 'percentage') {
                            $offerText = number_format((float)$discountValue, 0) . '% off';
                        } elseif ($discountType === 'fixed') {
                            $offerText = '$' . number_format((float)$discountValue, 2) . ' off';
                        } elseif ($discountType === 'free_item' && !empty($freeItem)) {
                            $offerText = $freeItem;
                        }

                        $badgeText = str_replace('_', ' ', $discountType);
                    ?>

                    <div class="special-popup-card">

                        <span class="special-type-badge">
                            <?= htmlspecialchars($badgeText); ?>
                        </span>

                        <h3>
                            <?= htmlspecialchars($title); ?>
                        </h3>

                        <div class="special-offer-value">
                            <?= htmlspecialchars($offerText); ?>
                        </div>

                        <?php if (!empty($description)): ?>
                            <p>
                                <?= htmlspecialchars($description); ?>
                            </p>
                        <?php endif; ?>

                        <?php if ((float)$minOrderAmount > 0): ?>
                            <p>
                                Minimum order:
                                <strong>
                                    $<?= number_format((float)$minOrderAmount, 2); ?>
                                </strong>
                            </p>
                        <?php endif; ?>

                        <?php if (!empty($startDate) || !empty($endDate)): ?>
                            <small>
                                Available:
                                <?= htmlspecialchars($startDate); ?>

                                <?php if (!empty($endDate)): ?>
                                    - <?= htmlspecialchars($endDate); ?>
                                <?php endif; ?>
                            </small>
                        <?php endif; ?>

                    </div>

                <?php endwhile; ?>

            </div>

            <div class="special-popup-actions">
                <a href="#marketing-products" class="btn-primary" id="specialQuoteBtn">
                    Request a Quote
                </a>
            </div>

        </div>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const popup = document.getElementById('specialPopup');
            const closeButton = document.getElementById('closeSpecialPopup');
            const quoteButton = document.getElementById('specialQuoteBtn');

            if (popup) {
                setTimeout(function () {
                    popup.classList.add('is-visible');
                }, 600);
            }

            if (closeButton) {
                closeButton.addEventListener('click', function () {
                    popup.classList.remove('is-visible');
                });
            }

            if (quoteButton) {
                quoteButton.addEventListener('click', function () {
                    popup.classList.remove('is-visible');
                });
            }

            if (popup) {
                popup.addEventListener('click', function (event) {
                    if (event.target === popup) {
                        popup.classList.remove('is-visible');
                    }
                });
            }
        });
    </script>
<?php endif; ?>

<?php require_once 'includes/footer.php'; ?>