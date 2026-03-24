<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Staff Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Staff</button>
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
                            <tbody id="roomTableBody">
                                <?php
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
                <h5 class="modal-title" id="addEventModalLabel">Add Staff Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
            <form id="addEventForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Staff Name</label>
                    <input type="text" class="form-control" id="name" name="name" required>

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
                    <label for="designation" class="form-label">Designation</label>
                    <input type="text" class="form-control" id="designation" name="designation" required>

                    <label for="contact" class="form-label">Contact</label>
                    <input type="text" class="form-control" id="contact" name="contact" required>

                    <label for="email" class="form-label">Email</label>
                    <input type="email" class="form-control" id="email" name="email" required>

                    <label for="selPost" class="form-label">Post</label>
                    <select class="form-select" id="selPost" name="post" required>
                    <option value="">Select Post</option>
                    <?php
                        $sql = "SELECT * FROM Post";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $post = $row["Post_Name"];
                                echo "<option value=\"$post\">$post</option>";
                            }
                        }
                    ?>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100">Add</button>
            </form>
            </div>
        </div>
    </div>
</div>