<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Media Details</h2>
            <div class="mb-4">
                <a href="add_media_details.php" class="btn btn-secondary">Add Media</a>
            </div>
            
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
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Media";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $media_type = htmlspecialchars($row["Media_Type"]);
                                    $details = htmlspecialchars($row["Details"]);
                                    $status = htmlspecialchars($row["Status"]);

                                    echo "<tr>
                                            <td>$media_type</td>
                                            <td>$details</td>
                                            <td>$status</td>
                                            <td>
                                                <a href='edit_media_details.php?Media_Type=" . urlencode($media_type) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_media_details.php?Media_Type=" . urlencode($media_type) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No Media Records Found</td></tr>";
                            }
                            
                            $conn->close();
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </main>
        <?php include 'footer.php'; ?>
    </div>
</div>
