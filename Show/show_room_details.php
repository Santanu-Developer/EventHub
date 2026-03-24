<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Room Details</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">Add Room</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Room List
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>Building No</th>
                                    <th>Room No</th>
                                    <th>Building Name</th>
                                    <th>Room Type</th>
                                    <th>Room Capacity</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="roomTableBody">
                                <?php
                                $sql = "SELECT * FROM Room";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $building_no = htmlspecialchars($row["Building_No"]);
                                        $room_no = htmlspecialchars($row["Room_No"]);
                                        $building_name = htmlspecialchars($row["Building_Name"]);
                                        $room_type = htmlspecialchars($row["Room_Type"]);
                                        $room_capacity = htmlspecialchars($row["Room_Capacity"]);
                                        echo "<tr>
                                                <td>$building_no</td>
                                                <td>$room_no</td>
                                                <td>$building_name</td>
                                                <td>$room_type</td>
                                                <td>$room_capacity</td>
                                                <td>
                                                    <a href='edit_room_details.php?Room_No=" . urlencode($room_no) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_room_details.php?Room_No=" . urlencode($room_no) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='7' class='text-center'>No Room Records Found</td></tr>";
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
                <h5 class="modal-title" id="addEventModalLabel">Add Room Details</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form id="addEventForm">
                    <div class="mb-3">
                        <lebel for="roomNo" class="form-label">Room No</lebel>
                        <input type="number" class="form-control" id="roomNo" name="roomNo" required>
                        <lebel for="buildingNo" class="form-label">Building No</lebel>
                        <input type="number" class="form-control" id="buildingNo" name="buildingNo" required>
                        <lebel for="buildingName" class="form-label">Building Name</lebel>
                        <input type="text" class="form-control" id="buildingName" name="buildingName" required>
                        <lebel for="roomCapacity" class="form-label">Room Capacity</lebel>
                        <input type="number" class="form-control" id="roomCapacity" name="roomCapacity" required>
                    </div>
                    <div class="mb-3">
                    <label for="roomType" class="form-label">Room Type</label>
                    <select class="form-select" id="roomType" name="roomType" required>
                    <option value="">Select Room</option>
                    <?php
                        $sql = "SELECT * FROM Room_Type";
                        $result = $conn->query($sql);
                        if ($result->num_rows > 0) {
                            while ($row = $result->fetch_assoc()) {
                                $roomType = $row["Room_Type"];
                                echo "<option value=\"$roomType\">$roomType</option>";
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
