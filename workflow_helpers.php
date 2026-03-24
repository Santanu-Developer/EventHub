<?php
require_once __DIR__ . '/helpers.php';

function role_label(string $role): string
{
    $map = [
        'Admin' => 'Admin',
        'Co-ordinator' => 'Coordinator',
        'Hod' => 'HOD',
        'Dean' => 'Dean',
        'Chairman' => 'Chairman',
    ];

    return $map[$role] ?? $role;
}

function app_base_url(): string
{
    if (PHP_SAPI === 'cli') {
        return 'http://localhost/Test_extracted/Test';
    }

    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/Test_extracted/Test/index.php')));
    $scriptDir = rtrim($scriptDir, '/.');

    return $scheme . '://' . $host . ($scriptDir !== '' ? $scriptDir : '/Test_extracted/Test');
}

function portal_link(string $redirect = 'show_dashboard_details.php'): string
{
    return app_base_url() . '/login.php?redirect=' . urlencode($redirect);
}

function fetch_active_user_by_role(mysqli $conn, string $role, ?string $department = null): ?array
{
    $sql = 'SELECT User_name, Role, Status, Dept, Email, Contact FROM Users WHERE Role = ? AND Status = "Active"';
    $types = 's';
    $params = [$role];

    if ($department !== null && $department !== '' && role_equals($role, 'Hod')) {
        $sql .= ' AND Dept = ?';
        $types .= 's';
        $params[] = $department;
    }

    $sql .= ' ORDER BY User_name ASC LIMIT 1';
    $stmt = $conn->prepare($sql);

    if (!$stmt) {
        return null;
    }

    $stmt->bind_param($types, ...$params);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();

    if ($user || $department === null || !role_equals($role, 'Hod')) {
        return $user ?: null;
    }

    $fallback = $conn->prepare('SELECT User_name, Role, Status, Dept, Email, Contact FROM Users WHERE Role = ? AND Status = "Active" ORDER BY User_name ASC LIMIT 1');
    if (!$fallback) {
        return null;
    }

    $fallback->bind_param('s', $role);
    $fallback->execute();
    $fallbackResult = $fallback->get_result();
    $fallbackUser = $fallbackResult ? $fallbackResult->fetch_assoc() : null;
    $fallback->close();

    return $fallbackUser ?: null;
}

function fetch_proposal_logs(mysqli $conn, int $proposalId): array
{
    $stmt = $conn->prepare('SELECT * FROM Proposal_Approval_Log WHERE proposal_id = ? ORDER BY created_at ASC, id ASC');

    if (!$stmt) {
        return [];
    }

    $stmt->bind_param('i', $proposalId);
    $stmt->execute();
    $result = $stmt->get_result();
    $logs = $result ? $result->fetch_all(MYSQLI_ASSOC) : [];
    $stmt->close();

    return $logs;
}

function notify_log_directory(): string
{
    $dir = __DIR__ . '/notification_logs';

    if (!is_dir($dir)) {
        @mkdir($dir, 0777, true);
    }

    return $dir;
}

function send_notification(mysqli $conn, ?int $proposalId, array $recipient, string $subject, string $body): string
{
    $deliveryStatus = 'logged';
    $email = trim((string) ($recipient['Email'] ?? ''));
    $headers = "MIME-Version: 1.0\r\n";
    $headers .= "Content-type:text/html;charset=UTF-8\r\n";
    $headers .= "From: Event Proposal Portal <no-reply@localhost>\r\n";

    if ($email !== '' && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $sent = @mail($email, $subject, $body, $headers);
        $deliveryStatus = $sent ? 'sent' : 'logged';
    }

    $filename = notify_log_directory() . '/' . date('Ymd_His') . '_' . preg_replace('/[^A-Za-z0-9_-]/', '_', (string) ($recipient['User_name'] ?? 'user')) . '.html';
    @file_put_contents($filename, $body);

    $stmt = $conn->prepare('INSERT INTO Notification_Log (proposal_id, recipient_name, recipient_email, recipient_role, subject, body, delivery_status) VALUES (?, ?, ?, ?, ?, ?, ?)');

    if ($stmt) {
        $recipientName = (string) ($recipient['User_name'] ?? '');
        $recipientRole = (string) ($recipient['Role'] ?? '');
        $stmt->bind_param('issssss', $proposalId, $recipientName, $email, $recipientRole, $subject, $body, $deliveryStatus);
        $stmt->execute();
        $stmt->close();
    }

    return $deliveryStatus;
}

