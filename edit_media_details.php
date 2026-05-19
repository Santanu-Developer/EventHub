<?php
include 'db.php';

$mediaType = trim((string) ($_GET['Media_Type'] ?? $_POST['original_media_type'] ?? ''));
$errorMessage = '';
$media = [
    'Media_Type' => '',
    'Details' => '',
    'Status' => 'Active',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $originalMediaType = trim((string) ($_POST['original_media_type'] ?? ''));
    $updatedMediaType = trim((string) ($_POST['media_type'] ?? ''));
    $details = trim((string) ($_POST['details'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? ''));

    $media = [
        'Media_Type' => $updatedMediaType,
        'Details' => $details,
        'Status' => $status !== '' ? $status : 'Active',
    ];

    if ($originalMediaType === '' || $updatedMediaType === '' || $details === '' || !in_array($status, ['Active', 'Inactive'], true)) {
        $errorMessage = 'Please fill in all fields correctly.';
    } else {
        $stmt = $conn->prepare('UPDATE Media SET Media_Type = ?, Details = ?, Status = ? WHERE Media_Type = ?');

        if (!$stmt) {
            $errorMessage = 'Could not prepare the update query.';
        } else {
            $stmt->bind_param('ssss', $updatedMediaType, $details, $status, $originalMediaType);
            $ok = $stmt->execute();
            $stmt->close();

            if ($ok) {
                $conn->close();
                header('Location: add_media_details.php?message=' . urlencode('Media updated successfully.'));
                exit;
            }

            $errorMessage = 'Failed to update the media record.';
        }
    }
} elseif ($mediaType !== '') {
    $stmt = $conn->prepare('SELECT Media_Type, Details, Status FROM Media WHERE Media_Type = ? LIMIT 1');

    if (!$stmt) {
        $errorMessage = 'Could not prepare the media lookup query.';
    } else {
        $stmt->bind_param('s', $mediaType);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $stmt->close();

        if ($row) {
            $media = $row;
        } else {
            $errorMessage = 'No media record was found for the selected type.';
        }
    }
} else {
    $errorMessage = 'No media type was provided.';
}

include_once('header.php');
?>
<div id="layoutSidenav">
    <?php include_once('sidebar.php'); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h2 class="mb-0">Edit Media Details</h2>
                    <a href="add_media_details.php" class="btn btn-outline-secondary">Back To Media</a>
                </div>

                <?php if ($errorMessage !== ''): ?>
                    <div class="alert alert-danger"><?= htmlspecialchars($errorMessage, ENT_QUOTES, 'UTF-8') ?></div>
                <?php endif; ?>

                <div class="card">
                    <div class="card-body">
                        <form method="POST" action="edit_media_details.php">
                            <input type="hidden" name="original_media_type" value="<?= htmlspecialchars((string) ($media['Media_Type'] ?? $mediaType), ENT_QUOTES, 'UTF-8') ?>">

                            <div class="mb-3">
                                <label for="media_type" class="form-label">Media Type</label>
                                <input type="text" class="form-control" id="media_type" name="media_type" value="<?= htmlspecialchars((string) ($media['Media_Type'] ?? ''), ENT_QUOTES, 'UTF-8') ?>" required>
                            </div>

                            <div class="mb-3">
                                <label for="details" class="form-label">Details</label>
                                <textarea class="form-control" id="details" name="details" rows="4" required><?= htmlspecialchars((string) ($media['Details'] ?? ''), ENT_QUOTES, 'UTF-8') ?></textarea>
                            </div>

                            <div class="mb-4">
                                <label for="status" class="form-label">Status</label>
                                <select class="form-select" id="status" name="status" required>
                                    <option value="Active" <?= (($media['Status'] ?? 'Active') === 'Active') ? 'selected' : '' ?>>Active</option>
                                    <option value="Inactive" <?= (($media['Status'] ?? '') === 'Inactive') ? 'selected' : '' ?>>Inactive</option>
                                </select>
                            </div>

                            <button type="submit" class="btn btn-primary">Update Media</button>
                        </form>
                    </div>
                </div>
            </div>
        </main>
        <?php include_once('footer.php'); ?>
    </div>
</div>
<?php $conn->close(); ?>
