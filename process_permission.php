<?php
include 'db.php';
require_once 'workflow_helpers.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: permission.php');
    exit;
}

$proposalId = isset($_POST['proposal_id']) ? (int) $_POST['proposal_id'] : 0;
$decision = trim((string) ($_POST['decision'] ?? ''));
$comment = trim((string) ($_POST['comment'] ?? ''));

if ($proposalId <= 0 || !in_array($decision, ['approve', 'reject'], true)) {
    header('Location: permission.php?error=' . urlencode('Invalid approval request.'));
    exit;
}

if ($decision === 'reject' && $comment === '') {
    header('Location: permission.php?error=' . urlencode('Comment is required for rejection.'));
    exit;
}

$result = process_permission_decision($conn, $proposalId, current_user() ?? [], $decision, $comment);
$queryKey = $result['ok'] ? 'workflow' : 'error';
header('Location: permission.php?' . $queryKey . '=' . urlencode((string) ($result['message'] ?? 'Unknown response.')));
exit;
?>
