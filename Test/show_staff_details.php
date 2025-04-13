<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Staff Details</h2>
            <div class="mb-4">
                <a href="add_staff_details.php" class="btn btn-secondary">Add Staff Details</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Staff List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Staff Name</th>
                                <th>Department_Name</th>
                                <th>Designation</th>
                                <th>Contact</th>
                                <th>Email</th>
                                <th>Post</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Staff";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $id = htmlspecialchars($row["ID"]);
                                    $name = htmlspecialchars($row["Name"]);
                                    $dept_name = htmlspecialchars($row["Dept_Name"]);
                                    $designation = htmlspecialchars($row["Designation"]);
                                    $contact = htmlspecialchars($row["Contact"]);
                                    $email = htmlspecialchars($row["Email"]);
                                    $post = htmlspecialchars($row["Post"]);

                                    echo "<tr>
                                            <td>$id</td>
                                            <td>$name</td>
                                            <td>$dept_name</td>
                                            <td>$designation</td>
                                            <td>$contact</td>
                                            <td>$email</td>
                                            <td>$post</td>
                                            <td>
                                                <a href='edit_staff_details.php?ID=" . urlencode($id) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_staff_details.php?ID=" . urlencode($id) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center'>No Students Records Found</td></tr>";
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