function log_approval_action(mysqli $conn, int $proposalId, ?string $stepRole, string $actionType, ?string $actorUser, ?string $actorRole, string $comment = '', ?string $notificationEmail = null, ?string $notificationStatus = null): void
{
    $stmt = $conn->prepare('INSERT INTO Proposal_Approval_Log (proposal_id, step_role, action_type, action_by, action_role, comment, notification_email, notification_status) VALUES (?, ?, ?, ?, ?, ?, ?, ?)');

    if (!$stmt) {
        return;
    }

    $stmt->bind_param('isssssss', $proposalId, $stepRole, $actionType, $actorUser, $actorRole, $comment, $notificationEmail, $notificationStatus);
    $stmt->execute();
    $stmt->close();
}

function workflow_badge_class(string $status): string
{
    return match ($status) {
        'Draft' => 'secondary',
        'Pending HOD Approval', 'Pending Dean Approval' => 'warning',
        'HOD Approved' => 'info',
        'Final Approved' => 'success',
        'Rejected by HOD', 'Rejected by Dean' => 'danger',
        default => 'secondary',
    };
}

function next_reviewer_role(array $proposal): ?string
{
    $status = (string) ($proposal['approval_status'] ?? 'Draft');

    return match ($status) {
        'Draft', 'Rejected by HOD' => 'Hod',
        'HOD Approved', 'Rejected by Dean' => 'Dean',
        default => null,
    };
}

function build_notification_body(array $proposal, array $recipient, string $message, string $redirect): string
{
    $loginLink = portal_link($redirect);

    return '<h2>Event Proposal Update</h2>' .
        '<p>Hello ' . h($recipient['User_name'] ?? 'User') . ',</p>' .
        '<p>' . h($message) . '</p>' .
        '<ul>' .
        '<li><strong>Event:</strong> ' . h($proposal['name'] ?? '') . '</li>' .
        '<li><strong>Department:</strong> ' . h($proposal['department'] ?? '') . '</li>' .
        '<li><strong>Current Status:</strong> ' . h($proposal['approval_status'] ?? '') . '</li>' .
        '</ul>' .
        '<p><a href="' . h($loginLink) . '">Open Portal</a></p>' .
        '<p>This mail was generated by the Event Proposal Portal.</p>';
}

