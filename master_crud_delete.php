<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/master_crud_config.php';

if (!defined('MASTER_CRUD_ENTITY')) {
    http_response_code(500);
    exit('Missing MASTER_CRUD_ENTITY.');
}

$config = master_crud_config(MASTER_CRUD_ENTITY);

function master_crud_delete_redirect(string $url, string $message): never
{
    echo '<script>';
    echo 'alert(' . json_encode($message, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ');';
    echo 'window.location.href=' . json_encode($url, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) . ';';
    echo '</script>';
    exit;
}

function master_crud_delete_keys(array $keys): array
{
    $values = [];
    foreach ($keys as $key) {
        $param = (string) ($key['param'] ?? '');
        $values[$param] = master_crud_normalize($_GET[$param] ?? '');
    }

    return $values;
}

function master_crud_delete_where(array $keys): string
{
    return implode(
        ' AND ',
        array_map(
            static fn(array $key): string => $key['column'] . ' = ?',
            $keys
        )
    );
}

$keyValues = master_crud_delete_keys($config['keys']);

foreach ($keyValues as $value) {
    if ($value === '') {
        $conn->close();
        master_crud_delete_redirect($config['redirect'], 'Missing record key for deletion.');
    }
}

$sql = 'DELETE FROM ' . $config['table'] . ' WHERE ' . master_crud_delete_where($config['keys']);
$stmt = $conn->prepare($sql);

if (!$stmt) {
    $conn->close();
    master_crud_delete_redirect($config['redirect'], 'Could not prepare the delete query.');
}

$params = array_values($keyValues);
$types = str_repeat('s', count($params));
$stmt->bind_param($types, ...$params);
$ok = $stmt->execute();
$affected = $stmt->affected_rows;
$stmt->close();
$conn->close();

if (!$ok) {
    master_crud_delete_redirect($config['redirect'], 'Failed to delete the record.');
}

if ($affected < 1) {
    master_crud_delete_redirect($config['redirect'], 'No matching record was found to delete.');
}

master_crud_delete_redirect($config['redirect'], $config['label'] . ' deleted successfully.');
