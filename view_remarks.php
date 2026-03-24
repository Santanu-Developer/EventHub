<?php
include 'db.php';
require_once 'helpers.php';

$eventId = isset($_GET['event_id']) ? (int) $_GET['event_id'] : 0;

if ($eventId <= 0) {
    echo 'Event ID not provided.';
    exit;
}

$stmt = $conn->prepare(
    'SELECT field_name, remark, created_at FROM Proposal_Remarks WHERE event_id = ? ORDER BY created_at DESC, id DESC'
);

if (!$stmt) {
    echo 'Unable to load remarks right now.';
    exit;
}

$stmt->bind_param('i', $eventId);
$stmt->execute();
$result = $stmt->get_result();

if (!$result || $result->num_rows === 0) {
    echo 'No remarks found.';
    $stmt->close();
    exit;
}

while ($row = $result->fetch_assoc()) {
    echo '<div class="border-bottom py-2">';
    echo '<div class="fw-semibold">' . h($row['field_name']) . '</div>';
    echo '<div>' . nl2br(h($row['remark'])) . '</div>';
    echo '<div class="text-muted small">' . h($row['created_at']) . '</div>';
    echo '</div>';
}

$stmt->close();
?>