function dispatch_proposal_to_next_role(mysqli $conn, int $proposalId, array $actor): array
{
    $proposal = fetch_proposal($conn, $proposalId);

    if (!$proposal) {
        return ['ok' => false, 'message' => 'Proposal not found.'];
    }

    $targetRole = next_reviewer_role($proposal);
    if ($targetRole === null) {
        return ['ok' => false, 'message' => 'No next approval step is available for this proposal.'];
    }

    $recipient = fetch_active_user_by_role($conn, $targetRole, (string) ($proposal['department'] ?? ''));
    if (!$recipient) {
        return ['ok' => false, 'message' => 'No active ' . role_label($targetRole) . ' account is configured.'];
    }

    $nextStatus = role_equals($targetRole, 'Hod') ? 'Pending HOD Approval' : 'Pending Dean Approval';
    $message = role_equals($targetRole, 'Hod')
        ? 'A proposal is waiting for your review.'
        : 'A proposal has passed HOD review and is waiting for your approval.';
    $subject = role_equals($targetRole, 'Hod')
        ? 'Proposal submitted for HOD approval'
        : 'Proposal submitted for Dean approval';
    $body = build_notification_body($proposal, $recipient, $message, 'permission.php');
    $notificationStatus = send_notification($conn, $proposalId, $recipient, $subject, $body);

    $stmt = $conn->prepare('UPDATE Event_Proposal SET approval_status = ?, current_reviewer_role = ?, current_reviewer_user = ?, updated_by = ?, last_action_at = NOW() WHERE id = ?');
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Could not update proposal workflow.'];
    }

    $recipientUser = role_equals($targetRole, 'Dean') ? '' : (string) ($recipient['User_name'] ?? '');
    $actorUser = (string) ($actor['username'] ?? '');
    $stmt->bind_param('ssssi', $nextStatus, $targetRole, $recipientUser, $actorUser, $proposalId);
    $stmt->execute();
    $stmt->close();

    $actionType = str_starts_with((string) ($proposal['approval_status'] ?? ''), 'Rejected') ? 'Resubmitted to ' . role_label($targetRole) : 'Submitted to ' . role_label($targetRole);
    log_approval_action($conn, $proposalId, $targetRole, $actionType, $actorUser, (string) ($actor['role'] ?? ''), '', (string) ($recipient['Email'] ?? ''), $notificationStatus);

    return ['ok' => true, 'message' => 'Proposal sent to ' . role_label($targetRole) . '.', 'status' => $nextStatus];
}

function can_review_proposal(array $proposal, array $actor): bool
{
    $currentReviewerRole = (string) ($proposal['current_reviewer_role'] ?? '');
    $actorRole = (string) ($actor['role'] ?? '');

    if (!role_equals($currentReviewerRole, $actorRole)) {
        return false;
    }

    return true;
}

