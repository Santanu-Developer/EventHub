<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Sponsor Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Sponsor Details</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Sponsor List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Sponsor Name</td>
                                    <th>Organization</th>
                                    <th>All Status</th>
                                    <th>Contact 1</th>
                                    <th>Contact 2</th>
                                    <th>Email</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="guestTableBody">
                                <?php
                                $sql = "SELECT * FROM Sponsor_Details";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = (string) ($row["Id"] ?? '');
                                        $sponsor_name = htmlspecialchars((string) ($row["Name"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $organization = htmlspecialchars((string) ($row["Organization"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $all_status = htmlspecialchars((string) ($row["ALL_Status"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $contact1 = htmlspecialchars((string) ($row["Contact1"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $contact2 = htmlspecialchars((string) ($row["Contact2"] ?? ''), ENT_QUOTES, 'UTF-8');
                                        $email = htmlspecialchars((string) ($row["Email"] ?? ''), ENT_QUOTES, 'UTF-8');
    
                                        echo "<tr>
                                                <td>$sponsor_name</td>
                                                <td>$organization</td>
                                                <td>$all_status</td>
                                                <td>$contact1</td>
                                                <td>$contact2</td>
                                                <td>$email</td>
                                                <td>
                                                    <a href='edit_sponsor_details.php?Id=" . urlencode($id) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_sponsor_details.php?Id=" . urlencode($id) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No Sponsor Records Found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add Sponsor</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <label for="sponsorDetails" class="form-label">Sponsor Name</label>
                        <input type="text" class="form-control" id="sponsorName" name="sponsorName" required>
                        <label for="sponsorDetails" class="form-label">Organization</label>
                        <input type="text" class="form-control" id="organization" name="organization" required>
                        <label for="sponsorDetails" class="form-label">All Status</label>
                        <input type="text" class="form-control" id="all_status" name="all_status" required>
                        <label for="sponsorDetails" class="form-label">Contact 1</label>
                        <input type="text" class="form-control" id="contact1" name="contact1" required>
                        <label for="sponsorDetails" class="form-label">contact 2</label>
                        <input type="text" class="form-control" id="contact2" name="contact2" required>
                        <label for="sponsorDetails" class="form-label">Email</label>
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
