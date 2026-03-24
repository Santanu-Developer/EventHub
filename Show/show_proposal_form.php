<?php
include 'db.php';
include_once("./header.php");
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <h2 class="mb-4">Event Proposal</h2>
                <button class="btn btn-outline-secondary mb-3" data-bs-toggle="modal" data-bs-target="#addEventModal">New Proposal</button>
                <div class="card mb-4">
                    <div class="card-header">
                        <i class="fas fa-table me-1"></i>
                        Previous Proposals
                    </div>
                    <div class="card-body">
                        <table id="datatablesSimple" class="table table-striped table-bordered">
                            <thead>
                                <tr>
                                    <th>ID</th>
                                    <th>Event Type</th>
                                    <th>Organized Department</th>
                                    <th>Event Year</th>
                                    <th>Event Session</th>
                                    <th>Event Time</th>
                                    <th>Event Date</th>
                                    <th>Event Duration</th>
                                    <th>Event Name</th>
                                    <th>Eligible Students</th>
                                    <th>Eligible Courses</th>
                                    <th>Eligible Departments</th>
                                    <th>Perticipants Type</th>
                                    <th>participants</th>
                                    <th>Incampus Type</th>
                                    <th>Room</th>
                                    <th>Ground</th>
                                    <th>Offcampus Location</th>
                                    <th>Sponsor Name</th>
                                    <th>Sponsor Amount</th>
                                    <th>Guest Name</th>
                                    <th>Guest Amount</th>
                                    <th>Actions</th>
                                    

   
                             </tr>
                            </thead>
                            <tbody id="roomTableBody">
                                <?php
                                $sql = "SELECT * FROM Event_Proposal";
                                $result = $conn->query($sql);
                                
                                if ($result->num_rows > 0) {
                                    while ($row = $result->fetch_assoc()) {
                                        $id = $row["id"];
                                        $event_type = $row["event_type"];
                                        $dept = $row["department"];
                                        $year = $row["year"];
                                        $session = $row["session"];
                                        $time = $row["time"];
                                        $date = $row["date"];
                                        $duration = $row["duration"];
                                        $eligible_years = $row["eligible_years"];
                                        $eligible_courses = $row["eligible_courses"];
                                        $eligible_departments = $row["eligible_departments"];
                                        $capacity = $row["capacity"];
                                        $participation_type = $row["participation_type"];
                                        $participants = $row["participants"];
                                        $location_type = $row["location_type"];
                                        $incampus_type = $row["incampus_type"];
                                        $room = $row["room"];
                                        $ground = $row["ground"];
                                        $offcampus_location = $row["offcampus_location"];
                                        $sponsor_name = $row["sponsor_name"];
                                        $sponsor_amount = $row["sponsor_amount"];
                                        $guest_name = $row["guest_name"];
                                        $guest_amount = $row["guest_amount"];
                                    
    
                                        echo "<tr>
                                                <td>$id</td>
                                                <td>$event_type</td>
                                                <td>$dept</td>
                                                <td>$year</td>
                                                <td>$session</td>
                                                <td>$time</td>
                                                <td>$date</td>
                                                <td>$duration</td>
                                                <td>$eligible_years</td>
                                                 <td>$eligible_courses</td>
                                                <td>$eligible_departments</td>
                                                <td>$capacity</td>
                                                <td>$participation_type</td>
                                                <td>$participants</td>
                                                <td>$location_type</td>
                                                <td>$incampus_type</td>
                                                <td>$room</td>
                                                <td>$ground</td>
                                                 <td>$offcampus_location</td>
                                                <td>$sponsor_name</td>
                                                <td>$sponsor_amount</td>
                                                <td>$guest_name</td>
                                                <td>$guest_amount</td>
                                                <td>
                                                    <a href='edit_student_details.php?Id=" . urlencode($id) . "' class='btn btn-secondary'>Edit</a>
                                                    <a href='delete_student_details.php?Id=" . urlencode($id) . "' class='btn btn-danger' onclick=\"return confirm('Are you sure you want to delete this record?');\">Delete</a>
                                                </td>
                                              </tr>";
                                    }
                                } else {
                                    echo "<tr><td colspan='8' class='text-center'>No Students Records Found</td></tr>";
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