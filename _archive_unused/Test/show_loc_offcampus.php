<?php include 'header.php'; ?>
<div id="layoutSidenav">
    <?php include 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="mb-4">OffCampus Details</h2>
            <div class="mb-4">
                <a href="add_rented_place.php" class="btn btn-secondary">Add Place</a>
            </div>

            <div class="card mb-4">
                <div class="card-header">
                    <i class="fas fa-table me-1"></i> Place List
                </div>
                <div class="card-body">
                    <table id="datatablesSimple" class="table table-striped table-bordered">
                        <thead>
                            <tr>
                                <th>Name</th>
                                <th>Address</th>
                                <th>Contact</th>
                                <th>Rent</th>
                                <th>Capacity</th>
                                <th>Booking Date</th>
                                <th>Booked By</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                            include 'db.php';
                            $sql = "SELECT * FROM Rented_Place";
                            $result = $conn->query($sql);

                            if ($result->num_rows > 0) {
                                while ($row = $result->fetch_assoc()) {
                                    $name = htmlspecialchars($row["Name"]);
                                    $address = htmlspecialchars($row["Address"]);
                                    $contact = htmlspecialchars($row["Contact"]);
                                    $rent = htmlspecialchars($row["Rent"]);
                                    $capacity = htmlspecialchars($row["Capacity"]);
                                    $booking_date = htmlspecialchars($row["Booking_Date"]);
                                    $booked_by = htmlspecialchars($row["Booked_By"]);

                                    echo "<tr>
                                            <td>$name</td>
                                            <td>$address</td>
                                            <td>$contact</td>
                                            <td>$rent</td>
                                            <td>$capacity</td>
                                            <td>$booking_date</td>
                                            <td>$booked_by</td>
                                            <td>
                                                <a href='edit_rented_place.php?Name=" . urlencode($name) . "' class='btn btn-secondary'>Edit</a>
                                                <a href='delete_rented_place.php?Name=" . urlencode($name) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                            </td>
                                          </tr>";
                                }
                            } else {
                                echo "<tr><td colspan='8' class='text-center'>No OffCampus Records Found</td></tr>";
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