function process_permission_decision(mysqli $conn, int $proposalId, array $actor, string $decision, string $comment): array
{
    $proposal = fetch_proposal($conn, $proposalId);
    if (!$proposal) {
        return ['ok' => false, 'message' => 'Proposal not found.'];
    }

    if (!can_review_proposal($proposal, $actor)) {
        return ['ok' => false, 'message' => 'This proposal is not assigned to your role.'];
    }

    $actorRole = (string) ($actor['role'] ?? '');
    $actorUser = (string) ($actor['username'] ?? '');
    $creator = fetch_user_by_username($conn, (string) ($proposal['created_by'] ?? ''));

    if ($decision === 'reject') {
        $status = role_equals($actorRole, 'Hod') ? 'Rejected by HOD' : 'Rejected by Dean';
        $stmt = $conn->prepare('UPDATE Event_Proposal SET approval_status = ?, current_reviewer_role = ?, current_reviewer_user = ?, updated_by = ?, last_action_at = NOW() WHERE id = ?');
        if (!$stmt) {
            return ['ok' => false, 'message' => 'Could not reject the proposal.'];
        }

        $fallbackEditor = $creator['User_name'] ?? 'aalam';
        $adminRole = 'Admin';
        $stmt->bind_param('ssssi', $status, $adminRole, $fallbackEditor, $actorUser, $proposalId);
        $stmt->execute();
        $stmt->close();

        $notificationStatus = null;
        if ($creator) {
            $subject = 'Proposal returned with ' . role_label($actorRole) . ' comments';
            $body = build_notification_body($proposal, $creator, 'Your proposal has been returned with comments. Please review the remarks and send it again.', 'view_proposal.php?id=' . $proposalId);
            $notificationStatus = send_notification($conn, $proposalId, $creator, $subject, $body);
        }

        log_approval_action($conn, $proposalId, $actorRole, 'Rejected by ' . role_label($actorRole), $actorUser, $actorRole, $comment, $creator['Email'] ?? null, $notificationStatus);

        return ['ok' => true, 'message' => 'Proposal rejected and returned to admin/coordinator.'];
    }

    if (role_equals($actorRole, 'Hod')) {
        $dean = fetch_active_user_by_role($conn, 'Dean');
        if (!$dean) {
            return ['ok' => false, 'message' => 'No active Dean account is configured.'];
        }

        $nextStatus = 'Pending Dean Approval';
        $nextRole = 'Dean';
        $nextUser = '';
        $stmt = $conn->prepare('UPDATE Event_Proposal SET approval_status = ?, current_reviewer_role = ?, current_reviewer_user = ?, updated_by = ?, last_action_at = NOW() WHERE id = ?');
        if (!$stmt) {
            return ['ok' => false, 'message' => 'Could not approve the proposal.'];
        }

        $stmt->bind_param('ssssi', $nextStatus, $nextRole, $nextUser, $actorUser, $proposalId);
        $stmt->execute();
        $stmt->close();

        $subject = 'Proposal submitted for Dean approval';
        $body = build_notification_body($proposal, $dean, 'A proposal has been approved by HOD and is waiting for your decision.', 'permission.php');
        $notificationStatus = send_notification($conn, $proposalId, $dean, $subject, $body);
        log_approval_action($conn, $proposalId, $actorRole, 'Approved by HOD', $actorUser, $actorRole, $comment, $dean['Email'] ?? null, $notificationStatus);

        return ['ok' => true, 'message' => 'HOD approval saved and proposal sent to Dean.'];
    }

    $finalStatus = 'Final Approved';
    $empty = null;
    $stmt = $conn->prepare('UPDATE Event_Proposal SET approval_status = ?, current_reviewer_role = ?, current_reviewer_user = ?, updated_by = ?, last_action_at = NOW() WHERE id = ?');
    if (!$stmt) {
        return ['ok' => false, 'message' => 'Could not finalize the proposal.'];
    }

    $stmt->bind_param('ssssi', $finalStatus, $empty, $empty, $actorUser, $proposalId);
    $stmt->execute();
    $stmt->close();

    $notificationStatus = null;
    if ($creator) {
        $subject = 'Proposal fully approved';
        $body = build_notification_body($proposal, $creator, 'Your proposal has completed all approvals.', 'view_proposal.php?id=' . $proposalId);
        $notificationStatus = send_notification($conn, $proposalId, $creator, $subject, $body);
    }

    log_approval_action($conn, $proposalId, $actorRole, 'Approved by Dean', $actorUser, $actorRole, $comment, $creator['Email'] ?? null, $notificationStatus);

    return ['ok' => true, 'message' => 'Dean approval saved and proposal finalized.'];
}

function proposal_is_final_approved(array $proposal): bool
{
    return strcasecmp((string) ($proposal['approval_status'] ?? ''), 'Final Approved') === 0;
}

function proposal_banner_theme(array $proposal): array
{
    $haystack = strtolower(trim((string) (($proposal['event_type'] ?? '') . ' ' . ($proposal['name'] ?? '') . ' ' . ($proposal['description'] ?? ''))));

    if (str_contains($haystack, 'tech') || str_contains($haystack, 'coding') || str_contains($haystack, 'hack') || str_contains($haystack, 'robot')) {
        return ['primary' => '#07203a', 'secondary' => '#0ea5e9', 'accent' => '#f8fafc', 'glow' => 'rgba(14,165,233,0.35)'];
    }

    if (str_contains($haystack, 'cultural') || str_contains($haystack, 'music') || str_contains($haystack, 'dance') || str_contains($haystack, 'fest')) {
        return ['primary' => '#4c0519', 'secondary' => '#fb7185', 'accent' => '#fff7ed', 'glow' => 'rgba(251,113,133,0.35)'];
    }

    if (str_contains($haystack, 'sports') || str_contains($haystack, 'tournament') || str_contains($haystack, 'game') || str_contains($haystack, 'football')) {
        return ['primary' => '#052e16', 'secondary' => '#22c55e', 'accent' => '#f0fdf4', 'glow' => 'rgba(34,197,94,0.35)'];
    }

    if (str_contains($haystack, 'seminar') || str_contains($haystack, 'research') || str_contains($haystack, 'conference') || str_contains($haystack, 'workshop')) {
        return ['primary' => '#1e1b4b', 'secondary' => '#a78bfa', 'accent' => '#f5f3ff', 'glow' => 'rgba(167,139,250,0.35)'];
    }

    return ['primary' => '#3b0a45', 'secondary' => '#f59e0b', 'accent' => '#fffbea', 'glow' => 'rgba(245,158,11,0.30)'];
}

