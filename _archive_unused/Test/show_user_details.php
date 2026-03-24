<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">User Details</h2>
            <div class="mb-4">
                <a href="register.html" class="btn btn-secondary">Add User Details</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    User List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>User Name</th>
                                <th>Password</th>
                                <th>Role</th>
                                <th>Department</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Users";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $name = htmlspecialchars($row["User_name"]);
                                    $pass = htmlspecialchars($row["Pass"]);
                                    $role = htmlspecialchars($row["Role"]);
                                    $dept = htmlspecialchars($row["Dept"]);
                                    $status = htmlspecialchars($row["Status"]);
                                    echo "<tr>
                                            <td>$name</td>
                                            <td>$pass</td>
                                            <td>$role</td>
                                            <td>$dept</td>
                                            <td>$status</td>
                                            <td>
                                                <a href='edit_user_details.php?User_name=" . urlencode($name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_user_details.php?User_name=" . urlencode($name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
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

