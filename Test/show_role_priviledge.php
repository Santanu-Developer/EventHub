<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Role Priviledge</h2>
            <div class="mb-4">
                <a href="add_role_priviledge.php" class="btn btn-secondary">Add Priviledge</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Role List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Role Name</th>
                                <th>Priviledge</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM RolePrivilege";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $role_name = htmlspecialchars($row["Role_Name"]);
                                    $priviledge = htmlspecialchars($row["Privilege"]);

                                    echo "<tr>
                                            <td>$role_name</td>
                                            <td>$priviledge</td>
                                            <td>
                                                <a href='edit_role_priviledge_details.php?Role_Name=" . urlencode($role_name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_sponsor_details.php?Role_Name=" . urlencode($role_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No Role Records Found</td></tr>";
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

