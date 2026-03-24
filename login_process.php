<?php
define('AUTH_BYPASS', true);
require_once 'auth.php';
require_guest();
include 'db.php';
require_once 'helpers.php';
$role = trim((string) ($_POST['role'] ?? ''));
$username = trim((string) ($_POST['username'] ?? ''));
$password = (string) ($_POST['password'] ?? '');
$redirect = trim((string) ($_POST['redirect'] ?? 'show_dashboard_details.php'));
$errorRedirect = 'Location: login.php?error=invalid' . ($role !== '' ? '&role=' . urlencode($role) : '');
if ($role === '' || $username === '' || $password === '') { header($errorRedirect); exit; }
$stmt = $conn->prepare('SELECT User_name, Pass, Role, Status, Dept, Email, Contact FROM Users WHERE User_name = ? AND Role = ? LIMIT 1');
if (!$stmt) { header($errorRedirect); exit; }
$stmt->bind_param('ss', $username, $role);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();
if (!$user) { header($errorRedirect); exit; }
if (($user['Status'] ?? '') !== 'Active') { header('Location: login.php?error=inactive&role=' . urlencode($role)); exit; }
if (!verify_user_password($password, (string) $user['Pass'])) { header($errorRedirect); exit; }
login_user($user);
if ($redirect === '' || preg_match('/^(https?:)?\/\//i', $redirect) || str_contains($redirect, 'login.php') || str_contains($redirect, 'login_process.php') || str_contains($redirect, 'logout.php')) { $redirect = 'show_dashboard_details.php'; }
header('Location: ' . $redirect);
exit;
?>
