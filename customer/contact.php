<?php

require_once 'includes/header.php';

$product = $_GET['product'] ?? '';

$allowedProducts = [
    'Flyer',
    'Trifold'
];

if (!in_array($product, $allowedProducts)) {
    $product = '';
}

?>

<main>

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">
                Contact InstantPrint
            </span>

            <h1>
                Request a Print Quote
            </h1>

            <p>
                Share a few details about your printing needs and the InstantPrint team 
                will get back to you with the next steps.
            </p>
        </div>
    </section>

    <section class="contact-section">
        <div class="container contact-grid">

            <div class="contact-info">
                <span class="eyebrow">
                    Instant Print for Education
                </span>

                <h2>
                    Let’s discuss your print needs
                </h2>

                <p>
                    InstantPrint specialises in high-quality digital printing for schools, 
                    training providers and publishers, from everyday classroom resources 
                    to wide-format campus signage.
                </p>

                <div class="contact-detail">
                    <strong>Email</strong>
                    <span>print@instant.nz</span>
                </div>

                <div class="contact-detail">
                    <strong>Phone</strong>
                    <span>0800 864 863</span>
                </div>

                <div class="contact-detail">
                    <strong>Best for quotes</strong>
                    <span>
                        Workbooks, manuals, course packs, posters, cutting, creasing, 
                        custom sizes, certificates and award printing.
                    </span>
                </div>

                <div class="contact-detail">
                    <strong>Note</strong>
                    <span>
                        Please include your product type, quantity, paper requirements, 
                        artwork details and deadline if available.
                    </span>
                </div>
            </div>

            <div class="contact-form-card">

                <?php if (isset($_GET['success'])): ?>
                    <div class="form-alert success">
                        Thank you. Your enquiry has been submitted successfully.
                    </div>
                <?php endif; ?>

                <?php if (isset($_GET['error'])): ?>
                    <div class="form-alert error">
                        Please complete all required fields correctly.
                    </div>
                <?php endif; ?>

                <form action="contact_process.php" method="POST">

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

                    <div class="form-group">
                        <label>Product Interested In</label>

                        <select name="product_name">
                            <option value="">General Enquiry</option>

                            <option 
                                value="Flyer"
                                <?= $product === 'Flyer' ? 'selected' : ''; ?>>
                                Flyer
                            </option>

                            <option 
                                value="Trifold"
                                <?= $product === 'Trifold' ? 'selected' : ''; ?>>
                                Trifold
                            </option>
                        </select>
                    </div>

                    <div class="form-group">
                        <label>Message</label>

                        <textarea 
                            name="message" 
                            rows="6" 
                            required
                            placeholder="Tell us what you need printed, quantity, paper type, deadline or any other details."></textarea>
                    </div>

                    <button type="submit" class="btn-primary form-submit">
                        Submit Enquiry
                    </button>

                </form>

            </div>

        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>