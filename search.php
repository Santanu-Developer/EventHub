<?php
include 'db.php';
require_once 'helpers.php';
include_once 'header.php';
function search_rows(mysqli $conn, string $sql, string $types, array $params): array
{
    $stmt = $conn->prepare($sql);
    if (!$stmt) {
        return [];
    }
    if ($params !== []) {
        $stmt->bind_param($types, ...$params);
    }
    $stmt->execute();
    $result = $stmt->get_result();
    $rows = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();
    return $rows;
}
$query = trim((string) ($_GET['q'] ?? ''));
$navigationItems = [
    ['label' => 'Dashboard', 'url' => 'show_dashboard_details.php', 'group' => 'Navigation'],
    ['label' => 'Proposals', 'url' => 'show_proposal_form.php', 'group' => 'Navigation'],
    ['label' => 'Create Proposal', 'url' => 'proposal_form.php', 'group' => 'Navigation'],
    ['label' => 'Profile', 'url' => 'profile.php', 'group' => 'Account'],
    ['label' => 'Settings', 'url' => 'settings.php', 'group' => 'Account'],
    ['label' => 'Users', 'url' => 'add_user_details.php', 'group' => 'Management'],
    ['label' => 'Staff', 'url' => 'add_staff_details.php', 'group' => 'Management'],
    ['label' => 'Students', 'url' => 'add_student_details.php', 'group' => 'Management'],
    ['label' => 'Event Types', 'url' => 'add_event.php', 'group' => 'Master'],
    ['label' => 'Departments', 'url' => 'add_department_details.php', 'group' => 'Master'],
    ['label' => 'Courses', 'url' => 'add_course_details.php', 'group' => 'Master'],
    ['label' => 'Rooms', 'url' => 'add_room_details.php', 'group' => 'Master'],
    ['label' => 'Guests', 'url' => 'add_guest_details.php', 'group' => 'Master'],
    ['label' => 'Sponsors', 'url' => 'add_sponsor_details.php', 'group' => 'Master']
];
$navigationResults = [];
$proposals = [];
$users = [];
$guests = [];
$sponsors = [];
$eventTypes = [];
$departments = [];
$courses = [];
if ($query !== '') {
    $navigationResults = array_values(array_filter($navigationItems, static function (array $item) use ($query): bool {
        return stripos($item['label'], $query) !== false || stripos($item['group'], $query) !== false; }));
    $like = '%' . $query . '%';
    $proposals = search_rows($conn, 'SELECT id, name, event_type, department, date, status FROM Event_Proposal WHERE name LIKE ? OR event_type LIKE ? OR department LIKE ? OR session LIKE ? ORDER BY date DESC LIMIT 10', 'ssss', [$like, $like, $like, $like]);
    $users = search_rows($conn, 'SELECT User_name, Role, Dept, Status FROM Users WHERE User_name LIKE ? OR Role LIKE ? OR Dept LIKE ? ORDER BY User_name ASC LIMIT 10', 'sss', [$like, $like, $like]);
    $guests = search_rows($conn, 'SELECT Guest_Name, Designation, Organization, Contact FROM Guest_Details WHERE Guest_Name LIKE ? OR Designation LIKE ? OR Organization LIKE ? ORDER BY Guest_Name ASC LIMIT 10', 'sss', [$like, $like, $like]);
    $sponsors = search_rows($conn, 'SELECT Name, Organization, Contact1, Email FROM Sponsor_Details WHERE Name LIKE ? OR Organization LIKE ? ORDER BY Name ASC LIMIT 10', 'ss', [$like, $like]);
    $eventTypes = search_rows($conn, 'SELECT Event_Type, Status FROM Event_Type WHERE Event_Type LIKE ? ORDER BY Event_Type ASC LIMIT 10', 's', [$like]);
    $departments = search_rows($conn, 'SELECT Department, HOD FROM Department WHERE Department LIKE ? OR HOD LIKE ? ORDER BY Department ASC LIMIT 10', 'ss', [$like, $like]);
    $courses = search_rows($conn, 'SELECT Course_Name, Status FROM Courses WHERE Course_Name LIKE ? ORDER BY Course_Name ASC LIMIT 10', 's', [$like]);
}
$totalResults = count($navigationResults) + count($proposals) + count($users) + count($guests) + count($sponsors) + count($eventTypes) + count($departments) + count($courses);
?>
<div id="layoutSidenav">
    <?php include_once 'sidebar.php'; ?>
    <div id="layoutSidenav_content">
        <main class="container mt-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
                <div>
                    <h2 class="mb-1">Search</h2>
                    <p class="text-muted mb-0">Use one search box to find pages, proposals, users, and master data.</p>
                </div>
            </div>
            <div class="card shadow-sm border-0 mb-4">
                <div class="card-body">
                    <form action="search.php" method="GET" class="row g-3 align-items-center">
                        <div class="col-md-10"><input type="text" name="q" class="form-control form-control-lg"
                                placeholder="Search proposals, users, guests, sponsors..." value="<?= h($query) ?>">
                        </div>
                        <div class="col-md-2 d-grid"><button type="submit"
                                class="btn btn-primary btn-lg">Search</button></div>
                    </form>
                </div>
            </div>
            <?php if ($query === ''): ?>
                <div class="alert alert-info">Type something in the search bar to find navigation links, proposals, users,
                    guests, sponsors, and master data.</div>
            <?php else: ?>
                <div class="alert alert-light border">Found <strong><?= (int) $totalResults ?></strong> results for
                    <strong><?= h($query) ?></strong>.</div>
                <?php if ($totalResults === 0): ?>
                    <div class="alert alert-warning">No results matched your search. Try a different keyword.</div>
                <?php endif; ?>
                <div class="row g-4">
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header">Navigation Shortcuts</div>
                            <div class="card-body d-grid gap-2"><?php if ($navigationResults === []): ?>
                                    <div class="text-muted">No matching navigation shortcut.</div>
                                <?php else: ?>        <?php foreach ($navigationResults as $item): ?><a
                                            href="<?= h($item['url']) ?>" class="btn btn-outline-secondary text-start"><span
                                                class="fw-semibold"><?= h($item['label']) ?></span><span
                                                class="small text-muted ms-2"><?= h($item['group']) ?></span></a><?php endforeach; ?><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header">Proposal Results</div>
                            <div class="card-body p-0"><?php if ($proposals === []): ?>
                                    <div class="p-3 text-muted">No proposal matched this search.</div><?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Name</th>
                                                    <th>Type</th>
                                                    <th>Department</th>
                                                    <th></th>
                                                </tr>
                                            </thead>
                                            <tbody><?php foreach ($proposals as $proposal): ?>
                                                    <tr>
                                                        <td><?= h($proposal['name']) ?>
                                                            <div class="small text-muted"><?= h($proposal['date']) ?></div>
                                                        </td>
                                                        <td><?= h($proposal['event_type']) ?></td>
                                                        <td><?= h($proposal['department']) ?></td>
                                                        <td><a href="view_proposal.php?id=<?= (int) $proposal['id'] ?>"
                                                                class="btn btn-sm btn-outline-primary">View</a></td>
                                                    </tr><?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header">Users</div>
                            <div class="card-body p-0"><?php if ($users === []): ?>
                                    <div class="p-3 text-muted">No user matched this search.</div><?php else: ?>
                                    <div class="table-responsive">
                                        <table class="table table-striped mb-0">
                                            <thead>
                                                <tr>
                                                    <th>Username</th>
                                                    <th>Role</th>
                                                    <th>Department</th>
                                                    <th>Status</th>
                                                </tr>
                                            </thead>
                                            <tbody><?php foreach ($users as $user): ?>
                                                    <tr>
                                                        <td><?= h($user['User_name']) ?></td>
                                                        <td><?= h($user['Role']) ?></td>
                                                        <td><?= h($user['Dept']) ?></td>
                                                        <td><?= h($user['Status']) ?></td>
                                                    </tr><?php endforeach; ?>
                                            </tbody>
                                        </table>
                                    </div><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header">Guests and Sponsors</div>
                            <div class="card-body">
                                <h6 class="fw-semibold">Guests</h6><?php if ($guests === []): ?>
                                    <div class="text-muted mb-3">No guest matched this search.</div><?php else: ?>
                                    <ul class="list-group mb-3"><?php foreach ($guests as $guest): ?>
                                            <li class="list-group-item">
                                                <div class="fw-semibold"><?= h($guest['Guest_Name']) ?></div>
                                                <div class="small text-muted">
                                                    <?= h($guest['Designation']) ?>            <?= $guest['Organization'] ? ' | ' . h($guest['Organization']) : '' ?>
                                                </div>
                                            </li><?php endforeach; ?>
                                    </ul><?php endif; ?>
                                <h6 class="fw-semibold">Sponsors</h6><?php if ($sponsors === []): ?>
                                    <div class="text-muted">No sponsor matched this search.</div><?php else: ?>
                                    <ul class="list-group"><?php foreach ($sponsors as $sponsor): ?>
                                            <li class="list-group-item">
                                                <div class="fw-semibold"><?= h($sponsor['Name']) ?></div>
                                                <div class="small text-muted">
                                                    <?= h($sponsor['Organization']) ?>            <?= $sponsor['Email'] ? ' | ' . h($sponsor['Email']) : '' ?>
                                                </div>
                                            </li><?php endforeach; ?>
                                    </ul><?php endif; ?>
                            </div>
                        </div>
                    </div>
                    <div class="col-12">
                        <div class="card shadow-sm border-0">
                            <div class="card-header">Master Data</div>
                            <div class="card-body">
                                <div class="row g-4">
                                    <div class="col-md-4">
                                        <h6 class="fw-semibold">Event Types</h6><?php if ($eventTypes === []): ?>
                                            <div class="text-muted">No event type matched.</div><?php else: ?>
                                            <ul class="list-group"><?php foreach ($eventTypes as $eventType): ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span><?= h($eventType['Event_Type']) ?></span><span
                                                            class="badge text-bg-light"><?= h($eventType['Status']) ?></span></li>
                                                <?php endforeach; ?>
                                            </ul><?php endif; ?>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="fw-semibold">Departments</h6><?php if ($departments === []): ?>
                                            <div class="text-muted">No department matched.</div><?php else: ?>
                                            <ul class="list-group"><?php foreach ($departments as $department): ?>
                                                    <li class="list-group-item">
                                                        <div class="fw-semibold"><?= h($department['Department']) ?></div>
                                                        <div class="small text-muted">HOD: <?= h($department['HOD']) ?></div>
                                                    </li><?php endforeach; ?>
                                            </ul><?php endif; ?>
                                    </div>
                                    <div class="col-md-4">
                                        <h6 class="fw-semibold">Courses</h6><?php if ($courses === []): ?>
                                            <div class="text-muted">No course matched.</div><?php else: ?>
                                            <ul class="list-group"><?php foreach ($courses as $course): ?>
                                                    <li class="list-group-item d-flex justify-content-between align-items-center">
                                                        <span><?= h($course['Course_Name']) ?></span><span
                                                            class="badge text-bg-light"><?= h($course['Status']) ?></span></li>
                                                <?php endforeach; ?>
                                            </ul><?php endif; ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endif; ?>
        </main>
        <?php include_once 'footer.php'; ?>
    </div>
</div>