<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';

$currentUser = current_user() ?? [];
$currentRole = (string) ($currentUser['role'] ?? '');
$message = $_GET['workflow'] ?? '';
$error = $_GET['error'] ?? '';
$view = strtolower(trim((string) ($_GET['view'] ?? 'pending')));

if (!in_array($view, ['pending', 'finalized'], true)) {
    $view = 'pending';
}

$pendingCount = 0;
$finalizedCount = 0;
$rows = [];

$pendingStmt = $conn->prepare('SELECT COUNT(*) AS total FROM Event_Proposal WHERE current_reviewer_role = ?');
if ($pendingStmt) {
    $pendingStmt->bind_param('s', $currentRole);
    $pendingStmt->execute();
    $pendingResult = $pendingStmt->get_result();
    $pendingRow = $pendingResult ? $pendingResult->fetch_assoc() : null;
    $pendingCount = (int) ($pendingRow['total'] ?? 0);
    $pendingStmt->close();
}

$finalizedStmt = $conn->prepare("SELECT COUNT(DISTINCT ep.id) AS total FROM Event_Proposal ep INNER JOIN Proposal_Approval_Log pal ON pal.proposal_id = ep.id WHERE ep.approval_status = 'Final Approved' AND pal.action_role = ?");
if ($finalizedStmt) {
    $finalizedStmt->bind_param('s', $currentRole);
    $finalizedStmt->execute();
    $finalizedResult = $finalizedStmt->get_result();
    $finalizedRow = $finalizedResult ? $finalizedResult->fetch_assoc() : null;
    $finalizedCount = (int) ($finalizedRow['total'] ?? 0);
    $finalizedStmt->close();
}

if ($view === 'finalized') {
    $stmt = $conn->prepare("SELECT DISTINCT ep.* FROM Event_Proposal ep INNER JOIN Proposal_Approval_Log pal ON pal.proposal_id = ep.id WHERE ep.approval_status = 'Final Approved' AND pal.action_role = ? ORDER BY ep.last_action_at DESC, ep.id DESC");
} else {
    $stmt = $conn->prepare('SELECT * FROM Event_Proposal WHERE current_reviewer_role = ? ORDER BY last_action_at DESC, id DESC');
}

if ($stmt) {
    $stmt->bind_param('s', $currentRole);
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
}
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Permission Dashboard</h2>
                    <p class="text-muted mb-0">Review proposals as <?= h(role_label($currentRole)) ?> and switch between pending approvals and finalized events.</p>
                </div>
                <a href="show_proposal_form.php" class="btn btn-outline-secondary">All Proposals</a>
            </div>

            <?php if ($message !== ''): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="text-muted small text-uppercase">Pending List</div>
                            <div class="display-6 fw-bold"><?= $pendingCount ?></div>
                            <div class="small text-muted">Proposals currently waiting for <?= h(role_label($currentRole)) ?> review.</div>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-body">
                            <div class="text-muted small text-uppercase">Finalized Events</div>
                            <div class="display-6 fw-bold"><?= $finalizedCount ?></div>
                            <div class="small text-muted">Completed proposals already passed through this permission role.</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <form action="permission.php" method="GET" class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold">Queue View</label>
                            <select name="view" class="form-select">
                                <option value="pending" <?= $view === 'pending' ? 'selected' : '' ?>>Pending List</option>
                                <option value="finalized" <?= $view === 'finalized' ? 'selected' : '' ?>>Finalized Events</option>
                            </select>
                        </div>
                        <div class="col-md-8 d-flex gap-2">
                            <button type="submit" class="btn btn-primary">Open</button>
                            <a href="permission.php?view=pending" class="btn btn-outline-secondary">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <?php if ($rows === []): ?>
                <div class="alert alert-info">
                    <?= $view === 'finalized' ? 'No finalized event is available for this role right now.' : 'No proposal is currently waiting for your decision.' ?>
                </div>
            <?php elseif ($view === 'finalized'): ?>
                <div class="card shadow-sm border-0">
                    <div class="card-header">Finalized Events</div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped mb-0">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Type</th>
                                        <th>Department</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                        <th>Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($rows as $proposal): ?>
                                        <tr>
                                            <td><?= h($proposal['name']) ?></td>
                                            <td><?= h($proposal['event_type']) ?></td>
                                            <td><?= h($proposal['department']) ?></td>
                                            <td><?= h($proposal['date']) ?></td>
                                            <td><span class="badge text-bg-<?= h(workflow_badge_class((string) ($proposal['approval_status'] ?? ''))) ?>"><?= h((string) ($proposal['approval_status'] ?? '')) ?></span></td>
                                            <td>
                                                <div class="d-flex gap-2">
                                                    <a href="view_proposal.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-outline-primary btn-sm">View</a>
                                                    <a href="track_proposal.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-outline-dark btn-sm">Track</a>
                                                    <a href="event_banner.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-success btn-sm">Banner</a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            <?php else: ?>
                <?php foreach ($rows as $proposal): ?>
                    <div class="card shadow-sm border-0 mb-4">
                        <div class="card-body">
                            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-3">
                                <div>
                                    <h5 class="mb-1"><?= h($proposal['name']) ?></h5>
                                    <div class="text-muted small">
                                        Department: <?= h($proposal['department']) ?> |
                                        Type: <?= h($proposal['event_type']) ?> |
                                        Date: <?= h($proposal['date']) ?>
                                    </div>
                                </div>
                                <div class="d-flex gap-2">
                                    <a href="view_proposal.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-outline-primary btn-sm">View</a>
                                    <a href="track_proposal.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-outline-dark btn-sm">Track</a>
                                </div>
                            </div>
                            <div class="mb-3">
                                <span class="badge text-bg-<?= h(workflow_badge_class((string) ($proposal['approval_status'] ?? ''))) ?>"><?= h((string) ($proposal['approval_status'] ?? '')) ?></span>
                            </div>
                            <form action="process_permission.php" method="POST">
                                <input type="hidden" name="proposal_id" value="<?= (int) $proposal['id'] ?>">
                                <div class="mb-3">
                                    <label class="form-label fw-semibold">Comment</label>
                                    <textarea class="form-control" name="comment" rows="3" placeholder="Add decision note or rejection comment..."></textarea>
                                </div>
                                <div class="d-flex gap-2">
                                    <button type="submit" name="decision" value="approve" class="btn btn-success">Permission</button>
                                    <button type="submit" name="decision" value="reject" class="btn btn-danger">Reject</button>
                                </div>
                            </form>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
