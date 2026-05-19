<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Details</title>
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
                <h2 class="mb-4">Guest Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Guest Details</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Event List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Guest Name</th>
                                    <th>Designation</th>
                                    <th>Organization</th>
                                    <th>Department</th>
                                    <th>Qualification</th>
                                    <th>Contact</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="guestTableBody">
                                <?php
                                $sql = "SELECT * FROM Guest_Details";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $guestName = htmlspecialchars((string) ($row["Guest_Name"] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $designation = htmlspecialchars((string) ($row["Designation"] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $organization = htmlspecialchars((string) ($row["Organization"] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $department = htmlspecialchars((string) ($row["Dept"] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $qualification = htmlspecialchars((string) ($row["Qualification"] ?? ''), ENT_QUOTES, 'UTF-8');
                                    $contact = (string) ($row["Contact"] ?? '');
                                    $contactDisplay = htmlspecialchars($contact, ENT_QUOTES, 'UTF-8');
                                    $email = htmlspecialchars((string) ($row["Email"] ?? ''), ENT_QUOTES, 'UTF-8');
                                    echo "<tr>";
                                    echo "<td>" . $guestName . "</td>";
                                    echo "<td>" . $designation . "</td>";
                                    echo "<td>" . $organization . "</td>";
                                    echo "<td>" . $department . "</td>";
                                    echo "<td>" . $qualification . "</td>";
                                    echo "<td>" . $contactDisplay . "</td>";
                                    echo "<td>" . $email . "</td>";
                                    echo "<td>
                                            <a href='edit_guest.php?Contact=" . urlencode($contact) . "' class='btn btn-secondary'>Edit</a>
                                            <a href='delete_guest_details.php?Contact=" . urlencode($contact) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this guest?');\">Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No guests found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add Guest Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="eventType" class="form-label">Guest Name</label>
                        <input type="text" class="form-control" id="guestName" name="guestName" required>
                        <label for="eventType" class="form-label">Designation</label>
                        <input type="text" class="form-control" id="designation" name="designation" required>
                        <label for="eventType" class="form-label">Organization</label>
                        <input type="text" class="form-control" id="organization" name="organization" required>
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
                        <label for="eventType" class="form-label">Qualification</label>
                        <input type="text" class="form-control" id="qualification" name="qualification" required>
                        <label for="eventType" class="form-label">Contact</label>
                        <input type="text" class="form-control" id="contact" name="contact" required>
                        <label for="eventType" class="form-label">Email</label>
                        <input type="text" class="form-control" id="email" name="email" required>
                    </div>
                    <!-- <div class="mb-3">
                        <label for="status" class="form-label">Status</label>
                        <select class="form-select" id="status" name="status" required>
                            <option value="">Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Inactive">Inactive</option>
                        </select>
                    </div> -->
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
