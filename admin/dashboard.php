<?php

require_once '../includes/config.php';
require_once '../includes/auth.php';
require_once '../includes/functions.php';

/*
    Dashboard counters
*/

$totalProductsQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM products"
);
$totalProducts = mysqli_fetch_assoc($totalProductsQuery)['total'];


$totalOrdersQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM orders"
);
$totalOrders = mysqli_fetch_assoc($totalOrdersQuery)['total'];


$pendingOrdersQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM orders WHERE Status = 'Pending'"
);
$pendingOrders = mysqli_fetch_assoc($pendingOrdersQuery)['total'];


$totalCustomersQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM customers"
);
$totalCustomers = mysqli_fetch_assoc($totalCustomersQuery)['total'];


$totalSpecialsQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM specials WHERE IsActive = 1"
);
$totalSpecials = mysqli_fetch_assoc($totalSpecialsQuery)['total'];


$totalEnquiriesQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM enquiries"
);
$totalEnquiries = mysqli_fetch_assoc($totalEnquiriesQuery)['total'];


$newEnquiriesQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM enquiries WHERE Status = 'new'"
);
$newEnquiries = mysqli_fetch_assoc($newEnquiriesQuery)['total'];


/*
    Artwork count from both:
    1. Cart order artwork table
    2. Old enquiry artwork uploads
*/

$orderArtworkQuery = mysqli_query(
    $conn,
    "SELECT COUNT(*) AS total FROM artwork"
);
$orderArtworkUploads = mysqli_fetch_assoc($orderArtworkQuery)['total'];


$enquiryArtworkQuery = mysqli_query(
    $conn,
    "
    SELECT COUNT(*) AS total 
    FROM enquiries 
    WHERE ArtworkFile IS NOT NULL 
    AND ArtworkFile != ''
    "
);
$enquiryArtworkUploads = mysqli_fetch_assoc($enquiryArtworkQuery)['total'];

$artworkUploads = (int)$orderArtworkUploads + (int)$enquiryArtworkUploads;


/*
    Recent Orders
*/

$recentOrdersSql = "
SELECT
    o.OrderId,
    o.OrderDate,
    o.TotalPrice,
    o.Status,
    c.FullName
FROM orders o
JOIN customers c
ON o.CustomerId = c.CustomerId
ORDER BY o.OrderDate DESC
LIMIT 5
";

$recentOrders = mysqli_query($conn, $recentOrdersSql);


/*
    Recent Enquiries
*/

$recentEnquiriesSql = "
SELECT
    EnquiryId,
    FullName,
    Email,
    ProductName,
    Quantity,
    Status,
    CreatedAt
FROM enquiries
ORDER BY CreatedAt DESC
LIMIT 5
";

$recentEnquiries = mysqli_query($conn, $recentEnquiriesSql);


/*
    Recent Artwork from cart orders.
*/

$recentOrderArtworkSql = "
SELECT
    a.ArtworkId,
    a.FileName,
    a.FileType,
    a.UploadedAt,
    oi.OrderId,
    p.ProductName,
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
LIMIT 5
";

$recentOrderArtwork = mysqli_query($conn, $recentOrderArtworkSql);


/*
    Recent Artwork from old enquiries.
*/

$recentEnquiryArtworkSql = "
SELECT
    EnquiryId,
    FullName,
    Email,
    ProductName,
    ArtworkFile,
    CreatedAt
FROM enquiries
WHERE ArtworkFile IS NOT NULL
AND ArtworkFile != ''
ORDER BY CreatedAt DESC
LIMIT 5
";

$recentEnquiryArtwork = mysqli_query($conn, $recentEnquiryArtworkSql);


/*
    Merge recent artwork from orders and enquiries.
*/

$recentArtworks = [];

