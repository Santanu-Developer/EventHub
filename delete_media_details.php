<?php
include 'db.php';

$mediaType = trim((string) ($_GET['Media_Type'] ?? ''));

if ($mediaType === '') {
    $conn->close();
    header('Location: add_media_details.php?type=danger&message=' . urlencode('No media type was provided for deletion.'));
    exit;
}

$stmt = $conn->prepare('DELETE FROM Media WHERE Media_Type = ?');

if (!$stmt) {
    $conn->close();
    header('Location: add_media_details.php?type=danger&message=' . urlencode('Could not prepare the delete query.'));
    exit;
}

$stmt->bind_param('s', $mediaType);
$ok = $stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();
$conn->close();

if (!$ok) {
    header('Location: add_media_details.php?type=danger&message=' . urlencode('Failed to delete the media record.'));
    exit;
}

if ($affected < 1) {
    header('Location: add_media_details.php?type=danger&message=' . urlencode('No matching media record was found to delete.'));
    exit;
}

header('Location: add_media_details.php?message=' . urlencode('Media deleted successfully.'));
exit;
