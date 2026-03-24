<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';
$proposalId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$proposal = $proposalId > 0 ? fetch_proposal($conn, $proposalId) : null;
if (!$proposal) { echo "<div class='alert alert-warning m-4'>Invalid request or proposal not found.</div>"; include_once 'footer.php'; exit; }
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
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
    $updatedBy = (string) ((current_user() ?? [])['username'] ?? '');
    $stmt = $conn->prepare('UPDATE Event_Proposal SET name = ?, event_type = ?, department = ?, year = ?, session = ?, date = ?, time = ?, duration = ?, capacity = ?, participation_type = ?, location_type = ?, incampus_type = ?, room = ?, ground = ?, offcampus_location = ?, sponsor_name = ?, sponsor_amount = ?, guest_name = ?, guest_amount = ?, description = ?, status = ?, updated_by = ?, last_action_at = NOW() WHERE id = ?');
    if ($stmt) {
        $stmt->bind_param('ssssssssssssssssssssssi', $name, $eventType, $department, $year, $session, $date, $time, $duration, $capacity, $participationType, $locationType, $incampusType, $room, $ground, $offcampusLocation, $sponsorName, $sponsorAmount, $guestName, $guestAmount, $description, $status, $updatedBy, $proposalId);
        $stmt->execute();
        $stmt->close();
        log_approval_action($conn, $proposalId, null, 'Edited by Admin/Coordinator', $updatedBy, (string) ((current_user() ?? [])['role'] ?? ''), 'Proposal details updated.');
        header('Location: view_proposal.php?id=' . $proposalId . '&workflow=' . urlencode('Proposal updated successfully.'));
        exit;
    }
}
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div><h2 class="mb-1">Edit Event Proposal</h2><p class="text-muted mb-0">Update the proposal and send it back to the approval queue when ready.</p></div>
                    <div class="d-flex gap-2"><a href="track_proposal.php?id=<?= (int) $proposalId ?>" class="btn btn-outline-dark">Track</a><a href="view_proposal.php?id=<?= (int) $proposalId ?>" class="btn btn-outline-secondary">Cancel</a></div>
                </div>
                <form method="POST" class="card shadow-sm p-4">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Event Name</label><input type="text" class="form-control" name="name" value="<?= h($proposal['name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Event Type</label><input type="text" class="form-control" name="event_type" value="<?= h($proposal['event_type']) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Department</label><input type="text" class="form-control" name="department" value="<?= h($proposal['department']) ?>"></div>
                        <div class="col-md-3"><label class="form-label">Year</label><input type="text" class="form-control" name="year" value="<?= h($proposal['year']) ?>"></div>
                        <div class="col-md-3"><label class="form-label">Session</label><input type="text" class="form-control" name="session" value="<?= h($proposal['session']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Date</label><input type="date" class="form-control" name="date" value="<?= h($proposal['date']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Time</label><input type="time" class="form-control" name="time" value="<?= h($proposal['time']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Duration</label><input type="text" class="form-control" name="duration" value="<?= h($proposal['duration']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Capacity</label><input type="number" class="form-control" name="capacity" value="<?= h($proposal['capacity']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Participation Type</label><input type="text" class="form-control" name="participation_type" value="<?= h($proposal['participation_type']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Location Type</label><select name="location_type" class="form-select"><option value="incampus" <?= $proposal['location_type'] === 'incampus' ? 'selected' : '' ?>>Incampus</option><option value="offcampus" <?= $proposal['location_type'] === 'offcampus' ? 'selected' : '' ?>>Offcampus</option></select></div>
                        <div class="col-md-4"><label class="form-label">Incampus Type</label><input type="text" class="form-control" name="incampus_type" value="<?= h($proposal['incampus_type']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Room</label><input type="text" class="form-control" name="room" value="<?= h($proposal['room']) ?>"></div>
                        <div class="col-md-4"><label class="form-label">Ground</label><input type="text" class="form-control" name="ground" value="<?= h($proposal['ground']) ?>"></div>
                        <div class="col-12"><label class="form-label">Offcampus Location</label><input type="text" class="form-control" name="offcampus_location" value="<?= h($proposal['offcampus_location']) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Sponsor Name</label><input type="text" class="form-control" name="sponsor_name" value="<?= h($proposal['sponsor_name']) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Sponsor Amount</label><input type="text" class="form-control" name="sponsor_amount" value="<?= h($proposal['sponsor_amount']) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Guest Name</label><input type="text" class="form-control" name="guest_name" value="<?= h($proposal['guest_name']) ?>"></div>
                        <div class="col-md-6"><label class="form-label">Guest Amount</label><input type="text" class="form-control" name="guest_amount" value="<?= h($proposal['guest_amount']) ?>"></div>
                        <div class="col-md-8"><label class="form-label">Description</label><textarea class="form-control" name="description" rows="4"><?= h($proposal['description']) ?></textarea></div>
                        <div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status"><option value="Active" <?= $proposal['status'] === 'Active' ? 'selected' : '' ?>>Active</option><option value="Inactive" <?= $proposal['status'] === 'Inactive' ? 'selected' : '' ?>>Inactive</option></select></div>
                    </div>
                    <div class="mt-4 d-flex gap-2"><button type="submit" class="btn btn-primary">Update Proposal</button><?php if (next_reviewer_role($proposal) !== null): ?><a href="proposal_dispatch.php?id=<?= (int) $proposalId ?>" class="btn btn-outline-primary">Send Next Step</a><?php endif; ?></div>
                </form>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
