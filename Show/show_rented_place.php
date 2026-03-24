<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Rented Place Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Place</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Place List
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
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="roomTableBody">
                                <?php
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
                <h5 class="modal-title" id="addEventModalLabel">Add Place Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <lebel for="name" class="form-label">Name</lebel>
                        <input type="text" class="form-control" id="name" name="name" required>
                        <lebel for="address" class="form-label">Address</label>
                        <input type="text" class="form-control" id="address" name="address" required>
                        <lebel for="contact" class="form-label">Contact</label>
                        <input type="text" class="form-control" id="contact" name="contact" required>
                        <lebel for="rent" class="form-label">Rent</label>
                        <input type="number" class="form-control" id="rent" name="rent" required>
                        <lebel for="capacity" class="form-label">Capacity</label>
                        <input type="number" class="form-control" id="capacity" name="capacity" required>
                        <lebel for="bookingDate" class="form-label">Booking Date</label>
                        <input type="date" class="form-control" id="bookingDate" name="bookingDate" required>
                        <lebel for="bookedBy" class="form-label">Booked By</label>
                        <input type="text" class="form-control" id="bookedBy" name="bookedBy" required>
                    </div>
                    <!-- <div class="mb-3">
                        <label for="roomType" class="form-label">Room Type</label>
                        <select class="form-select" id="status" name="roomType" required>
                            <option value="">Select Room</option>
                            <option value="Class">Classroom</option>
                            <option value="Lab">Lab</option>
                            <option value="Auditorium">Auditorium</option>
                            <option value="Conference">Conference</option>
                            <option value="Meeting">Meeting</option>
                            <option value="Guest">Guest</option>
                            <option value="Other">Other</option>
                        </select>
                    </div> -->
                    <button type="submit" class="btn btn-primary w-100">Add</button>
                </form>
            </div>
        </div>
    </div>
</div>
