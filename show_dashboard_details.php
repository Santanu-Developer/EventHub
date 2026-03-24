<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';

$currentUser = current_user() ?? [];
$stats = [
    'Total Proposals' => count_table_rows($conn, 'Event_Proposal'),
    'Event Types' => count_table_rows($conn, 'Event_Type'),
    'Guests' => count_table_rows($conn, 'Guest_Details'),
    'Sponsors' => count_table_rows($conn, 'Sponsor_Details'),
    'Users' => count_table_rows($conn, 'Users'),
];

$pendingCount = 0;
$finalizedCount = 0;
$eventTypes = [];

if (is_permission_role()) {
    $pendingStmt = $conn->prepare('SELECT COUNT(*) AS total FROM Event_Proposal WHERE current_reviewer_role = ?');
    if ($pendingStmt) {
        $role = (string) ($currentUser['role'] ?? '');
        $pendingStmt->bind_param('s', $role);
        $pendingStmt->execute();
        $pendingResult = $pendingStmt->get_result();
        $pendingRow = $pendingResult ? $pendingResult->fetch_assoc() : null;
        $pendingCount = (int) ($pendingRow['total'] ?? 0);
        $pendingStmt->close();
    }

    $finalizedStmt = $conn->prepare("SELECT COUNT(DISTINCT ep.id) AS total FROM Event_Proposal ep INNER JOIN Proposal_Approval_Log pal ON pal.proposal_id = ep.id WHERE ep.approval_status = 'Final Approved' AND pal.action_role = ?");
    if ($finalizedStmt) {
        $role = (string) ($currentUser['role'] ?? '');
        $finalizedStmt->bind_param('s', $role);
        $finalizedStmt->execute();
        $finalizedResult = $finalizedStmt->get_result();
        $finalizedRow = $finalizedResult ? $finalizedResult->fetch_assoc() : null;
        $finalizedCount = (int) ($finalizedRow['total'] ?? 0);
        $finalizedStmt->close();
    }
}

$eventTypeResult = $conn->query("SELECT DISTINCT Event_Type AS event_type FROM Event_Type WHERE Event_Type IS NOT NULL AND Event_Type <> '' UNION SELECT DISTINCT event_type FROM Event_Proposal WHERE event_type IS NOT NULL AND event_type <> '' ORDER BY event_type ASC");
if ($eventTypeResult instanceof mysqli_result) {
    while ($typeRow = $eventTypeResult->fetch_assoc()) {
        $typeName = trim((string) ($typeRow['event_type'] ?? ''));
        if ($typeName !== '') {
            $eventTypes[] = $typeName;
        }
    }
}
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Dashboard</h2>
                    <p class="text-muted mb-0">Welcome, <?= h((string) ($currentUser['username'] ?? 'User')) ?>. Manage proposals or review permissions based on your role.</p>
                </div>
                <?php if (is_editor_role()): ?>
                    <a href="proposal_form.php" class="btn btn-primary">Create New Proposal</a>
                <?php elseif (is_permission_role()): ?>
                    <a href="permission.php" class="btn btn-primary">Open Permission Queue</a>
                <?php else: ?>
                    <a href="show_proposal_form.php" class="btn btn-primary">View Proposals</a>
                <?php endif; ?>
            </div>

            <div class="row g-3">
                <?php foreach ($stats as $label => $value): ?>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase"><?= h($label) ?></div>
                                <div class="display-6 fw-bold"><?= (int) $value ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
                <?php if (is_permission_role()): ?>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase">Pending For <?= h(role_label((string) ($currentUser['role'] ?? ''))) ?></div>
                                <div class="display-6 fw-bold"><?= $pendingCount ?></div>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-body">
                                <div class="text-muted small text-uppercase">Finalized Events</div>
                                <div class="display-6 fw-bold"><?= $finalizedCount ?></div>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-header">Quick Actions</div>
                <div class="card-body d-flex flex-wrap gap-2">
                    <a href="show_proposal_form.php" class="btn btn-outline-primary">Proposal List</a>
                    <?php if (is_editor_role()): ?>
                        <a href="proposal_form.php" class="btn btn-outline-secondary">Create Proposal</a>
                        <a href="add_user_details.php" class="btn btn-outline-secondary">Manage Users</a>
                    <?php endif; ?>
                    <?php if (is_permission_role()): ?>
                        <a href="permission.php?view=pending" class="btn btn-outline-secondary">Pending Queue</a>
                        <a href="permission.php?view=finalized" class="btn btn-outline-secondary">Finalized Events</a>
                    <?php endif; ?>
                    <a href="profile.php" class="btn btn-outline-secondary">My Profile</a>
                    <a href="settings.php" class="btn btn-outline-secondary">Settings</a>
                </div>
            </div>

            <div class="card shadow-sm mt-4">
                <div class="card-header">Event Search</div>
                <div class="card-body">
                    <form action="show_proposal_form.php" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Search By Date</label>
                            <input type="date" class="form-control" name="filter_date">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Search By Event Name</label>
                            <input type="text" class="form-control" name="filter_name" placeholder="Enter event name">
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Search By Event Type</label>
                            <select class="form-select" name="filter_type">
                                <option value="">All Event Types</option>
                                <?php foreach ($eventTypes as $typeName): ?>
                                    <option value="<?= h($typeName) ?>"><?= h($typeName) ?></option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <div class="col-12 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Search Events</button>
                            <a href="show_proposal_form.php" class="btn btn-outline-secondary">Open Full Event List</a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
