<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';
$proposalId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$proposal = $proposalId > 0 ? fetch_proposal($conn, $proposalId) : null;
if (!$proposal) {
    echo "<div class='alert alert-warning m-4'>Invalid request or proposal not found.</div>";
    include_once 'footer.php';
    exit;
}
$workflowMessage = $_GET['workflow'] ?? '';
$errorMessage = $_GET['error'] ?? '';
$approvalLogs = fetch_proposal_logs($conn, $proposalId);
$nextRole = next_reviewer_role($proposal);
$hasBanner = proposal_is_final_approved($proposal);
$bannerCopy = proposal_banner_copy($proposal);
$canEditProposal = is_editor_role();
$canAddRemarks = is_editor_role();
$sections = [
    'Event Details' => ['Event ID' => $proposal['id'], 'Event Type' => $proposal['event_type'], 'Department' => $proposal['department'], 'Event Name' => $proposal['name']],
    'Event Schedule' => ['Year' => $proposal['year'], 'Session' => $proposal['session'], 'Date' => $proposal['date'], 'Time' => $proposal['time'], 'Duration' => $proposal['duration']],
    'Eligibility' => ['Eligible Years' => $proposal['eligible_years'], 'Eligible Courses' => $proposal['eligible_courses'], 'Eligible Departments' => $proposal['eligible_departments']],
    'Participation Details' => ['Participation Type' => $proposal['participation_type'], 'Capacity' => $proposal['capacity'], 'Participants per Group' => $proposal['participants']],
    'Location Details' => $proposal['location_type'] === 'incampus' ? ['Location Type' => $proposal['location_type'], 'In-campus Type' => $proposal['incampus_type'], 'Room' => $proposal['room'], 'Ground' => $proposal['ground']] : ['Location Type' => $proposal['location_type'], 'Off-campus Location' => $proposal['offcampus_location']],
    'Sponsor Details' => ['Sponsor Name' => $proposal['sponsor_name'], 'Sponsor Amount' => $proposal['sponsor_amount']],
    'Guest Details' => ['Guest Name' => $proposal['guest_name'], 'Guest Amount' => $proposal['guest_amount']],
    'Workflow' => ['Approval Status' => $proposal['approval_status'] ?? 'Draft', 'Current Reviewer Role' => role_label((string) ($proposal['current_reviewer_role'] ?? '')), 'Current Reviewer User' => $proposal['current_reviewer_user'], 'Created By' => $proposal['created_by'], 'Last Updated By' => $proposal['updated_by']],
    'Additional Details' => ['Description' => $proposal['description'], 'Status' => $proposal['status']],
];
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Event Proposal Details</h2>
                    <div class="text-muted">Proposal ID: <?= h($proposal['id']) ?></div>
                </div>
                <div class="d-flex gap-2 flex-wrap">
                    <a href="show_proposal_form.php" class="btn btn-outline-secondary">Proposal List</a>
                    <a href="track_proposal.php?id=<?= (int) $proposalId ?>" class="btn btn-outline-dark">Track</a>
                    <?php if ($hasBanner): ?><a href="event_banner.php?id=<?= (int) $proposalId ?>" class="btn btn-success">View Banner</a><?php endif; ?>
                    <?php if ($canEditProposal): ?><a href="edit_proposal.php?id=<?= (int) $proposalId ?>" class="btn btn-warning">Edit</a><?php endif; ?>
                    <?php if ($canEditProposal && $nextRole !== null): ?><a href="proposal_dispatch.php?id=<?= (int) $proposalId ?>" class="btn btn-primary">Send To <?= h(role_label($nextRole)) ?></a><?php endif; ?>
                </div>
            </div>
            <?php if ($workflowMessage !== ''): ?><div class="alert alert-success"><?= h($workflowMessage) ?></div><?php endif; ?>
            <?php if ($errorMessage !== ''): ?><div class="alert alert-danger"><?= h($errorMessage) ?></div><?php endif; ?>
            <?php if ($hasBanner): ?>
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div>
                            <div class="text-muted small text-uppercase">Auto Banner Ready</div>
                            <div class="fw-semibold"><?= h($bannerCopy['headline']) ?></div>
                            <div class="text-muted"><?= h($bannerCopy['tagline']) ?></div>
                        </div>
                        <a href="event_banner.php?id=<?= (int) $proposalId ?>" class="btn btn-success"><i class="fas fa-image me-2"></i>Open Final Banner</a>
                    </div>
                </div>
            <?php endif; ?>
            <div class="row g-3 mb-4">
                <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Approval Status</div><div class="fs-5 fw-bold"><span class="badge text-bg-<?= h(workflow_badge_class((string) ($proposal['approval_status'] ?? 'Draft'))) ?>"><?= h((string) ($proposal['approval_status'] ?? 'Draft')) ?></span></div></div></div></div>
                <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Current Reviewer</div><div class="fs-5 fw-bold"><?= h(role_label((string) ($proposal['current_reviewer_role'] ?? ''))) ?></div><div class="small text-muted"><?= h((string) ($proposal['current_reviewer_user'] ?? '')) ?></div></div></div></div>
                <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Created By</div><div class="fs-5 fw-bold"><?= h((string) ($proposal['created_by'] ?? '')) ?></div></div></div></div>
            </div>
            <div class="card shadow-sm p-4 mb-4">
                <table class="table table-bordered align-middle">
                    <thead>
                        <tr><th class="w-25">Field</th><th>Value</th><th class="w-25">Remarks</th><th class="w-10">View</th></tr>
                    </thead>
                    <tbody>
                        <?php foreach ($sections as $sectionName => $fields): ?>
                            <tr class="table-primary"><th colspan="4"><?= h($sectionName) ?></th></tr>
                            <?php foreach ($fields as $fieldLabel => $fieldValue): ?>
                                <tr>
                                    <th><?= h($fieldLabel) ?></th>
                                    <td><?= nl2br(h($fieldValue)) ?></td>
                                    <td>
                                        <?php if ($canAddRemarks): ?>
                                            <div class="d-flex gap-2">
                                                <textarea class="form-control proposal-remark" rows="1" placeholder="Add Remark..."></textarea>
                                                <button class="btn btn-sm btn-success btn-save" type="button" onclick="saveRemark(<?= (int) $proposal['id'] ?>, this)"><i class="fas fa-save"></i></button>
                                            </div>
                                        <?php else: ?>
                                            <div class="text-muted small">Only Admin and Coordinator can add field remarks.</div>
                                        <?php endif; ?>
                                    </td>
                                    <td><button class="btn btn-info btn-sm" type="button" onclick="viewRemarks(<?= (int) $proposal['id'] ?>)"><i class="fas fa-eye"></i></button></td>
                                </tr>
                            <?php endforeach; ?>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-header">Recent Approval Notes</div>
                <div class="card-body">
                    <?php if ($approvalLogs === []): ?>
                        <div class="text-muted">No approval notes yet.</div>
                    <?php else: ?>
                        <?php foreach (array_reverse($approvalLogs) as $log): ?>
                            <div class="border-bottom py-2">
                                <div class="fw-semibold"><?= h($log['action_type']) ?></div>
                                <div class="small text-muted"><?= h($log['created_at']) ?><?= !empty($log['action_by']) ? ' | ' . h((string) $log['action_by']) : '' ?></div>
                                <?php if (!empty($log['comment'])): ?><div><?= nl2br(h((string) $log['comment'])) ?></div><?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
