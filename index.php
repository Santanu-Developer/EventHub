<?php
require_once 'auth.php';

if (is_authenticated()) {
    header('Location: show_dashboard_details.php');
    exit;
}

header('Location: login.php');
exit;
