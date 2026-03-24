<?php
include 'db.php';
require_once 'helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    echo 'Invalid request.';
    exit;
}

$proposalId = isset($_POST['id']) ? (int) $_POST['id'] : 0;

if ($proposalId <= 0) {
    echo 'Invalid proposal id.';
    exit;
}

$name = request_value('name');
$eventType = request_value('event_type');
$department = request_value('department');
$year = request_value('year');
$session = request_value('session');
$date = request_value('date');
$time = request_value('time');
$duration = request_value('duration');
$capacity = request_value('capacity');
$participationType = request_value('participation_type');
$locationType = request_value('location_type');
$incampusType = nullable_value('incampus_type');
$room = nullable_value('room');
$ground = nullable_value('ground');
$offcampusLocation = nullable_value('offcampus_location');
$sponsorName = request_value('sponsor_name');
$sponsorAmount = request_value('sponsor_amount');
$guestName = request_value('guest_name');
$guestAmount = request_value('guest_amount');
$description = request_value('description');
$status = request_value('status', 'Active');

$stmt = $conn->prepare(
    'UPDATE Event_Proposal SET
        name = ?,
        event_type = ?,
        department = ?,
        year = ?,
        session = ?,
        date = ?,
        time = ?,
        duration = ?,
        capacity = ?,
        participation_type = ?,
        location_type = ?,
        incampus_type = ?,
        room = ?,
        ground = ?,
        offcampus_location = ?,
        sponsor_name = ?,
        sponsor_amount = ?,
        guest_name = ?,
        guest_amount = ?,
        description = ?,
        status = ?
    WHERE id = ?'
);

if (!$stmt) {
    echo 'Failed to prepare the update statement.';
    exit;
}

$stmt->bind_param(
    'sssssssssssssssssssssi',
    $name,
    $eventType,
    $department,
    $year,
    $session,
    $date,
    $time,
    $duration,
    $capacity,
    $participationType,
    $locationType,
    $incampusType,
    $room,
    $ground,
    $offcampusLocation,
    $sponsorName,
    $sponsorAmount,
    $guestName,
    $guestAmount,
    $description,
    $status,
    $proposalId
);

if (!$stmt->execute()) {
    echo 'Update failed: ' . $stmt->error;
    $stmt->close();
    exit;
}

$stmt->close();

header('Location: view_proposal.php?id=' . $proposalId);
exit;
?>
