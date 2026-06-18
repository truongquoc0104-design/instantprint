<?php

require_once '../../includes/config.php';
require_once '../../includes/auth.php';
require_once '../../includes/functions.php';

if (!isset($_GET['id'])) {
    setFlash('error', 'Enquiry ID is missing.');
    header("Location: index.php");
    exit;
}

$enquiryId = $_GET['id'];

$sql = "
SELECT
    EnquiryId,
    FullName,
    Email,
    Phone,
    ProductName,
    PaperType,
    PrintSide,
    ColourMode,
    FoldType,
    Quantity,
    ArtworkFile,
    Message,
    Status,
    CreatedAt
FROM enquiries
WHERE EnquiryId = ?
";

$stmt = mysqli_prepare($conn, $sql);

if (!$stmt) {
    die("Prepare failed: " . mysqli_error($conn));
}

mysqli_stmt_bind_param($stmt, "s", $enquiryId);
mysqli_stmt_execute($stmt);

$result = mysqli_stmt_get_result($stmt);
$enquiry = mysqli_fetch_assoc($result);

if (!$enquiry) {
    setFlash('error', 'Enquiry not found.');
    header("Location: index.php");
    exit;
}

require_once '../../includes/header.php';
require_once '../../includes/sidebar.php';

?>

<main class="admin-main">

    <div class="admin-topbar">
        <div>
            <h1>View Enquiry</h1>
            <p>Customer quote request details</p>
        </div>

        <a href="index.php" class="btn btn-secondary">
            Back
        </a>
    </div>

    <?php showFlash(); ?>

    <div class="content-card">

        <h4>Customer Information</h4>

        <table class="table table-bordered">
            <tr>
                <th width="220">Full Name</th>
                <td><?= htmlspecialchars($enquiry['FullName']); ?></td>
            </tr>

            <tr>
                <th>Email</th>
                <td><?= htmlspecialchars($enquiry['Email']); ?></td>
            </tr>

            <tr>
                <th>Phone</th>
                <td><?= htmlspecialchars($enquiry['Phone'] ?? ''); ?></td>
            </tr>

            <tr>
                <th>Submitted At</th>
                <td><?= htmlspecialchars($enquiry['CreatedAt']); ?></td>
            </tr>
        </table>

        <h4 class="mt-4">Print Options</h4>

        <table class="table table-bordered">
            <tr>
                <th width="220">Product</th>
                <td><?= htmlspecialchars($enquiry['ProductName'] ?: 'General Enquiry'); ?></td>
            </tr>

            <tr>
                <th>Paper Type</th>
                <td><?= htmlspecialchars($enquiry['PaperType'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Print Side</th>
                <td><?= htmlspecialchars($enquiry['PrintSide'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Colour Mode</th>
                <td><?= htmlspecialchars($enquiry['ColourMode'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Fold Type</th>
                <td><?= htmlspecialchars($enquiry['FoldType'] ?: '-'); ?></td>
            </tr>

            <tr>
                <th>Quantity</th>
                <td><?= htmlspecialchars($enquiry['Quantity'] ?? '-'); ?></td>
            </tr>

            <tr>
                <th>Artwork File</th>
                <td>
                    <?php if (!empty($enquiry['ArtworkFile'])): ?>
                <a 
                    href="<?= BASE_URL . '/' . htmlspecialchars($enquiry['ArtworkFile']); ?>" 
                 target="_blank"
                 class="btn btn-sm btn-success">
                  View Artwork
                 </a>

                 <a 
                 href="download_artwork.php?id=<?= htmlspecialchars($enquiry['EnquiryId']); ?>" 
                 class="btn btn-sm btn-primary">
                 Download Artwork
                 </a>
                    <?php else: ?>
                        <span class="text-muted">
                            No artwork uploaded.
                        </span>
                    <?php endif; ?>
                </td>
            </tr>
               </table>

        <div class="mt-3 mb-4">
            <a 
                href="convert_order.php?id=<?= htmlspecialchars($enquiry['EnquiryId']); ?>" 
                class="btn btn-success"
                onclick="return confirm('Convert this enquiry into an order?');">
                Convert to Order
            </a>
        </div>

        <h4 class="mt-4">Message</h4>

        <div class="p-3 border rounded bg-light">
            <?= nl2br(htmlspecialchars($enquiry['Message'])); ?>
        </div>

        <hr>

        <form action="update_status.php" method="POST" class="mt-3">

            <input 
                type="hidden" 
                name="enquiry_id" 
                value="<?= htmlspecialchars($enquiry['EnquiryId']); ?>">

            <div class="mb-3">
                <label class="form-label">Update Status</label>

                <select name="status" class="form-control" required>
                    <option value="new" <?= $enquiry['Status'] === 'new' ? 'selected' : ''; ?>>
                        New
                    </option>

                    <option value="read" <?= $enquiry['Status'] === 'read' ? 'selected' : ''; ?>>
                        Read
                    </option>

                    <option value="replied" <?= $enquiry['Status'] === 'replied' ? 'selected' : ''; ?>>
                        Replied
                    </option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">
                Update Status
            </button>

        </form>

    </div>

</main>

<?php require_once '../../includes/footer.php'; ?>