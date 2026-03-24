<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Sponsor Details</h2>
            <div class="mb-4">
                <a href="add_sponsor_details.php" class="btn btn-secondary">Add Sponsor</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Sponsor List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Sponsor Name</th>
                                <th>Organization</th>
                                <th>All_Status</th>
                                <th>Contact 1</th>
                                <th>Contact 2</th>
                                <th>Email</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Sponsor_Details";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $sponsor_name = htmlspecialchars($row["Name"]);
                                    $organization = htmlspecialchars($row["Organization"]);
                                    $all_status = htmlspecialchars($row["ALL_Status"]);
                                    $contact1 = htmlspecialchars($row["Contact1"]);
                                    $contact2 = htmlspecialchars($row["Contact2"]);
                                    $email = htmlspecialchars($row["Email"]);

                                    echo "<tr>
                                            <td>$sponsor_name</td>
                                            <td>$organization</td>
                                            <td>$all_status</td>
                                            <td>$contact1</td>
                                            <td>$contact2</td>
                                            <td>$email</td>
                                            <td>
                                                <a href='edit_sponsor_details.php?Name=" . urlencode($sponsor_name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_sponsor_details.php?Name=" . urlencode($sponsor_name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='7' class='text-center'>No Sponsor Records Found</td></tr>";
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

