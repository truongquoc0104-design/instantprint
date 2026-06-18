<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

$sql = "
SELECT
    EnquiryId,
    FullName,
    Email,
    Phone,
    ProductName,
    Quantity,
    ArtworkFile,
    Status,
    CreatedAt
FROM enquiries
ORDER BY CreatedAt DESC
";

$result = mysqli_query($conn, $sql);

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>Enquiries</h1>
            <p>View customer quote requests and artwork uploads</p>
        </div>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <table class="table table-bordered table-hover align-middle">
            <thead class="table-dark">
                <tr>
                    <th>Customer</th>
                    <th>Email</th>
                    <th>Product</th>
                    <th>Quantity</th>
                    <th>Artwork</th>
                    <th>Status</th>
                    <th>Submitted At</th>
                    <th width="180">Actions</th>
                </tr>
            </thead>

            <tbody>
                <?php if (mysqli_num_rows($result) > 0): ?>

                    <?php while ($row = mysqli_fetch_assoc($result)): ?>
                        <tr>
                            <td>
                                <?= htmlspecialchars($row['FullName']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Email']); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['ProductName'] ?: 'General Enquiry'); ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['Quantity'] ?? '-'); ?>
                            </td>

                            <td>
                                <?php if (!empty($row['ArtworkFile'])): ?>
                                    <span class="badge bg-success">
                                        Uploaded
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        No File
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?php if ($row['Status'] === 'new'): ?>
                                    <span class="badge bg-warning text-dark">New</span>
                                <?php elseif ($row['Status'] === 'read'): ?>
                                    <span class="badge bg-info text-dark">Read</span>
                                <?php elseif ($row['Status'] === 'replied'): ?>
                                    <span class="badge bg-success">Replied</span>
                                <?php else: ?>
                                    <span class="badge bg-secondary">
                                        <?= htmlspecialchars($row['Status']); ?>
                                    </span>
                                <?php endif; ?>
                            </td>

                            <td>
                                <?= htmlspecialchars($row['CreatedAt']); ?>
                            </td>

                            <td>
                                <a 
                                    href="view.php?id=<?= htmlspecialchars($row['EnquiryId']); ?>" 
                                    class="btn btn-sm btn-primary">
                                    View
                                </a>

                                <a 
                                    href="delete.php?id=<?= htmlspecialchars($row['EnquiryId']); ?>" 
                                    class="btn btn-sm btn-danger"
                                    onclick="return confirm('Are you sure you want to delete this enquiry?');">
                                    Delete
                                </a>
                            </td>
                        </tr>
                    <?php endwhile; ?>

                <?php else: ?>

                    <tr>
                        <td colspan="8" class="text-center">
                            No enquiries found.
                        </td>
                    </tr>

                <?php endif; ?>
            </tbody>
        </table>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>