<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Role Privilege</title>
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
                <h2 class="mb-4">Role Privilege</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Privilege</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i> Role List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Role Name</th>
                                    <th>Privilege</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="sponsorTableBody">
                                <?php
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
                                                    <a href='edit_role_privilege.php?Role_Name=" . urlencode($role_name) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_role_privilege.php?Role_Name=" . urlencode($role_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='3' class='text-center'>No Role Records Found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add Privilege</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm" method="POST">
                    <div class="mb-3">
                        <label for="priviledge" class="form-label">Privilege</label>
                        <input type="text" class="form-control" id="priviledge" name="priviledge" required>
                    </div>
                    <div class="mb-3">
                    <label for="role" class="form-label">Role</label>
                    <select class="form-select" id="role" name="role" required>
                    <option value="">Select Role</option>
                    <?php
                        $sql = "SELECT * FROM Role";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $role = $row["Role_Name"];
                                echo "<option value=\"$role\">$role</option>";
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