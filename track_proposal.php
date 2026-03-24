<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';
$proposalId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$proposal = $proposalId > 0 ? fetch_proposal($conn, $proposalId) : null;
if (!$proposal) {
    echo "<div class='alert alert-warning m-4'>Proposal not found.</div>";
    include_once 'footer.php';
    exit;
}
$logs = fetch_proposal_logs($conn, $proposalId);
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Proposal Tracking</h2>
                    <p class="text-muted mb-0">Follow each approval, rejection, and notification for this proposal.</p>
                </div>
                <div class="d-flex gap-2"><a href="view_proposal.php?id=<?= (int) $proposalId ?>" class="btn btn-outline-secondary">View Proposal</a></div>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Event</div><div class="fs-5 fw-bold"><?= h($proposal['name']) ?></div></div></div></div>
                <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Approval Status</div><div class="fs-5 fw-bold"><span class="badge text-bg-<?= h(workflow_badge_class((string) ($proposal['approval_status'] ?? 'Draft'))) ?>"><?= h((string) ($proposal['approval_status'] ?? 'Draft')) ?></span></div></div></div></div>
                <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Current Reviewer</div><div class="fs-5 fw-bold"><?= h(role_label((string) ($proposal['current_reviewer_role'] ?? ''))) ?><?= !empty($proposal['current_reviewer_user']) ? ' (' . h($proposal['current_reviewer_user']) . ')' : '' ?></div></div></div></div>
            </div>
            <div class="card shadow-sm border-0">
                <div class="card-header">Approval Timeline</div>
                <div class="card-body">
                    <?php if ($logs === []): ?>
                        <div class="text-muted">No workflow activity found yet.</div>
                    <?php else: ?>
                        <div class="timeline d-grid gap-3">
                            <?php foreach ($logs as $log): ?>
                                <div class="border rounded p-3">
                                    <div class="d-flex flex-wrap justify-content-between gap-2 mb-2"><div class="fw-semibold"><?= h($log['action_type']) ?></div><div class="small text-muted"><?= h($log['created_at']) ?></div></div>
                                    <div class="small text-muted mb-2">Step: <?= h(role_label((string) ($log['step_role'] ?? ''))) ?> | By: <?= h((string) ($log['action_by'] ?? 'System')) ?><?= !empty($log['action_role']) ? ' (' . h(role_label((string) $log['action_role'])) . ')' : '' ?></div>
                                    <?php if (!empty($log['comment'])): ?><div class="mb-2"><strong>Comment:</strong> <?= nl2br(h((string) $log['comment'])) ?></div><?php endif; ?>
                                    <?php if (!empty($log['notification_email'])): ?><div class="small text-muted">Notification: <?= h((string) $log['notification_email']) ?><?= !empty($log['notification_status']) ? ' [' . h((string) $log['notification_status']) . ']' : '' ?></div><?php endif; ?>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
