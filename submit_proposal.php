<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: proposal_form.php');
    exit();
}

$currentUser = current_user() ?? [];
$createdBy = (string) ($currentUser['username'] ?? '');
$currentReviewerRole = null;
$currentReviewerUser = null;
$eventType = request_value('eventType');
$department = request_value('dept');
$eventYear = (int) request_value('eventYear', '0');
$session = request_value('session');
$time = request_value('time');
$date = request_value('date');
$duration = request_value('duration');
$name = request_value('name');
$eligibleYears = normalize_list('year');
$eligibleCourses = normalize_list('course');
$eligibleDepartments = normalize_list('departement');
$capacity = (int) request_value('capacity', '0');
$participationType = request_value('groupType');
$participants = request_value('participants') === '' ? 0 : (int) request_value('participants', '0');
$locationType = request_value('location');
$incampusType = $locationType === 'incampus' ? nullable_value('incampusType') : null;
$room = $locationType === 'incampus' && $incampusType === 'room' ? nullable_value('room') : null;
$ground = $locationType === 'incampus' && $incampusType === 'ground' ? nullable_value('ground') : null;
$offcampusLocation = $locationType === 'offcampus' ? nullable_value('offcampusLocation') : null;
$sponsorName = request_value('sponsor');
$sponsorAmount = request_value('sponsorAmount');
$guestName = request_value('guest');
$guestAmount = request_value('guestAmount');
$description = request_value('description');
$status = request_value('status', 'Active');
$approvalStatus = 'Draft';
$requiredValues = [$eventType, $department, $session, $time, $date, $duration, $name, $participationType, $locationType];

if ($eventYear <= 0 || in_array('', $requiredValues, true)) {
    die('Please fill in all required fields before submitting the proposal.');
}

$sql = 'INSERT INTO Event_Proposal (
    event_type, department, year, session, time, date, duration, name,
    eligible_years, eligible_courses, eligible_departments, capacity, participation_type, participants,
    location_type, incampus_type, room, ground, offcampus_location,
    sponsor_name, sponsor_amount, guest_name, guest_amount, description, status,
    created_by, updated_by, approval_status, current_reviewer_role, current_reviewer_user, last_action_at
) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())';

$stmt = $conn->prepare($sql);
if (!$stmt) {
    die('Failed to prepare proposal insert: ' . $conn->error);
}

$stmt->bind_param(
    'ssissssssssissssssssssssssssss',
    $eventType,
    $department,
    $eventYear,
    $session,
    $time,
    $date,
    $duration,
    $name,
    $eligibleYears,
    $eligibleCourses,
    $eligibleDepartments,
    $capacity,
    $participationType,
    $participants,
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
    $createdBy,
    $createdBy,
    $approvalStatus,
    $currentReviewerRole,
    $currentReviewerUser
);

$stmt->execute();
if ($stmt->errno) {
    die('Failed to save proposal: ' . $stmt->error);
}

$lastId = $stmt->insert_id;
$stmt->close();

log_approval_action($conn, $lastId, null, 'Created', $createdBy, (string) ($currentUser['role'] ?? ''), 'Proposal created and saved as draft.');
header('Location: show_proposal.php?id=' . $lastId);
exit();
?>
