<?php
include 'db.php';
require_once 'helpers.php';
if ($_SERVER['REQUEST_METHOD'] !== 'POST') { header('Location: settings.php#security-settings'); exit; }
$currentUser = current_user();
$username = (string) ($currentUser['username'] ?? '');
$currentPassword = trim((string) ($_POST['current_password'] ?? ''));
$newPassword = trim((string) ($_POST['new_password'] ?? ''));
$confirmPassword = trim((string) ($_POST['confirm_password'] ?? ''));
if ($currentPassword === '' || $newPassword === '' || $confirmPassword === '') { header('Location: settings.php?password=missing#security-settings'); exit; }
if ($newPassword !== $confirmPassword) { header('Location: settings.php?password=mismatch#security-settings'); exit; }
if (strlen($newPassword) < 8) { header('Location: settings.php?password=short#security-settings'); exit; }
$user = fetch_user_by_username($conn, $username);
if (!$user || !verify_user_password($currentPassword, (string) $user['Pass'])) { header('Location: settings.php?password=invalid#security-settings'); exit; }
$newHash = password_hash($newPassword, PASSWORD_DEFAULT);
$stmt = $conn->prepare('UPDATE Users SET Pass = ? WHERE User_name = ? LIMIT 1');
if (!$stmt) { header('Location: settings.php?password=failed#security-settings'); exit; }
$stmt->bind_param('ss', $newHash, $username);
$updated = $stmt->execute();
$stmt->close();
header('Location: settings.php?password=' . ($updated ? 'updated' : 'failed') . '#security-settings');
exit;
?>
