<?php
include 'db.php';
include_once("header.php");

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);
    $sql = "SELECT * FROM Event_Proposal WHERE id = $id";
    $result = mysqli_query($conn, $sql);

    if ($result && mysqli_num_rows($result) > 0) {
        $row = mysqli_fetch_assoc($result);
    } else {
        echo "<div class='alert alert-danger'>No data found!</div>";
        exit;
    }
} else {
    echo "<div class='alert alert-warning'>Invalid Request!</div>";
    exit;
}
?>
<div id="layoutSidenav">
    <?php include_once("sidebar.php"); ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <h2 class="text-center mb-4">Event Proposal Details</h2>
            <div class="card shadow-sm p-4">
            <style>
    .event-table th, .event-table td {
        width: 25%;
        text-align: center;
        vertical-align: middle;
    }
    .event-table thead th {
        color: black; 
    }
    
</style>

<table class="table table-bordered event-table">
    <thead class="table-light">
        <tr>
            <th>Category</th>
            <th>Event</th>
            <th>Details</th>
            <th>Blank</th>
        </tr>
    </thead>
    <tbody>
        <tr><td rowspan="4">Event Details</td><td>Event ID</td><td><?= $row['id'] ?></td><td></td></tr>
        <tr><td>Event Type</td><td><?= $row['event_type'] ?></td><td></td></tr>
        <tr><td>Department</td><td><?= $row['department'] ?></td><td></td></tr>
        <tr><td>Event Name</td><td><?= $row['name'] ?></td><td></td></tr>

        <tr><td rowspan="3">Event Year</td><td>Year</td><td><?= $row['year'] ?></td><td></td></tr>
        <tr><td>Session</td><td><?= $row['session'] ?></td><td></td></tr>
        <tr><td>Date</td><td><?= $row['date'] ?></td><td></td></tr>

        <tr><td rowspan="2">Event Timing</td><td>Time</td><td><?= $row['time'] ?></td><td></td></tr>
        <tr><td>Duration</td><td><?= $row['duration'] ?></td><td></td></tr>

        <tr><td rowspan="3">Eligible Students</td><td>Year</td><td><?= $row['eligible_years'] ?></td><td></td></tr>
        <tr><td>Courses</td><td><?= $row['eligible_courses'] ?></td><td></td></tr>
        <tr><td>Departments</td><td><?= $row['eligible_departments'] ?></td><td></td></tr>

        <tr><td rowspan="3">Participants</td><td>Participation Type</td><td><?= $row['participation_type'] ?></td><td></td></tr>
        <tr><td>Capacity</td><td><?= $row['capacity'] ?></td><td></td></tr>
        <tr><td>Number of Participants</td><td><?= $row['participants'] ?></td><td></td></tr>

        <tr><td rowspan="4">Event Location</td><td>Location Type</td><td><?= $row['location_type'] ?></td><td></td></tr>
        <?php if ($row['location_type'] === 'incampus'): ?>
            <tr><td>Incampus Type</td><td><?= $row['incampus_type'] ?></td><td></td></tr>
            <tr><td>Room</td><td><?= $row['room'] ?></td><td></td></tr>
            <tr><td>Ground</td><td><?= $row['ground'] ?></td><td></td></tr>
        <?php else: ?>
            <tr><td colspan="2">Offcampus Location</td><td><?= $row['offcampus_location'] ?></td><td></td></tr>
        <?php endif; ?>

        <tr><td rowspan="2">Sponsor Details</td><td>Sponsor Name</td><td><?= $row['sponsor_name'] ?></td><td></td></tr>
        <tr><td>Sponsor Amount</td><td><?= $row['sponsor_amount'] ?></td><td></td></tr>

        <tr><td rowspan="2">Guest Details</td><td>Guest Name</td><td><?= $row['guest_name'] ?></td><td></td></tr>
        <tr><td>Guest Amount</td><td><?= $row['guest_amount'] ?></td><td></td></tr>

        <tr><td rowspan="2">Status</td><td>Status</td><td><?= $row['status'] == 'A' ? 'Active' : 'Inactive' ?></td><td></td></tr>
        <tr><td>Description</td><td><?= $row['description'] ?? 'N/A' ?></td><td></td></tr>
    </tbody>
</table>
                <a href="show_proposal_form.php" class="btn btn-secondary mt-3">Back to List</a>
            </div>
        </main>
        <?php include_once("footer.php"); ?>
    </div>
</div>