if ($recentOrderArtwork) {
    while ($row = mysqli_fetch_assoc($recentOrderArtwork)) {
        $recentArtworks[] = [
            'source' => 'Order',
            'related_id' => $row['OrderId'],
            'file_path' => $row['FileName'],
            'file_type' => $row['FileType'],
            'uploaded_at' => $row['UploadedAt'],
            'customer_name' => $row['FullName'],
            'customer_email' => $row['Email'],
            'product_name' => $row['ProductName']
        ];
    }
}

if ($recentEnquiryArtwork) {
    while ($row = mysqli_fetch_assoc($recentEnquiryArtwork)) {
        $recentArtworks[] = [
            'source' => 'Enquiry',
            'related_id' => $row['EnquiryId'],
            'file_path' => $row['ArtworkFile'],
            'file_type' => strtoupper(pathinfo($row['ArtworkFile'], PATHINFO_EXTENSION)),
            'uploaded_at' => $row['CreatedAt'],
            'customer_name' => $row['FullName'],
            'customer_email' => $row['Email'],
            'product_name' => $row['ProductName'] ?: 'General Enquiry'
        ];
    }
}

usort($recentArtworks, function ($a, $b) {
    return strtotime($b['uploaded_at']) <=> strtotime($a['uploaded_at']);
});

$recentArtworks = array_slice($recentArtworks, 0, 5);


