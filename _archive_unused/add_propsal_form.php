<?php
include 'db.php';

// Convert arrays to comma-separated strings
$eligible_years = isset($_POST['year']) ? implode(",", $_POST['year']) : '';  
$eligible_courses = isset($_POST['course']) ? implode(",", $_POST['course']) : ''; 
$eligible_departments = isset($_POST['departement']) ? implode(",", $_POST['departement']) : '';  

$eventType = $_POST['eventType'];
$dept = $_POST['dept'];
$year = intval($_POST['year']); 
$session = $_POST['session'];
$time = $_POST['time'];
$date = $_POST['date'];
$duration = $_POST['duration'];
$name = $_POST['name'];
$capacity = $_POST['capacity'];
$groupType = $_POST['groupType'];
$participants = isset($_POST['participants']) && $_POST['participants'] !== '' ? intval($_POST['participants']) : 0;
$location = $_POST['location'];

$incampus_type = isset($_POST['incampusType']) && $location === 'incampus' ? $_POST['incampusType'] : null;
$room = $location === 'incampus' && $incampus_type === 'room' ? $_POST['room'] : null;
$ground = $location === 'incampus' && $incampus_type === 'ground' ? $_POST['ground'] : null;
$offcampus_location = $location === 'offcampus' ? $_POST['offcampusLocation'] : null;

$sponsor_name = $_POST['sponsor'];
$sponsor_amount = $_POST['sponsorAmount'];
$guest_name = $_POST['guest'];
$guest_amount = $_POST['guestAmount'];

// Prepare values safely
$incampus_type_val = $incampus_type ? "'$incampus_type'" : "NULL";
$room_val = $room ? "'$room'" : "NULL";
$ground_val = $ground ? "'$ground'" : "NULL";
$offcampus_val = $offcampus_location ? "'$offcampus_location'" : "NULL";

$sql = "INSERT INTO Event_Proposal (
    event_type, department, year, session, time, date, duration, name,
    eligible_years, eligible_courses, eligible_departments,
    capacity, participation_type, participants,
    location_type, incampus_type, room, ground, offcampus_location, sponsor_name, sponsor_amount, guest_name, guest_amount
) VALUES (
    '$eventType', '$dept', '$year', '$session', '$time', '$date', '$duration', '$name',
    '$eligible_years', '$eligible_courses', '$eligible_departments',
    '$capacity', '$groupType', '$participants',
    '$location', $incampus_type_val, $room_val, $ground_val, $offcampus_val,
    '$sponsor_name', '$sponsor_amount', '$guest_name', '$guest_amount'
)";

if (mysqli_query($conn, $sql)) {
    echo "Event proposal submitted successfully!";
} else {
    echo "Error: " . mysqli_error($conn);
}

if (mysqli_query($conn, $sql)) {
    $last_id = mysqli_insert_id($conn);
    header("Location: show_proposal.php?id=$last_id");
    exit();
}
?>
