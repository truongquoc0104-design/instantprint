<?php

require_once '../includes/config.php';

$search = trim($_GET['search'] ?? '');

$results = [];

if ($search !== '') {
    $sql = "
    SELECT
        p.ProductName,
        p.Description,
        c.CategoryName
    FROM products p
    JOIN categories c
    ON p.CatId = c.CatId
    WHERE
        (
            p.ProductName LIKE ?
            OR p.Description LIKE ?
            OR c.CategoryName LIKE ?
        )
    ORDER BY p.ProductName ASC
    ";

    $stmt = mysqli_prepare($conn, $sql);

    if (!$stmt) {
        die("Prepare failed: " . mysqli_error($conn));
    }

    $searchTerm = '%' . $search . '%';

    mysqli_stmt_bind_param(
        $stmt,
        "sss",
        $searchTerm,
        $searchTerm,
        $searchTerm
    );

    mysqli_stmt_execute($stmt);

    $queryResult = mysqli_stmt_get_result($stmt);

    while ($row = mysqli_fetch_assoc($queryResult)) {
        $results[] = $row;
    }
}

require_once 'includes/header.php';

?>

<main>

    <section class="page-hero">
        <div class="container">
            <span class="eyebrow">
                Search
            </span>

            <h1>
                Search Results
            </h1>

            <p>
                Find InstantPrint products and marketing material services.
            </p>
        </div>
    </section>

    <section class="search-results-section">
        <div class="container">

            <?php if ($search === ''): ?>

                <div class="empty-message">
                    <h3>No search term entered</h3>
                    <p>Please enter a product name such as Flyer or Trifold.</p>
                </div>

            <?php elseif (count($results) > 0): ?>

                <div class="section-heading">
                    <span class="eyebrow">
                        Results
                    </span>

                    <h2>
                        Results for "<?= htmlspecialchars($search); ?>"
                    </h2>
                </div>

                <div class="product-grid">

                    <?php foreach ($results as $product): ?>

                        <?php
                            $productName = strtolower($product['ProductName']);

                            if (strpos($productName, 'flyer') !== false) {
                                $pageLink = 'flyers.php';
                                $visualClass = 'flyer-visual';
                            } elseif (strpos($productName, 'trifold') !== false || strpos($productName, 'tri') !== false) {
                                $pageLink = 'trifolds.php';
                                $visualClass = 'trifold-visual';
                            } else {
                                $pageLink = 'contact.php';
                                $visualClass = 'default-visual';
                            }
                        ?>

                        <div class="product-card">

                            <div class="product-visual <?= $visualClass; ?>"></div>

                            <div class="product-body">
                                <small class="product-category">
                                    <?= htmlspecialchars($product['CategoryName']); ?>
                                </small>

                                <h3>
                                    <?= htmlspecialchars($product['ProductName']); ?>
                                </h3>

                                <p>
                                    <?= htmlspecialchars($product['Description'] ?? ''); ?>
                                </p>

                                <a href="<?= htmlspecialchars($pageLink); ?>">
                                    View <?= htmlspecialchars($product['ProductName']); ?> →
                                </a>
                            </div>

                        </div>

                    <?php endforeach; ?>

                </div>

            <?php else: ?>

                <div class="empty-message">
                    <h3>No results found</h3>

                    <p>
                        We could not find anything matching 
                        "<?= htmlspecialchars($search); ?>". Try searching for Flyers, Trifolds or Marketing Materials.
                    </p>
                </div>

            <?php endif; ?>

        </div>
    </section>

</main>

<?php require_once 'includes/footer.php'; ?>