<?php
include 'db.php';
require_once 'workflow_helpers.php';

$proposalId = isset($_GET['id']) ? (int) $_GET['id'] : 0;
$redirectMode = trim((string) ($_GET['return'] ?? 'detail'));
$result = ['ok' => false, 'message' => 'Invalid proposal request.'];

if ($proposalId > 0) {
    $result = dispatch_proposal_to_next_role($conn, $proposalId, current_user() ?? []);
}

$queryKey = $result['ok'] ? 'workflow' : 'error';
$queryValue = urlencode((string) ($result['message'] ?? 'Unknown response.'));

if ($redirectMode === 'list') {
    header('Location: show_proposal_form.php?' . $queryKey . '=' . $queryValue);
    exit;
}

header('Location: view_proposal.php?id=' . $proposalId . '&' . $queryKey . '=' . $queryValue);
exit;
?>
