<?php

require_once '../includes/config.php';

/*
    Get Flyer product.
*/
$productSql = "
SELECT
    ProductId,
    ProductName
FROM products
WHERE ProductName LIKE '%Flyer%'
LIMIT 1
";

$productResult = mysqli_query($conn, $productSql);
$product = mysqli_fetch_assoc($productResult);

/*
    Load pricing from costsettings.
    Note: your costsettings table does not have ProductId,
    so pricing is selected by paper, side, colour, size and quantity.
*/
$costSql = "
SELECT
    cs.CostSettingId,
    cs.PaperTypeId,
    cs.PrintSideId,
    cs.ColourModeId,
    cs.FoldTypeId,
    cs.SizeId,
    cs.Quantity,
    cs.TotalCost,
    pt.PaperTypeName,
    ps.PrintSideName,
    cm.ColourModeName,
    ft.FoldTypeName,
    s.SizeName
FROM costsettings cs
JOIN papertypes pt
ON cs.PaperTypeId = pt.PaperTypeId
JOIN printsides ps
ON cs.PrintSideId = ps.PrintSideId
JOIN colourmodes cm
ON cs.ColourModeId = cm.ColourModeId
LEFT JOIN foldtypes ft
ON cs.FoldTypeId = ft.FoldTypeId
JOIN sizes s
ON cs.SizeId = s.SizeId
ORDER BY pt.PaperTypeName, ps.PrintSideName, cm.ColourModeName, s.SizeName, cs.Quantity
";

$costResult = mysqli_query($conn, $costSql);

$costSettings = [];
$paperTypes = [];
$printSides = [];
$colourModes = [];
$sizes = [];
$quantities = [];

if ($costResult) {
    while ($row = mysqli_fetch_assoc($costResult)) {
        $costSettings[] = $row;

        $paperTypes[$row['PaperTypeId']] = $row['PaperTypeName'];
        $printSides[$row['PrintSideId']] = $row['PrintSideName'];
        $colourModes[$row['ColourModeId']] = $row['ColourModeName'];
        $sizes[$row['SizeId']] = $row['SizeName'];
        $quantities[$row['Quantity']] = $row['Quantity'];
    }
}

ksort($quantities);

require_once 'includes/header.php';

?>

