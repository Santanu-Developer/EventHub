<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Department</title>
</head>
<body>
<?php
include 'db.php';
include_once("header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Department Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Department</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i> Department List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Department</th>
                                    <th>Hod</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sponsorTableBody">
                                <?php
                                $sql = "SELECT * FROM Department";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row["Id"];
                                        $dept_name = $row["Department"];
                                        $hod_name = $row['HOD'];

                                        echo "<tr>
                                                <td>$id</td>
                                                <td>$dept_name</td>
                                                <td>$hod_name</td>
                                                <td>
                                                    <a href='edit_department_details.php?Department=" . urlencode($dept_name) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_department_details.php?Department=" . urlencode($dept_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No Department Records Found</td></tr>";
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

<!-- Add Privilege Modal -->
<div class="modal fade" id="addEventModal" tabindex="-1" aria-labelledby="addEventModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addEventModalLabel">Add Department</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm" method="POST">
                    <div class="mb-3">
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
                        <label for="hodName" class="form-label">Hod Name</label>
                        <input type="text" class="form-control" id="hodName" name="hodName" required>
                    </div>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>