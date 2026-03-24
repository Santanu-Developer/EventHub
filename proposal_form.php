<?php
include 'db.php';
require_once 'helpers.php';
include_once 'header.php';

function fetch_options(mysqli $conn, string $sql, string $column): array
{
    $options = [];
    $result = $conn->query($sql);
    if ($result) {
        while ($row = $result->fetch_assoc()) {
            $options[] = $row[$column];
        }
    }
    return $options;
}

$eventTypes = fetch_options($conn, 'SELECT Event_Type FROM Event_Type WHERE Status = "Active" ORDER BY Event_Type', 'Event_Type');
$departments = fetch_options($conn, 'SELECT Department FROM Department ORDER BY Department', 'Department');
$courses = fetch_options($conn, 'SELECT Course_Name FROM Courses WHERE Status = "Active" ORDER BY Course_Name', 'Course_Name');
$rooms = fetch_options($conn, 'SELECT Room_No FROM Room ORDER BY Room_No', 'Room_No');
$grounds = fetch_options($conn, 'SELECT Ground_Name FROM Ground WHERE Status = "Active" ORDER BY Ground_Name', 'Ground_Name');
$sponsors = $conn->query('SELECT Sponsor_Name, Sponsor_Amount FROM Sponsor_Amount ORDER BY Sponsor_Name');
$guests = $conn->query('SELECT Guest_Name, Payment FROM Guest_Payment ORDER BY Guest_Name');
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container py-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h2 class="mb-1">Create Event Proposal</h2>
                        <p class="text-muted mb-0">Save the proposal as a draft first, then send it to HOD or Dean from the proposal list.</p>
                    </div>
                    <a href="show_proposal_form.php" class="btn btn-outline-secondary">Back To Proposal List</a>
                </div>
                <form action="submit_proposal.php" method="POST" class="card shadow-sm p-4">
                    <div class="row g-4">
                        <div class="col-12"><h5>Event Details</h5></div>
                        <div class="col-md-6"><label for="eventType" class="form-label">Event Type</label><select class="form-select" id="eventType" name="eventType" required><option value="">Select Event Type</option><?php foreach ($eventTypes as $eventType): ?><option value="<?= h($eventType) ?>"><?= h($eventType) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-6"><label for="dept" class="form-label">Organization Department</label><select class="form-select" id="dept" name="dept" required><option value="">Select Department</option><?php foreach ($departments as $department): ?><option value="<?= h($department) ?>"><?= h($department) ?></option><?php endforeach; ?></select></div>
                        <div class="col-12"><label for="name" class="form-label">Event Name</label><input type="text" id="name" class="form-control" name="name" required></div>
                        <div class="col-12"><h5>Event Schedule</h5></div>
                        <div class="col-md-3"><label for="eventYear" class="form-label">Event Year</label><select class="form-select" id="eventYear" name="eventYear" required><option value="">Select Year</option><?php $currentYear = (int) date('Y'); ?><?php for ($i = 0; $i < 10; $i++): ?><option value="<?= $currentYear + $i ?>"><?= $currentYear + $i ?></option><?php endfor; ?></select></div>
                        <div class="col-md-3"><label for="session" class="form-label">Event Session</label><select class="form-select" id="session" name="session" required><option value="">Select Session</option><option value="odd">Odd</option><option value="even">Even</option></select></div>
                        <div class="col-md-3"><label for="date" class="form-label">Event Date</label><input type="date" id="date" name="date" class="form-control" required></div>
                        <div class="col-md-3"><label for="time" class="form-label">Event Time</label><input type="time" id="time" name="time" class="form-control" required></div>
                        <div class="col-md-4"><label for="duration" class="form-label">Event Duration</label><input type="text" id="duration" name="duration" class="form-control" placeholder="e.g. 2 hours" required></div>
                        <div class="col-12"><h5>Eligibility</h5></div>
                        <div class="col-md-4"><label for="eligibleYears" class="form-label">Years</label><select id="eligibleYears" class="form-select" name="year[]" multiple size="4" required><option value="1st">1st Year</option><option value="2nd">2nd Year</option><option value="3rd">3rd Year</option><option value="4th">Final Year</option></select></div>
                        <div class="col-md-4"><label for="eligibleCourses" class="form-label">Courses</label><select id="eligibleCourses" class="form-select" name="course[]" multiple size="4"><?php foreach ($courses as $course): ?><option value="<?= h($course) ?>"><?= h($course) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4"><label for="eligibleDepartments" class="form-label">Departments</label><select id="eligibleDepartments" class="form-select" name="departement[]" multiple size="4"><?php foreach ($departments as $department): ?><option value="<?= h($department) ?>"><?= h($department) ?></option><?php endforeach; ?></select></div>
                        <div class="col-12"><h5>Participation Details</h5></div>
                        <div class="col-md-4"><label for="groupType" class="form-label">Participation Type</label><select class="form-select" id="groupType" name="groupType" required><option value="">Select Type</option><option value="single">Single</option><option value="group">Group</option></select></div>
                        <div class="col-md-4"><label for="capacity" class="form-label">Participants Capacity</label><input type="number" id="capacity" class="form-control" name="capacity" min="1" required></div>
                        <div class="col-md-4" id="participantsDiv" hidden><label for="participants" class="form-label">Number In Each Group</label><input type="number" id="participants" class="form-control" name="participants" min="1"></div>
                        <div class="col-12"><h5>Event Location</h5></div>
                        <div class="col-md-4"><label for="location" class="form-label">Event Location</label><select class="form-select" id="location" name="location" required><option value="">Select Location</option><option value="incampus">In Campus</option><option value="offcampus">Off Campus</option></select></div>
                        <div class="col-md-4" id="incampusOptions" hidden><label for="incampusType" class="form-label">In-Campus Type</label><select class="form-select" id="incampusType" name="incampusType"><option value="">Select Option</option><option value="room">Room</option><option value="ground">Ground</option></select></div>
                        <div class="col-md-4" id="roomSelect" hidden><label for="room" class="form-label">Room</label><select class="form-select" id="room" name="room"><option value="">Select Room</option><?php foreach ($rooms as $room): ?><option value="<?= h($room) ?>"><?= h($room) ?></option><?php endforeach; ?></select></div>
                        <div class="col-md-4" id="groundSelect" hidden><label for="ground" class="form-label">Ground</label><select class="form-select" id="ground" name="ground"><option value="">Select Ground</option><?php foreach ($grounds as $ground): ?><option value="<?= h($ground) ?>"><?= h($ground) ?></option><?php endforeach; ?></select></div>
                        <div class="col-12" id="offcampusInput" hidden><label for="offcampusLocation" class="form-label">Off-campus Location</label><input type="text" class="form-control" id="offcampusLocation" name="offcampusLocation"></div>
                        <div class="col-12"><h5>Sponsor Details</h5></div>
                        <div class="col-md-6"><label for="sponsor" class="form-label">Sponsor Name</label><select class="form-select" id="sponsor" name="sponsor"><option value="">Select Sponsor</option><?php if ($sponsors instanceof mysqli_result): ?><?php while ($sponsor = $sponsors->fetch_assoc()): ?><option value="<?= h($sponsor['Sponsor_Name']) ?>" data-amount="<?= h($sponsor['Sponsor_Amount']) ?>"><?= h($sponsor['Sponsor_Name']) ?></option><?php endwhile; ?><?php endif; ?></select></div>
                        <div class="col-md-6"><label for="sponsorAmount" class="form-label">Sponsor Amount</label><input type="text" class="form-control" id="sponsorAmount" name="sponsorAmount" readonly></div>
                        <div class="col-12"><h5>Guest Details</h5></div>
                        <div class="col-md-6"><label for="guest" class="form-label">Guest Name</label><select class="form-select" id="guest" name="guest"><option value="">Select Guest</option><?php if ($guests instanceof mysqli_result): ?><?php while ($guest = $guests->fetch_assoc()): ?><option value="<?= h($guest['Guest_Name']) ?>" data-amount="<?= h($guest['Payment']) ?>"><?= h($guest['Guest_Name']) ?></option><?php endwhile; ?><?php endif; ?></select></div>
                        <div class="col-md-6"><label for="guestAmount" class="form-label">Guest Amount</label><input type="text" class="form-control" id="guestAmount" name="guestAmount" readonly></div>
                        <div class="col-12"><label for="description" class="form-label">Event Description</label><textarea id="description" name="description" rows="4" class="form-control" placeholder="Describe objectives, schedule, and requirements..."></textarea></div>
                    </div>
                    <input type="hidden" name="status" value="Active">
                    <div class="d-flex justify-content-end gap-2 mt-4"><button type="reset" class="btn btn-secondary">Reset</button><a href="show_proposal_form.php" class="btn btn-outline-secondary">Cancel</a><button type="submit" class="btn btn-primary">Save Draft</button></div>
                </form>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
