<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Students Details</h2>
            <div class="mb-4">
                <a href="add_student_details.php" class="btn btn-secondary">Add Student Details</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Students List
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
                        <tbody>
                            <?php
                            include 'db.php';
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

