<?php
include 'db.php';

$eventId = isset($_POST['event_id']) ? (int) $_POST['event_id'] : 0;
$fieldName = trim((string) ($_POST['field_name'] ?? 'General'));
$remark = trim((string) ($_POST['remark'] ?? ''));

if ($eventId <= 0 || $remark === '') {
    http_response_code(400);
    echo 'Missing event_id or remark.';
    exit;
}

$stmt = $conn->prepare(
    'INSERT INTO Proposal_Remarks (event_id, field_name, remark) VALUES (?, ?, ?)'
);

if (!$stmt) {
    http_response_code(500);
    echo 'Failed to prepare remark insert.';
    exit;
}

$stmt->bind_param('iss', $eventId, $fieldName, $remark);

if ($stmt->execute()) {
    echo 'Remark inserted successfully.';
} else {
    http_response_code(500);
    echo 'Failed to save remark.';
}

$stmt->close();
?>
