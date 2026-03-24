<?php
include 'db.php';
require_once 'helpers.php';
include_once 'header.php';
$currentUser = current_user();
$userRecord = fetch_user_by_username($conn, (string) ($currentUser['username'] ?? ''));
$passwordStatus = $_GET['password'] ?? '';
$passwordMessages = ['updated' => ['success', 'Password updated successfully.'], 'invalid' => ['danger', 'Current password did not match our records.'], 'mismatch' => ['warning', 'New password and confirm password must match.'], 'short' => ['warning', 'New password must be at least 8 characters long.'], 'missing' => ['warning', 'Please complete all password fields.'], 'failed' => ['danger', 'Password could not be updated. Please try again.']];
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div><h2 class="mb-1">Settings</h2><p class="text-muted mb-0">Account control, security, and system management shortcuts.</p></div>
                <a href="profile.php" class="btn btn-outline-primary">Open Profile</a>
            </div>
            <?php if (isset($passwordMessages[$passwordStatus])): ?><div class="alert alert-<?= h($passwordMessages[$passwordStatus][0]) ?>"><?= h($passwordMessages[$passwordStatus][1]) ?></div><?php endif; ?>
            <div class="row g-3 mb-4">
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Current User</div><div class="fs-5 fw-bold"><?= h($currentUser['username'] ?? 'User') ?></div><div class="small text-muted"><?= h($userRecord['Role'] ?? '') ?></div></div></div></div>
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Users</div><div class="fs-4 fw-bold"><?= count_table_rows($conn, 'Users') ?></div></div></div></div>
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Staff</div><div class="fs-4 fw-bold"><?= count_table_rows($conn, 'Staff') ?></div></div></div></div>
                <div class="col-md-3"><div class="card shadow-sm border-0 h-100"><div class="card-body"><div class="text-muted small text-uppercase">Students</div><div class="fs-4 fw-bold"><?= count_table_rows($conn, 'Student') ?></div></div></div></div>
            </div>
            <div class="row g-4">
                <div class="col-lg-6"><div class="card shadow-sm border-0 h-100"><div class="card-header">Account Settings</div><div class="card-body d-grid gap-2"><a href="profile.php" class="btn btn-outline-secondary text-start"><i class="fas fa-id-badge me-2"></i>View Profile</a><a href="show_dashboard_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-tachometer-alt me-2"></i>Dashboard</a><a href="show_proposal_form.php" class="btn btn-outline-secondary text-start"><i class="fas fa-file-alt me-2"></i>Proposals</a><a href="logout.php" class="btn btn-outline-danger text-start"><i class="fas fa-sign-out-alt me-2"></i>Logout</a></div></div></div>
                <div class="col-lg-6" id="security-settings"><div class="card shadow-sm border-0 h-100"><div class="card-header">Security</div><div class="card-body"><form action="change_password.php" method="POST"><div class="mb-3"><label for="current_password" class="form-label">Current Password</label><input type="password" class="form-control" id="current_password" name="current_password" required></div><div class="mb-3"><label for="new_password" class="form-label">New Password</label><input type="password" class="form-control" id="new_password" name="new_password" minlength="8" required></div><div class="mb-3"><label for="confirm_password" class="form-label">Confirm New Password</label><input type="password" class="form-control" id="confirm_password" name="confirm_password" minlength="8" required></div><button type="submit" class="btn btn-primary">Update Password</button></form></div></div></div>
                <div class="col-lg-6"><div class="card shadow-sm border-0 h-100"><div class="card-header">Management</div><div class="card-body d-grid gap-2"><a href="add_user_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-user-shield me-2"></i>Users</a><a href="add_staff_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-user-cog me-2"></i>Staff</a><a href="add_student_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-users me-2"></i>Students</a><a href="add_role_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-id-card me-2"></i>Roles</a><a href="add_role_priviledge.php" class="btn btn-outline-secondary text-start"><i class="fas fa-user-lock me-2"></i>Role Privileges</a></div></div></div>
                <div class="col-lg-6"><div class="card shadow-sm border-0 h-100"><div class="card-header">Master Data</div><div class="card-body d-grid gap-2"><a href="add_event.php" class="btn btn-outline-secondary text-start"><i class="fas fa-calendar-alt me-2"></i>Event Types</a><a href="add_department_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-building me-2"></i>Departments</a><a href="add_course_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-book me-2"></i>Courses</a><a href="add_room_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-door-open me-2"></i>Rooms</a><a href="add_ground_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-map me-2"></i>Grounds</a><a href="add_guest_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-user-tie me-2"></i>Guests</a><a href="add_sponsor_details.php" class="btn btn-outline-secondary text-start"><i class="fas fa-handshake me-2"></i>Sponsors</a></div></div></div>
            </div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
