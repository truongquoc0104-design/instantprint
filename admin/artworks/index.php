<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$artworks = [];

/*
    1. Artwork from cart orders.
*/
$orderArtworkSql = "
SELECT
    a.ArtworkId,
    a.FileName,
    a.FileType,
    a.UploadedAt,
    oi.OrderItemId,
    oi.OrderId,
    p.ProductName,
    o.Status AS OrderStatus,
    c.FullName,
    c.Email
FROM artwork a
JOIN orderitems oi
ON a.OrderItemId = oi.OrderItemId
JOIN orders o
ON oi.OrderId = o.OrderId
JOIN customers c
ON o.CustomerId = c.CustomerId
JOIN products p
ON oi.ProductId = p.ProductId
ORDER BY a.UploadedAt DESC
";

$orderArtworkResult = mysqli_query($conn, $orderArtworkSql);

if ($orderArtworkResult) {
    while ($row = mysqli_fetch_assoc($orderArtworkResult)) {
        $artworks[] = [
            'source' => 'Order',
            'id' => $row['ArtworkId'],
            'related_id' => $row['OrderId'],
            'file_path' => $row['FileName'],
            'file_type' => $row['FileType'],
            'customer_name' => $row['FullName'],
            'customer_email' => $row['Email'],
            'product_name' => $row['ProductName'],
            'status' => $row['OrderStatus'],
            'uploaded_at' => $row['UploadedAt']
        ];
    }
}

/*
    2. Artwork from old quote enquiries.
*/
$enquiryArtworkSql = "
SELECT
    EnquiryId,
    FullName,
    Email,
    ProductName,
    ArtworkFile,
    Status,
    CreatedAt
FROM enquiries
WHERE ArtworkFile IS NOT NULL
AND ArtworkFile != ''
ORDER BY CreatedAt DESC
";

$enquiryArtworkResult = mysqli_query($conn, $enquiryArtworkSql);

if ($enquiryArtworkResult) {
    while ($row = mysqli_fetch_assoc($enquiryArtworkResult)) {
        $artworks[] = [
            'source' => 'Enquiry',
            'id' => $row['EnquiryId'],
            'related_id' => $row['EnquiryId'],
            'file_path' => $row['ArtworkFile'],
            'file_type' => strtoupper(pathinfo($row['ArtworkFile'], PATHINFO_EXTENSION)),
            'customer_name' => $row['FullName'],
            'customer_email' => $row['Email'],
            'product_name' => $row['ProductName'] ?: 'General Enquiry',
            'status' => $row['Status'],
            'uploaded_at' => $row['CreatedAt']
        ];
    }
}

/*
    Sort all artwork files by uploaded date.
*/
usort($artworks, function ($a, $b) {
    return strtotime($b['uploaded_at']) <=> strtotime($a['uploaded_at']);
});

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Artwork Files</h1>
            <p>View customer uploaded artwork files from orders and quote requests</p>
        </div>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>File Name</th>
                    <th>File Type</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Source</th>
                    <th>Status</th>
                    <th>Uploaded At</th>
                    <th width="330">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($artworks)): ?>

                    <?php foreach ($artworks as $row): ?>

                        <?php
                            $filePath = $row['file_path'];
                            $fileName = basename($filePath);
                            $fileType = strtoupper($row['file_type'] ?? pathinfo($filePath, PATHINFO_EXTENSION));

                            $fullPath = realpath(__DIR__ . '/../../' . $filePath);
                            $uploadFolder = realpath(__DIR__ . '/../../assets/uploads/artworks');

                            $fileExists = false;

                            if (
                                $fullPath &&
                                $uploadFolder &&
                                strpos($fullPath, $uploadFolder) === 0 &&
                                file_exists($fullPath)
                            ) {
                                $fileExists = true;
                            }

                            $status = $row['status'];
                        ?>

                        <tr>
                            <td>
                                <?= htmlspecialchars($fileName); ?>

                                <?php if (!$fileExists): ?>
                                    <br>
                                    <small class="text-danger">
                                        File missing
                                    </small>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($fileType ?: 'N/A'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['customer_name']); ?>
                                <br>
                                <small class="text-muted">
                                    <?= htmlspecialchars($row['customer_email']); ?>
                                </small>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['product_name']); ?>
                            </td>

                            <td>
                                <?php if ($row['source'] === 'Order'): ?>
                                    <span class="badge bg-primary">Order</span>
                                <?php else: ?>
                                    <span class="badge bg-info text-dark">Enquiry</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($status === 'Pending' || $status === 'new'): ?>
                                    <span class="badge bg-warning text-dark">
                                        <?= htmlspecialchars($status); ?>
                                    </span>

                                <?php elseif ($status === 'Processing' || $status === 'read'): ?>
                                    <span class="badge bg-primary">
                                        <?= htmlspecialchars($status); ?>
                                    </span>

                                <?php elseif ($status === 'Completed' || $status === 'replied'): ?>
                                    <span class="badge bg-success">
                                        <?= htmlspecialchars($status); ?>
                                    </span>

                                <?php elseif ($status === 'Cancelled'): ?>
                                    <span class="badge bg-danger">
                                        <?= htmlspecialchars($status); ?>
                                    </span>

                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($status); ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['uploaded_at']); ?>
                            </td>

                            <td>
                                <div class="artwork-action-buttons">

                                    <?php if ($fileExists): ?>
                                        <a 
                                            href="<?= BASE_URL . '/' . htmlspecialchars($filePath); ?>" 
                                            target="_blank"
                                            class="admin-action-btn view-btn">
                                            View
                                        </a>

                                        <a 
                                            href="<?= BASE_URL . '/' . htmlspecialchars($filePath); ?>" 
                                            download
                                            class="admin-action-btn download-btn">
                                            Download
                                        </a>
                                    <?php else: ?>
                                        <span class="admin-action-btn disabled-btn">
                                            Missing
                                        </span>
                                    <?php endif; ?>

                                    <?php if ($row['source'] === 'Order'): ?>
                                        <a 
                                            href="<?= BASE_URL; ?>/admin/orders/view.php?id=<?= htmlspecialchars($row['related_id']); ?>" 
                                            class="admin-action-btn enquiry-btn">
                                            Order
                                        </a>
                                    <?php else: ?>
                                        <a 
                                            href="<?= BASE_URL; ?>/admin/enquiries/view.php?id=<?= htmlspecialchars($row['related_id']); ?>" 
                                            class="admin-action-btn enquiry-btn">
                                            Enquiry
                                        </a>
                                    <?php endif; ?>

                                </div>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center text-muted">
                            No artwork files found. Uploaded customer artwork will appear here after order requests or quote enquiries are submitted.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>