require_once '../includes/header.php';
require_once '../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">

        <div>
            <h1>Dashboard</h1>
            <p>Welcome back, <?= htmlspecialchars($_SESSION['admin_name']); ?></p>
        </div>

        <a href="logout.php" class="btn btn-outline-danger">
            Logout
        </a>

    </div>

    <?php showFlash(); ?>

    <div class="dashboard-grid">

        <div class="dashboard-card">
            <h3><?= $pendingOrders; ?></h3>
            <p>Pending Orders</p>
        </div>

        <div class="dashboard-card">
            <h3><?= $totalOrders; ?></h3>
            <p>Total Orders</p>
        </div>

        <div class="dashboard-card">
            <h3><?= $totalCustomers; ?></h3>
            <p>Total Customers</p>
        </div>

        <div class="dashboard-card">
            <h3><?= $artworkUploads; ?></h3>
            <p>Artwork Files</p>
        </div>

        <div class="dashboard-card">
            <h3><?= $newEnquiries; ?></h3>
            <p>New Enquiries</p>
        </div>

        <div class="dashboard-card">
            <h3><?= $totalSpecials; ?></h3>
            <p>Active Specials</p>
        </div>

    </div>

    <div class="dashboard-section-grid mt-4">

        <div class="content-card">
            <div class="section-header">
                <h4>Recent Orders</h4>
                <a href="orders/index.php">View All</a>
            </div>

            <table class="table table-sm table-hover align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Total</th>
                        <th>Status</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($recentOrders && mysqli_num_rows($recentOrders) > 0): ?>

                        <?php while ($order = mysqli_fetch_assoc($recentOrders)): ?>
                            <tr>
                                <td><?= htmlspecialchars($order['FullName']); ?></td>

                                <td>$<?= number_format((float)$order['TotalPrice'], 2); ?></td>

                                <td>
                                    <?php
                                        $statusClass = 'bg-secondary';

                                        if ($order['Status'] === 'Pending') {
                                            $statusClass = 'bg-warning text-dark';
                                        } elseif ($order['Status'] === 'Processing') {
                                            $statusClass = 'bg-primary';
                                        } elseif ($order['Status'] === 'Completed') {
                                            $statusClass = 'bg-success';
                                        } elseif ($order['Status'] === 'Cancelled') {
                                            $statusClass = 'bg-danger';
                                        }
                                    ?>

                                    <span class="badge <?= $statusClass; ?>">
                                        <?= htmlspecialchars($order['Status']); ?>
                                    </span>
                                </td>

                                <td>
                                    <a 
                                        href="orders/view.php?id=<?= htmlspecialchars($order['OrderId']); ?>" 
                                        class="btn btn-sm btn-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="4" class="text-center text-muted">
                                No recent orders.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

        <div class="content-card">
            <div class="section-header">
                <h4>Recent Enquiries</h4>
                <a href="enquiries/index.php">View All</a>
            </div>

            <table class="table table-sm table-hover align-middle">
                <thead>
                    <tr>
                        <th>Customer</th>
                        <th>Product</th>
                        <th>Status</th>
                    </tr>
                </thead>

                <tbody>
                    <?php if ($recentEnquiries && mysqli_num_rows($recentEnquiries) > 0): ?>

                        <?php while ($enquiry = mysqli_fetch_assoc($recentEnquiries)): ?>
                            <tr>
                                <td>
                                    <?= htmlspecialchars($enquiry['FullName']); ?>
                                    <br>
                                    <small class="text-muted">
                                        <?= htmlspecialchars($enquiry['Email']); ?>
                                    </small>
                                </td>

                                <td>
                                    <?= htmlspecialchars($enquiry['ProductName'] ?: 'General Enquiry'); ?>
                                </td>

                                <td>
                                    <?php if ($enquiry['Status'] === 'new'): ?>
                                        <span class="badge bg-warning text-dark">New</span>
                                    <?php elseif ($enquiry['Status'] === 'read'): ?>
                                        <span class="badge bg-info text-dark">Read</span>
                                    <?php elseif ($enquiry['Status'] === 'replied'): ?>
                                        <span class="badge bg-success">Replied</span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary">
                                            <?= htmlspecialchars($enquiry['Status']); ?>
                                        </span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endwhile; ?>

                    <?php else: ?>

                        <tr>
                            <td colspan="3" class="text-center text-muted">
                                No recent enquiries.
                            </td>
                        </tr>

                    <?php endif; ?>
                </tbody>
            </table>
        </div>

    </div>

    <div class="content-card mt-4">

        <div class="section-header">
            <h4>Recent Artwork Files</h4>
            <a href="artworks/index.php">View All</a>
        </div>

        <table class="table table-sm table-hover align-middle">
            <thead>
                <tr>
                    <th>File Name</th>
                    <th>Type</th>
                    <th>Customer</th>
                    <th>Product</th>
                    <th>Source</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (!empty($recentArtworks)): ?>

                    <?php foreach ($recentArtworks as $artwork): ?>

                        <?php
                            $filePath = $artwork['file_path'];
                            $fileName = basename($filePath);
                            $fileType = strtoupper($artwork['file_type'] ?: pathinfo($filePath, PATHINFO_EXTENSION));
                        ?>

                        <tr>
                            <td><?= htmlspecialchars($fileName); ?></td>

                            <td><?= htmlspecialchars($fileType ?: 'N/A'); ?></td>

                            <td>
                                <?= htmlspecialchars($artwork['customer_name']); ?>
                                <br>
                                <small class="text-muted">
                                    <?= htmlspecialchars($artwork['customer_email']); ?>
                                </small>
                            </td>

                            <td>
                                <?= htmlspecialchars($artwork['product_name']); ?>
                            </td>

                            <td>
                                <?php if ($artwork['source'] === 'Order'): ?>
                                    <span class="badge bg-primary">Order</span>
                                <?php else: ?>
                                    <span class="badge bg-info text-dark">Enquiry</span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <a 
                                    href="<?= BASE_URL . '/' . htmlspecialchars($filePath); ?>" 
                                    target="_blank"
                                    class="btn btn-sm btn-success">
                                    View
                                </a>

                                <?php if ($artwork['source'] === 'Order'): ?>
                                    <a 
                                        href="orders/view.php?id=<?= htmlspecialchars($artwork['related_id']); ?>" 
                                        class="btn btn-sm btn-primary">
                                        Order
                                    </a>
                                <?php else: ?>
                                    <a 
                                        href="enquiries/view.php?id=<?= htmlspecialchars($artwork['related_id']); ?>" 
                                        class="btn btn-sm btn-primary">
                                        Enquiry
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>

                    <?php endforeach; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="6" class="text-center text-muted">
                            No recent artwork files.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../includes/footer.php'; ?>