<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">Guest Details</h2>
            <div class="mb-4">
                <a href="add_guest_details.php" class="btn btn-secondary">Add Guest Details</a>
            </div>
            
            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i>
                    Guest List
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
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Guest_Details";
                            $result = $conn->query($sql);
                            
                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    echo "<tr>";
                                    echo "<td>" . htmlspecialchars($row["Guest_Name"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Designation"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Organization"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Dept"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Qualification"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Contact"]) . "</td>";
                                    echo "<td>" . htmlspecialchars($row["Email"]) . "</td>";
                                    echo "<td>
                                            <a href='edit_guest.php?Guest_Name=" . urlencode($row["Guest_Name"]) . "' class='btn btn-secondary'>Edit</a>
                                            <a href='delete_guest.php?Guest_Name=" . urlencode($row["Guest_Name"]) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this guest?');\">Delete</a>
                                          </td>";
                                    echo "</tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8'>No guests found</td></tr>";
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

