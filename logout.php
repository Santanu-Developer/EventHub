<?php
require_once 'auth.php';

$reason = $_GET['reason'] ?? '';
logout_user();

$query = $reason === 'timeout' ? '?timeout=1' : '?logged_out=1';
header('Location: login.php' . $query);
exit;
?>