function proposal_banner_location(array $proposal): string
{
    $locationType = strtolower(trim((string) ($proposal['location_type'] ?? '')));

    if ($locationType === 'incampus') {
        $room = trim((string) ($proposal['room'] ?? ''));
        $ground = trim((string) ($proposal['ground'] ?? ''));
        $place = $room !== '' ? $room : $ground;
        return $place !== '' ? $place . ' (In Campus)' : 'In Campus Venue';
    }

    $offCampus = trim((string) ($proposal['offcampus_location'] ?? ''));
    return $offCampus !== '' ? $offCampus : 'Venue To Be Announced';
}

function proposal_banner_schedule(array $proposal): string
{
    $dateValue = trim((string) ($proposal['date'] ?? ''));
    $timeValue = trim((string) ($proposal['time'] ?? ''));
    $durationValue = trim((string) ($proposal['duration'] ?? ''));
    $dateText = $dateValue;

    if ($dateValue !== '') {
        $timestamp = strtotime($dateValue);
        if ($timestamp !== false) {
            $dateText = date('d M Y', $timestamp);
        }
    }

    $parts = array_values(array_filter([$dateText, $timeValue, $durationValue], static fn($item) => trim((string) $item) !== ''));
    return $parts !== [] ? implode(' | ', $parts) : 'Schedule will be announced soon';
}

function proposal_banner_audience(array $proposal): string
{
    $years = trim((string) ($proposal['eligible_years'] ?? ''));
    $courses = trim((string) ($proposal['eligible_courses'] ?? ''));
    $departments = trim((string) ($proposal['eligible_departments'] ?? ''));
    $parts = array_values(array_filter([$years, $courses, $departments], static fn($item) => trim((string) $item) !== ''));

    if ($parts === []) {
        return 'Open to the intended campus audience as per the approved proposal';
    }

    return implode(' | ', $parts);
}

function proposal_banner_guest_line(array $proposal): string
{
    $guest = trim((string) ($proposal['guest_name'] ?? ''));
    $sponsor = trim((string) ($proposal['sponsor_name'] ?? ''));

    if ($guest !== '' && $sponsor !== '') {
        return 'Guest: ' . $guest . ' | Sponsor: ' . $sponsor;
    }

    if ($guest !== '') {
        return 'Guest: ' . $guest;
    }

    if ($sponsor !== '') {
        return 'Sponsor: ' . $sponsor;
    }

    return 'Powered by the approved event coordination team';
}

function proposal_banner_copy(array $proposal): array
{
    $eventType = trim((string) ($proposal['event_type'] ?? 'Special Event'));
    $department = trim((string) ($proposal['department'] ?? 'Brainware University'));
    $description = trim((string) ($proposal['description'] ?? ''));
    $title = trim((string) ($proposal['name'] ?? 'Event Showcase'));
    $shortDescription = $description;

    if ($shortDescription !== '') {
        $words = preg_split('/\s+/', $shortDescription) ?: [];
        if (count($words) > 24) {
            $shortDescription = implode(' ', array_slice($words, 0, 24)) . '...';
        }
    } else {
        $shortDescription = 'An approved ' . strtolower($eventType) . ' designed to bring the community together through participation, visibility, and impact.';
    }

    return [
        'eyebrow' => strtoupper($eventType),
        'headline' => $title,
        'tagline' => $department . ' proudly presents a fully approved event experience.',
        'description' => $shortDescription,
    ];
}
?>

