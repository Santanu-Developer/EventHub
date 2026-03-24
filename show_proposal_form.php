<?php
include 'db.php';
require_once 'helpers.php';
require_once 'workflow_helpers.php';
include_once 'header.php';

$message = $_GET['workflow'] ?? '';
$error = $_GET['error'] ?? '';
$filterDate = trim((string) ($_GET['filter_date'] ?? ''));
$filterName = trim((string) ($_GET['filter_name'] ?? ''));
$filterType = trim((string) ($_GET['filter_type'] ?? ''));

$eventTypes = [];
$eventTypeResult = $conn->query("SELECT DISTINCT Event_Type AS event_type FROM Event_Type WHERE Event_Type IS NOT NULL AND Event_Type <> '' UNION SELECT DISTINCT event_type FROM Event_Proposal WHERE event_type IS NOT NULL AND event_type <> '' ORDER BY event_type ASC");
if ($eventTypeResult instanceof mysqli_result) {
    while ($typeRow = $eventTypeResult->fetch_assoc()) {
        $typeName = trim((string) ($typeRow['event_type'] ?? ''));
        if ($typeName !== '') {
            $eventTypes[] = $typeName;
        }
    }
}

$sql = 'SELECT * FROM Event_Proposal WHERE 1=1';
$types = '';
$params = [];

if ($filterDate !== '') {
    $sql .= ' AND date = ?';
    $types .= 's';
    $params[] = $filterDate;
}

if ($filterName !== '') {
    $sql .= ' AND name LIKE ?';
    $types .= 's';
    $params[] = '%' . $filterName . '%';
}

if ($filterType !== '') {
    $sql .= ' AND event_type = ?';
    $types .= 's';
    $params[] = $filterType;
}

$sql .= ' ORDER BY created_at DESC, id DESC';
$rows = [];
$stmt = $conn->prepare($sql);

if ($stmt) {
    if ($params !== []) {
        $stmt->bind_param($types, ...$params);
    }

    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
}
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main>
            <div class="container mt-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                    <div>
                        <h2 class="mb-1">Event Proposals</h2>
                        <p class="text-muted mb-0">View proposal progress, edit drafts, filter events by date, name, or type, and open the auto-generated banner for finalized events.</p>
                    </div>
                    <?php if (is_editor_role()): ?><a href="proposal_form.php" class="btn btn-primary">Create Proposal</a><?php endif; ?>
                </div>

                <?php if ($message !== ''): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
                <?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>

                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header">Event Search Filters</div>
                    <div class="card-body">
                        <form action="show_proposal_form.php" method="GET" class="row g-3 align-items-end">
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Date Wise Search</label>
                                <input type="date" name="filter_date" class="form-control" value="<?= h($filterDate) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Name Wise Search</label>
                                <input type="text" name="filter_name" class="form-control" placeholder="Enter event name" value="<?= h($filterName) ?>">
                            </div>
                            <div class="col-md-4">
                                <label class="form-label fw-semibold">Event Type Wise Search</label>
                                <select name="filter_type" class="form-select">
                                    <option value="">All Event Types</option>
                                    <?php foreach ($eventTypes as $typeName): ?>
                                        <option value="<?= h($typeName) ?>" <?= $filterType === $typeName ? 'selected' : '' ?>><?= h($typeName) ?></option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="col-12 d-flex gap-2">
                                <button type="submit" class="btn btn-primary">Apply Search</button>
                                <a href="show_proposal_form.php" class="btn btn-outline-secondary">Clear Filters</a>
                            </div>
                        </form>
                    </div>
                </div>

                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <span><i class="fas fa-table me-1"></i>Proposal Queue</span>
                        <span class="small text-muted"><?= count($rows) ?> result(s)</span>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-striped table-bordered mb-0">
                                <thead>
                                    <tr>
                                        <th>Event Name</th>
                                        <th>Type</th>
                                        <th>Department</th>
                                        <th>Date</th>
                                        <th>Approval Status</th>
                                        <th>Current Reviewer</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php if ($rows !== []): ?>
                                        <?php foreach ($rows as $row): ?>
                                            <?php $nextRole = next_reviewer_role($row); ?>
                                            <?php $hasBanner = proposal_is_final_approved($row); ?>
                                            <tr>
                                                <td>
                                                    <?= h($row['name']) ?>
                                                    <div class="small text-muted">Created by <?= h((string) ($row['created_by'] ?? '')) ?></div>
                                                </td>
                                                <td><?= h($row['event_type']) ?></td>
                                                <td><?= h($row['department']) ?></td>
                                                <td><?= h($row['date']) ?></td>
                                                <td><span class="badge text-bg-<?= h(workflow_badge_class((string) ($row['approval_status'] ?? 'Draft'))) ?>"><?= h((string) ($row['approval_status'] ?? 'Draft')) ?></span></td>
                                                <td>
                                                    <?= h(role_label((string) ($row['current_reviewer_role'] ?? ''))) ?>
                                                    <?php if (!empty($row['current_reviewer_user'])): ?>
                                                        <div class="small text-muted"><?= h((string) $row['current_reviewer_user']) ?></div>
                                                    <?php endif; ?>
                                                </td>
                                                <td>
                                                    <div class="d-flex flex-wrap gap-1">
                                                        <a href="view_proposal.php?id=<?= (int) $row['id'] ?>" class="btn btn-info btn-sm" title="View"><i class="fas fa-eye"></i></a>
                                                        <a href="track_proposal.php?id=<?= (int) $row['id'] ?>" class="btn btn-dark btn-sm" title="Track"><i class="fas fa-route"></i></a>
                                                        <?php if ($hasBanner): ?>
                                                            <a href="event_banner.php?id=<?= (int) $row['id'] ?>" class="btn btn-success btn-sm" title="View Banner"><i class="fas fa-image"></i></a>
                                                        <?php endif; ?>
                                                        <?php if (is_editor_role()): ?>
                                                            <a href="edit_proposal.php?id=<?= (int) $row['id'] ?>" class="btn btn-warning btn-sm" title="Edit"><i class="fas fa-edit"></i></a>
                                                            <?php if ($nextRole !== null): ?>
                                                                <a href="proposal_dispatch.php?id=<?= (int) $row['id'] ?>&return=list" class="btn btn-primary btn-sm" title="Send To <?= h(role_label($nextRole)) ?>"><i class="fas fa-paper-plane"></i></a>
                                                            <?php endif; ?>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    <?php else: ?>
                                        <tr><td colspan="7" class="text-center py-4">No proposals found for the selected search filters.</td></tr>
                                    <?php endif; ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
