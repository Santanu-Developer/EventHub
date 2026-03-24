<?php
include 'db.php';
require_once 'helpers.php';
include_once 'header.php';
$message = '';
$error = '';
$roles = ['Admin', 'Co-ordinator', 'Hod', 'Dean', 'Chairman'];
$departments = [];
$departmentResult = $conn->query('SELECT Department FROM Department ORDER BY Department');
if ($departmentResult) {
    while ($row = $departmentResult->fetch_assoc()) {
        $departments[] = $row['Department'];
    }
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim((string) ($_POST['username'] ?? ''));
    $password = (string) ($_POST['password'] ?? '');
    $role = trim((string) ($_POST['role'] ?? ''));
    $dept = trim((string) ($_POST['dept'] ?? ''));
    $email = trim((string) ($_POST['email'] ?? ''));
    $contact = trim((string) ($_POST['contact'] ?? ''));
    $status = trim((string) ($_POST['status'] ?? 'Active'));

    if ($username === '' || $password === '' || $role === '' || $dept === '' || $email === '' || $contact === '') {
        $error = 'Username, password, role, department, email, and contact are required.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = 'Please provide a valid email address.';
    } else {
        $passwordHash = password_hash($password, PASSWORD_DEFAULT);
        $stmt = $conn->prepare('INSERT INTO Users (User_name, Pass, Role, Status, Dept, Email, Contact) VALUES (?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE Pass = VALUES(Pass), Role = VALUES(Role), Status = VALUES(Status), Dept = VALUES(Dept), Email = VALUES(Email), Contact = VALUES(Contact)');
        if ($stmt) {
            $stmt->bind_param('sssssss', $username, $passwordHash, $role, $status, $dept, $email, $contact);
            $stmt->execute();
            $stmt->close();
            $message = 'User saved successfully.';
        } else {
            $error = 'Failed to save the user.';
        }
    }
}
$userResult = $conn->query('SELECT User_name, Role, Dept, Email, Contact, Status FROM Users ORDER BY User_name ASC');
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4"><div><h2 class="mb-1">User Management</h2><p class="text-muted mb-0">Create role-based portal users. Email and contact are mandatory.</p></div></div>
            <?php if ($message !== ''): ?><div class="alert alert-success"><?= h($message) ?></div><?php endif; ?>
            <?php if ($error !== ''): ?><div class="alert alert-danger"><?= h($error) ?></div><?php endif; ?>
            <div class="card shadow-sm border-0 mb-4"><div class="card-header">Register User</div><div class="card-body"><form method="POST"><div class="row g-3"><div class="col-md-4"><label class="form-label">Username</label><input type="text" class="form-control" name="username" required></div><div class="col-md-4"><label class="form-label">Password</label><input type="password" class="form-control" name="password" required></div><div class="col-md-4"><label class="form-label">Role</label><select class="form-select" name="role" required><option value="">Select Role</option><?php foreach ($roles as $role): ?><option value="<?= h($role) ?>"><?= h(role_label($role)) ?></option><?php endforeach; ?></select></div><div class="col-md-4"><label class="form-label">Department</label><select class="form-select" name="dept" required><option value="">Select Department</option><?php foreach ($departments as $department): ?><option value="<?= h($department) ?>"><?= h($department) ?></option><?php endforeach; ?></select></div><div class="col-md-4"><label class="form-label">Email</label><input type="email" class="form-control" name="email" required></div><div class="col-md-4"><label class="form-label">Contact Number</label><input type="text" class="form-control" name="contact" required></div><div class="col-md-4"><label class="form-label">Status</label><select class="form-select" name="status" required><option value="Active">Active</option><option value="Inactive">Inactive</option></select></div></div><div class="mt-4"><button type="submit" class="btn btn-primary">Save User</button></div></form></div></div>
            <div class="card shadow-sm border-0"><div class="card-header">Portal Users</div><div class="card-body"><div class="table-responsive"><table class="table table-striped mb-0"><thead><tr><th>Username</th><th>Role</th><th>Department</th><th>Email</th><th>Contact</th><th>Status</th></tr></thead><tbody><?php if ($userResult instanceof mysqli_result && $userResult->num_rows > 0): ?><?php while ($user = $userResult->fetch_assoc()): ?><tr><td><?= h($user['User_name']) ?></td><td><?= h(role_label((string) $user['Role'])) ?></td><td><?= h($user['Dept']) ?></td><td><?= h($user['Email']) ?></td><td><?= h($user['Contact']) ?></td><td><?= h($user['Status']) ?></td></tr><?php endwhile; ?><?php else: ?><tr><td colspan="6" class="text-center">No users found.</td></tr><?php endif; ?></tbody></table></div></div></div>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>
