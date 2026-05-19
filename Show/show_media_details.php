<?php
include 'db.php';
include_once("./header.php");

$statusMessage = trim((string) ($_GET['message'] ?? ''));
$statusType = trim((string) ($_GET['type'] ?? 'success'));
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Media Details</h2>
                <?php if ($statusMessage !== ''): ?>
                    <div class="alert alert-<?= $statusType === 'danger' ? 'danger' : 'success' ?> alert-dismissible fade show" role="alert">
                        <?= htmlspecialchars($statusMessage, ENT_QUOTES, 'UTF-8') ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                <?php endif; ?>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Media</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Media List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Media Type</th>
                                    <th>Details</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="eventTableBody">
                                <?php
                                $sql = "SELECT * FROM Media";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $mediaTypeRaw = (string) ($row["Media_Type"] ?? '');
                                        $media_type = htmlspecialchars($mediaTypeRaw, ENT_QUOTES, 'UTF-8');
                                        $details = htmlspecialchars((string) ($row["Details"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $status = htmlspecialchars((string) ($row["Status"] ?? ''), ENT_QUOTES, 'UTF-8');
    
                                        echo "<tr>
                                                <td>$media_type</td>
                                                <td>$details</td>
                                                <td>$status</td>
                                                <td>
                                                    <a href='edit_media_details.php?Media_Type=" . urlencode($mediaTypeRaw) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_media_details.php?Media_Type=" . urlencode($mediaTypeRaw) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='5' class='text-center'>No Media Records Found</td></tr>";
                                }
                                ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
        <?php include_once("footer.php"); ?>
    </div>
</div>


<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEventModalLabel">Add Media</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="mediaType" class="form-label">Media Type</label>
                        <input type="text" class="form-control" id="mediaType" name="mediaType" required>
                    </div>
                    <div class="mb-3">
                        <label for="details" class="form-label">Details</label>
                        <input type="text" class="form-control" id="details" name="details" required>
                    </div>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
