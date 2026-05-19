<?php
require_once __DIR__ . '/common.php';

$conn = api_open_db();
$databaseOk = false;
$result = $conn->query('SELECT 1 AS ok');
if ($result instanceof mysqli_result) {
    $databaseOk = (bool) ($result->fetch_assoc()['ok'] ?? false);
    $result->close();
}
$conn->close();

api_response([
    'ok' => true,
    'app' => 'PLAINIT',
    'base_url' => api_base_url(),
    'database' => $databaseOk ? 'connected' : 'unknown',
    'authenticated' => is_authenticated() && !has_timed_out(),
    'server_time' => date(DATE_ATOM),
]);