<main>

    <section class="quote-page-section">
        <div class="container">

            <?php if (isset($_GET['error'])): ?>
                <div class="quote-alert error">
                    Something went wrong. Please check your selected options and try again.
                </div>
            <?php endif; ?>

            <div class="quote-page-card">

                <div class="quote-product-preview">
                    <span class="eyebrow">Marketing Materials</span>

                    <h1>Flyers</h1>

                    <img 
                        src="<?= BASE_URL; ?>/assets/images/flyers.png" 
                        alt="Flyers printing"
                        class="quote-product-image">

                    <p>
                        Flyers are ideal for promotions, announcements, campaigns, school events
                        and everyday communication.
                    </p>

                    <div class="quote-note-box">
                        <strong>Add to Cart Workflow</strong>
                        <p>
                            Select your print options and upload your artwork. The estimated total
                            will be shown before the item is added to your cart.
                        </p>
                    </div>
                </div>

                <div class="quote-form-panel">
                    <h2>Add Flyers to Cart</h2>

                    <p class="quote-form-intro">
                        Select your print options, upload your artwork, and add this flyer item
                        to your cart.
                    </p>

                    <?php if (!$product): ?>

                        <div class="quote-alert error">
                            Flyer product was not found in the database. Please check Admin → Products.
                        </div>

                    <?php elseif (empty($costSettings)): ?>

                        <div class="quote-alert error">
                            No pricing options were found. Please check Admin → Pricing.
                        </div>

                    <?php else: ?>

                        <form 
                            action="add_to_cart.php" 
                            method="POST"
                            enctype="multipart/form-data"
                            id="flyerCartForm">

                            <input 
                                type="hidden" 
                                name="product_id" 
                                value="<?= htmlspecialchars($product['ProductId']); ?>">

                            <input 
                                type="hidden" 
                                name="product_name" 
                                value="Flyer">

                            <input 
                                type="hidden" 
                                name="cost_setting_id" 
                                id="costSettingId">

                            <div class="quote-form-row">
                                <div class="quote-field">
                                    <label>Paper Type</label>

                                    <select id="paperTypeSelect" required>
                                        <option value="">Select Paper</option>

                                        <?php foreach ($paperTypes as $id => $name): ?>
                                            <option value="<?= htmlspecialchars($id); ?>">
                                                <?= htmlspecialchars($name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="quote-field">
                                    <label>Print Side</label>

                                    <select id="printSideSelect" required>
                                        <option value="">Select Print Side</option>

                                        <?php foreach ($printSides as $id => $name): ?>
                                            <option value="<?= htmlspecialchars($id); ?>">
                                                <?= htmlspecialchars($name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="quote-form-row">
                                <div class="quote-field">
                                    <label>Colour Mode</label>

                                    <select id="colourModeSelect" required>
                                        <option value="">Select Colour</option>

                                        <?php foreach ($colourModes as $id => $name): ?>
                                            <option value="<?= htmlspecialchars($id); ?>">
                                                <?= htmlspecialchars($name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="quote-field">
                                    <label>Size</label>

                                    <select id="sizeSelect" required>
                                        <option value="">Select Size</option>

                                        <?php foreach ($sizes as $id => $name): ?>
                                            <option value="<?= htmlspecialchars($id); ?>">
                                                <?= htmlspecialchars($name); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                            </div>

                            <div class="quote-field">
                                <label>Quantity</label>

                                <select id="quantitySelect" required>
                                    <option value="">Select Quantity</option>

                                    <?php foreach ($quantities as $quantity): ?>
                                        <option value="<?= htmlspecialchars($quantity); ?>">
                                            <?= htmlspecialchars($quantity); ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div class="quote-field">
                                <label>Artwork File</label>

                                <input 
                                    type="file" 
                                    name="artwork_file"
                                    accept=".pdf,.png,.jpg,.jpeg">

                                <small>
                                    Accepted file types: PDF, PNG, JPG, JPEG. Maximum size: 10MB.
                                </small>
                            </div>

                            <div class="price-preview-box" id="pricePreviewBox">
                                <span>Estimated Total</span>
                                <strong id="estimatedTotal">$0.00</strong>
                                <small id="priceHelpText">
                                    Select all options to calculate the price.
                                </small>
                            </div>

                            <button 
                                type="submit" 
                                class="quote-submit-btn"
                                id="addToCartButton"
                                disabled>
                                Add to Cart
                            </button>

                            <a href="cart.php" class="btn-secondary cart-link-btn">
                                View Cart
                            </a>

                        </form>

                    <?php endif; ?>

                </div>

            </div>

        </div>
    </section>

</main>

<script>
    const flyerCostSettings = <?= json_encode($costSettings); ?>;

    const paperTypeSelect = document.getElementById('paperTypeSelect');
    const printSideSelect = document.getElementById('printSideSelect');
    const colourModeSelect = document.getElementById('colourModeSelect');
    const sizeSelect = document.getElementById('sizeSelect');
    const quantitySelect = document.getElementById('quantitySelect');
    const costSettingIdInput = document.getElementById('costSettingId');
    const estimatedTotal = document.getElementById('estimatedTotal');
    const priceHelpText = document.getElementById('priceHelpText');
    const addToCartButton = document.getElementById('addToCartButton');
    const flyerCartForm = document.getElementById('flyerCartForm');

    function updateFlyerPrice() {
        const paperTypeId = paperTypeSelect.value;
        const printSideId = printSideSelect.value;
        const colourModeId = colourModeSelect.value;
        const sizeId = sizeSelect.value;
        const quantity = quantitySelect.value;

        costSettingIdInput.value = '';
        estimatedTotal.textContent = '$0.00';
        priceHelpText.textContent = 'Select all options to calculate the price.';
        addToCartButton.disabled = true;

        if (
            paperTypeId === '' ||
            printSideId === '' ||
            colourModeId === '' ||
            sizeId === '' ||
            quantity === ''
        ) {
            return;
        }

        const match = flyerCostSettings.find(item => {
            return String(item.PaperTypeId) === String(paperTypeId) &&
                String(item.PrintSideId) === String(printSideId) &&
                String(item.ColourModeId) === String(colourModeId) &&
                String(item.SizeId) === String(sizeId) &&
                String(item.Quantity) === String(quantity);
        });

        if (!match) {
            priceHelpText.textContent = 'No pricing found for this combination.';
            return;
        }

        costSettingIdInput.value = match.CostSettingId;
        estimatedTotal.textContent = '$' + Number(match.TotalCost).toFixed(2);
        priceHelpText.textContent = 'Estimated price based on the selected pricing table.';
        addToCartButton.disabled = false;
    }

    [
        paperTypeSelect,
        printSideSelect,
        colourModeSelect,
        sizeSelect,
        quantitySelect
    ].forEach(select => {
        if (select) {
            select.addEventListener('change', updateFlyerPrice);
        }
    });

    if (flyerCartForm) {
        flyerCartForm.addEventListener('submit', function (event) {
            if (costSettingIdInput.value === '') {
                event.preventDefault();
                alert('Please select a valid pricing combination before adding to cart.');
            }
        });
    }
</script>

<?php require_once 'includes/footer.php'; ?>