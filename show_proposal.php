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
$nextRole = next_reviewer_role($proposal);
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container py-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h2 class="mb-1">Event Proposal Saved</h2>
                        <p class="text-muted mb-0">Proposal ID #<?= (int) $proposal['id'] ?> is now stored in the portal.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="show_proposal_form.php" class="btn btn-outline-secondary">Proposal List</a>
                        <a href="track_proposal.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-outline-dark">Track</a>
                        <?php if (is_editor_role() && $nextRole !== null): ?><a href="proposal_dispatch.php?id=<?= (int) $proposal['id'] ?>" class="btn btn-primary">Send To <?= h(role_label($nextRole)) ?></a><?php endif; ?>
                    </div>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Event Name</div><div class="fs-5 fw-bold"><?= h($proposal['name']) ?></div></div></div></div>
                    <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Approval Status</div><div class="fs-5 fw-bold"><span class="badge text-bg-<?= h(workflow_badge_class((string) ($proposal['approval_status'] ?? 'Draft'))) ?>"><?= h((string) ($proposal['approval_status'] ?? 'Draft')) ?></span></div></div></div></div>
                    <div class="col-md-4"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Created By</div><div class="fs-5 fw-bold"><?= h((string) ($proposal['created_by'] ?? '')) ?></div></div></div></div>
                </div>
                <div class="card shadow-sm"><div class="card-body"><div class="table-responsive"><table class="table table-bordered align-middle mb-0"><tr><th>Event Name</th><td><?= h($proposal['name']) ?></td></tr><tr><th>Type</th><td><?= h($proposal['event_type']) ?></td></tr><tr><th>Department</th><td><?= h($proposal['department']) ?></td></tr><tr><th>Date</th><td><?= h($proposal['date']) ?></td></tr><tr><th>Time</th><td><?= h($proposal['time']) ?></td></tr><tr><th>Current Reviewer</th><td><?= h(role_label((string) ($proposal['current_reviewer_role'] ?? ''))) ?><?= !empty($proposal['current_reviewer_user']) ? ' (' . h($proposal['current_reviewer_user']) . ')' : '' ?></td></tr><tr><th>Description</th><td><?= nl2br(h($proposal['description'])) ?></td></tr></table></div></div></div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
