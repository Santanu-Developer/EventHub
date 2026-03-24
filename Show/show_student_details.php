<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Student Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Student</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Student List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Student Name</th>
                                    <th>Department_Name</th>
                                    <th>Batch</th>
                                    <th>Section</th>
                                    <th>Contact1</th>
                                    <th>Contact2</th>
                                    <th>Email</th>
                                    <th>Post</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="roomTableBody">
                                <?php
                                $sql = "SELECT * FROM Student";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = htmlspecialchars($row["Id"]);
                                        $name = htmlspecialchars($row["Name"]);
                                        $dept = htmlspecialchars($row["Dept_Name"]);
                                        $batch = htmlspecialchars($row["Batch"]);
                                        $section = htmlspecialchars($row["Section"]);
                                        $contact1 = htmlspecialchars($row["Contact1"]);
                                        $contact2 = htmlspecialchars($row["Contact2"]);
                                        $email = htmlspecialchars($row["Email"]);
                                        $post = htmlspecialchars($row["Post"]);
    
                                        echo "<tr>
                                                <td>$id</td>
                                                <td>$name</td>
                                                <td>$dept</td>
                                                <td>$batch</td>
                                                <td>$section</td>
                                                <td>$contact1</td>
                                                <td>$contact2</td>
                                                <td>$email</td>
                                                <td>$post</td>
                                                <td>
                                                    <a href='edit_student_details.php?Id=" . urlencode($id) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_student_details.php?Id=" . urlencode($id) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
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
                <h5 class="modal-title" id="addEventModalLabel">Add Students Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
               
            <form id="addEventForm">
                <div class="mb-3">
                    <label for="name" class="form-label">Student Name</label>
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

                    <label for="batch" class="form-label">Batch</label>
                    <input type="text" class="form-control" id="batch" name="batch" required>

                    <label for="section" class="form-label">Section</label>
                    <input type="text" class="form-control" id="section" name="section" required>

                    <label for="contact1" class="form-label">Contact 1</label>
                    <input type="number" class="form-control" id="contact1" name="contact1" required>

                    <label for="contact2" class="form-label">Contact 2</label>
                    <input type="number" class="form-control" id="contact2" name="contact2" required>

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