<script>
const locationSelect = document.getElementById('location');
const incampusOptions = document.getElementById('incampusOptions');
const incampusType = document.getElementById('incampusType');
const roomSelect = document.getElementById('roomSelect');
const groundSelect = document.getElementById('groundSelect');
const offcampusInput = document.getElementById('offcampusInput');
const offcampusLocation = document.getElementById('offcampusLocation');
const roomInput = document.getElementById('room');
const groundInput = document.getElementById('ground');
const groupType = document.getElementById('groupType');
const participantsDiv = document.getElementById('participantsDiv');
const participantsInput = document.getElementById('participants');
const sponsorSelect = document.getElementById('sponsor');
const sponsorAmount = document.getElementById('sponsorAmount');
const guestSelect = document.getElementById('guest');
const guestAmount = document.getElementById('guestAmount');
function updateLocationFields() { const isInCampus = locationSelect.value === 'incampus'; const isOffCampus = locationSelect.value === 'offcampus'; incampusOptions.hidden = !isInCampus; offcampusInput.hidden = !isOffCampus; if (!isInCampus) { incampusType.value = ''; roomSelect.hidden = true; groundSelect.hidden = true; roomInput.value = ''; groundInput.value = ''; } if (!isOffCampus) { offcampusLocation.value = ''; } }
function updateCampusTypeFields() { roomSelect.hidden = incampusType.value !== 'room'; groundSelect.hidden = incampusType.value !== 'ground'; if (incampusType.value !== 'room') { roomInput.value = ''; } if (incampusType.value !== 'ground') { groundInput.value = ''; } }
function updateParticipantFields() { const isGroup = groupType.value === 'group'; participantsDiv.hidden = !isGroup; participantsInput.required = isGroup; if (!isGroup) { participantsInput.value = ''; } }
function populateAmount(select, targetInput) { const selected = select.options[select.selectedIndex]; targetInput.value = selected ? selected.getAttribute('data-amount') || '' : ''; }
locationSelect.addEventListener('change', updateLocationFields); incampusType.addEventListener('change', updateCampusTypeFields); groupType.addEventListener('change', updateParticipantFields); sponsorSelect.addEventListener('change', () => populateAmount(sponsorSelect, sponsorAmount)); guestSelect.addEventListener('change', () => populateAmount(guestSelect, guestAmount)); updateLocationFields(); updateCampusTypeFields(); updateParticipantFields();
</script>
