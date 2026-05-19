<?php
if (PHP_SAPI === 'cli') {
    return;
}

require_once __DIR__ . '/auth.php';

$scriptName = str_replace('\\', '/', (string) ($_SERVER['SCRIPT_NAME'] ?? ''));
$currentScript = basename($scriptName);
$publicScripts = ['login.php', 'login_process.php'];
$commonScripts = [
    'index.php',
    'logout.php',
    'show_dashboard_details.php',
    'show_proposal_form.php',
    'show_proposal.php',
    'view_proposal.php',
    'event_banner.php',
    'track_proposal.php',
    'profile.php',
    'settings.php',
    'change_password.php',
    'search.php',
    'view_remarks.php',
];
$permissionScripts = ['permission.php', 'process_permission.php'];

if (str_contains($scriptName, '/api/')) {
    return;
}

if (in_array($currentScript, $publicScripts, true)) {
    return;
}

require_login();

if (in_array($currentScript, $commonScripts, true)) {
    return;
}

if (in_array($currentScript, $permissionScripts, true)) {
    require_roles(['Hod', 'Dean']);
    return;
}

require_roles(['Admin', 'Co-ordinator']);
?>
