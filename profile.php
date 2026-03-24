<?php
include 'db.php';
require_once 'helpers.php';
include_once 'header.php';
$currentUser = current_user();
$username = (string) ($currentUser['username'] ?? '');
$userRecord = fetch_user_by_username($conn, $username);
$departmentName = trim((string) ($userRecord['Dept'] ?? ''));
$roleName = trim((string) ($userRecord['Role'] ?? ''));
$statusName = trim((string) ($userRecord['Status'] ?? ''));
$proposalCount = 0;
if ($departmentName !== '') {
    $stmt = $conn->prepare('SELECT COUNT(*) AS total FROM Event_Proposal WHERE department = ?');
    if ($stmt) {
        $stmt->bind_param('s', $departmentName);
        $stmt->execute();
        $result = $stmt->get_result();
        $row = $result ? $result->fetch_assoc() : null;
        $proposalCount = (int) ($row['total'] ?? 0);
        $stmt->close();
    }
}
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div><h2 class="mb-1">My Profile</h2><p class="text-muted mb-0">Your account details, access level, and quick shortcuts.</p></div>
                <a href="settings.php" class="btn btn-primary">Open Settings</a>
            </div>
            <div class="row g-3 mb-4">
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Username</div><div class="fs-4 fw-bold"><?= h($username) ?></div></div></div></div>
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Role</div><div class="fs-4 fw-bold"><?= h($roleName !== '' ? $roleName : 'Not Assigned') ?></div></div></div></div>
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Department</div><div class="fs-4 fw-bold"><?= h($departmentName !== '' ? $departmentName : 'Not Assigned') ?></div></div></div></div>
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Status</div><div class="fs-4 fw-bold"><?= h($statusName !== '' ? $statusName : 'Unknown') ?></div></div></div></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-8">
                    <div class="card shadow-sm border-0 h-100">
                        <div class="card-header">Account Overview</div>
                        <div class="card-body">
                            <div class="row g-3">
                                <div class="col-md-6"><div class="border rounded p-3 h-100"><div class="text-muted small text-uppercase mb-1">Access Summary</div><p class="mb-2"><strong>User:</strong> <?= h($username) ?></p><p class="mb-2"><strong>Role:</strong> <?= h($roleName !== '' ? $roleName : 'Not Assigned') ?></p><p class="mb-0"><strong>Department:</strong> <?= h($departmentName !== '' ? $departmentName : 'Not Assigned') ?></p></div></div>
                                <div class="col-md-6"><div class="border rounded p-3 h-100"><div class="text-muted small text-uppercase mb-1">Working Context</div><p class="mb-2"><strong>Status:</strong> <?= h($statusName !== '' ? $statusName : 'Unknown') ?></p><p class="mb-2"><strong>Department Proposals:</strong> <?= (int) $proposalCount ?></p><p class="mb-0"><strong>Total Users:</strong> <?= count_table_rows($conn, 'Users') ?></p></div></div>
                            </div>
                            <div class="alert alert-light border mt-3 mb-0">For password or account security changes, use <a href="settings.php#security-settings">Settings</a>.</div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="card shadow-sm border-0 mb-4"><div class="card-header">Quick Actions</div><div class="card-body d-grid gap-2"><a href="show_dashboard_details.php" class="btn btn-outline-secondary">Go to Dashboard</a><a href="show_proposal_form.php" class="btn btn-outline-secondary">View Proposals</a><a href="settings.php#security-settings" class="btn btn-outline-primary">Change Password</a><a href="logout.php" class="btn btn-outline-danger">Logout</a></div></div>
                    <div class="card shadow-sm border-0"><div class="card-header">Short Summary</div><div class="card-body"><p class="mb-2"><strong>Users:</strong> <?= count_table_rows($conn, 'Users') ?></p><p class="mb-2"><strong>Staff:</strong> <?= count_table_rows($conn, 'Staff') ?></p><p class="mb-0"><strong>Students:</strong> <?= count_table_rows($conn, 'Student') ?></p></div></div>
                </div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
