<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Post Details</h2>
            <div class="mb-4">
                <a href="add_post_details.php" class="btn btn-secondary">Add Post</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Post List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Post Name</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Post";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $post_name = htmlspecialchars($row["Post_Name"]);
                                    $status = htmlspecialchars($row["Status"]);

                                    echo "<tr>
                                            <td>$post_name</td>
                                            <td>$status</td>
                                            <td>
                                                <a href='edit_post_details.php?Post_Name=" . urlencode($post_name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_post_details.php?Post_Name=" . urlencode($post_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='5' class='text-center'>No Post Records Found</td></tr>";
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