<div class="offcanvas offcanvas-end" tabindex="-1" id="remarksOffcanvas" aria-labelledby="remarksOffcanvasLabel">
    <div class="offcanvas-header bg-primary text-white"><h5 class="offcanvas-title" id="remarksOffcanvasLabel">Remarks</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Close"></button></div>
    <div class="offcanvas-body" id="remarksBody"></div>
</div>
<script>
function saveRemark(eventId, button) { const row = button.closest('tr'); const textarea = row.querySelector('.proposal-remark'); const fieldName = row.querySelector('th')?.textContent?.trim() || 'General'; const remark = textarea.value.trim(); if (!remark) { alert('Please enter a remark.'); return; } const xhr = new XMLHttpRequest(); xhr.open('POST', 'save_remark.php', true); xhr.setRequestHeader('Content-Type', 'application/x-www-form-urlencoded'); xhr.onload = function () { if (xhr.status === 200) { alert(xhr.responseText); textarea.value = ''; } else { alert(xhr.responseText || 'Error saving remark.'); } }; xhr.send('event_id=' + encodeURIComponent(eventId) + '&field_name=' + encodeURIComponent(fieldName) + '&remark=' + encodeURIComponent(remark)); }
function viewRemarks(eventId) { const xhr = new XMLHttpRequest(); xhr.open('GET', 'view_remarks.php?event_id=' + encodeURIComponent(eventId), true); xhr.onload = function () { if (xhr.status === 200) { document.getElementById('remarksBody').innerHTML = xhr.responseText; const offcanvas = new bootstrap.Offcanvas(document.getElementById('remarksOffcanvas')); offcanvas.show(); } else { alert('Failed to load remarks.'); } }; xhr.send(); }
</script>
