<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ground Details</title>
</head>
<body>
<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Ground Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Ground</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i> Ground List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Ground_Name</th>
                                    <th>Status</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sponsorTableBody">
                                <?php
                                $sql = "SELECT * FROM Ground";
                                $result = $conn->query($sql);

                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row["Id"];
                                        $ground_name = $row["Ground_Name"];
                                        $status = $row["Status"];
                                        

                                        echo "<tr>
                                                <td>$id</td>
                                                <td>$ground_name</td>
                                                <td>$status</td>
                                                <td>
                                                    <a href='edit_ground_details.php?ID=" . urlencode($id) . "' class='btn btn-secondary'>Edit</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No Room Records Found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add Ground</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm" method="POST">
                    <div class="mb-3">
                        <label for="roomType" class="form-label">Ground Name</label>
                        <input type="text" class="form-control" id="groundName" name="groundName" required>
                    </div>
                    <div class="mb-3">
                        <label for="groundName" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="1">Active</option>
                            <option value="0">Inactive</option>
                        </select>
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
