<?php
function h($value): string
{
    return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES, 'UTF-8');
}

function request_value(string $key, string $default = ''): string
{
    return isset($_POST[$key]) ? trim((string) $_POST[$key]) : $default;
}

function nullable_value(string $key): ?string
{
    $value = request_value($key);
    return $value === '' ? null : $value;
}

function normalize_list(string $key): string
{
    if (!isset($_POST[$key]) || !is_array($_POST[$key])) { return ''; }
    $items = array_map(static fn($item) => trim((string) $item), $_POST[$key]);
    $items = array_values(array_filter($items, static fn($item) => $item !== ''));
    return implode(',', $items);
}

function fetch_proposal(mysqli $conn, int $id): ?array
{
    $stmt = $conn->prepare('SELECT * FROM Event_Proposal WHERE id = ?');
    if (!$stmt) { return null; }
    $stmt->bind_param('i', $id);
    $stmt->execute();
    $result = $stmt->get_result();
    $proposal = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $proposal ?: null;
}

function fetch_user_by_username(mysqli $conn, string $username): ?array
{
    $stmt = $conn->prepare('SELECT * FROM Users WHERE User_name = ? LIMIT 1');
    if (!$stmt) { return null; }
    $stmt->bind_param('s', $username);
    $stmt->execute();
    $result = $stmt->get_result();
    $user = $result ? $result->fetch_assoc() : null;
    $stmt->close();
    return $user ?: null;
}

function verify_user_password(string $plainPassword, string $storedPassword): bool
{
    return $storedPassword !== '' && (password_verify($plainPassword, $storedPassword) || hash_equals($storedPassword, $plainPassword));
}

function count_table_rows(mysqli $conn, string $table): int
{
    $allowedTables = ['Event_Proposal', 'Event_Type', 'Guest_Details', 'Sponsor_Details', 'Room', 'Users', 'Staff', 'Student', 'Department', 'Courses', 'Ground'];
    if (!in_array($table, $allowedTables, true)) { return 0; }
    $result = $conn->query("SELECT COUNT(*) AS total FROM `{$table}`");
    if (!$result) { return 0; }
    $row = $result->fetch_assoc();
    return (int) ($row['total'] ?? 0);
}
?>
