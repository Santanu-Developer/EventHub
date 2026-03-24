<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">User Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add User</button>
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
                            <tbody id="roomTableBody">
                                <?php
                                $sql = "SELECT * FROM Users";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $name = $row["User_name"];
                                        $pass = $row["Pass"];
                                        $role = $row["Role"];
                                        $dept = $row["Dept"];
                                        $status = $row["Status"];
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
                                    echo "<tr><td colspan='8' class='text-center'>No User Records Found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add User Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               
            <form id="addEventForm">
                <div class="mb-3">
                    <label for="username" class="form-label">User Name</label>
                    <input type="text" class="form-control" id="username" name="username" required>

                    <label for="password" class="form-label">Password</label>
                    <input type="text" class="form-control" id="password" name="password" required>

                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" id="role" name="role" required>
                    <option value="">Select Role</option>
                    <?php
                        $sql = "SELECT * FROM RolePrivilege";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $role = $row["Role_Name"];
                                echo "<option value=\"$role\">$role</option>";
                            }
                        }
                    ?>
                    </select>

                    <label for="dept_name" class="form-label">Department Name</label>
                    <select class="form-select" id="dept_name" name="dept_name" required>
                    <option value="">Select Post</option>
                    <?php
                        $sql = "SELECT * FROM Department";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $dept = $row["Department"];
                                echo "<option value=\"$dept\">$dept</option>";
                            }
                        }
                    ?>
                    </select>
                    <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div>
                    
                </div>
                <button type="submit" class="btn btn-primary w-100">Add</button>
            </form>
            </div>
        </div>
    </div>
</div>
