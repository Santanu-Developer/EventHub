<?php
require_once __DIR__ . '/common.php';

api_require_method('POST');

if (is_authenticated() && !has_timed_out()) {
    api_response([
        'ok' => true,
        'message' => 'Already logged in.',
        'user' => api_current_user_payload(),
    ]);
}

$payload = api_input();
$role = trim((string) ($payload['role'] ?? ''));
$username = trim((string) ($payload['username'] ?? ''));
$password = (string) ($payload['password'] ?? '');

if ($role === '' || $username === '' || $password === '') {
    api_error('Role, username, and password are required.', 422);
}

$conn = api_open_db();
$stmt = $conn->prepare('SELECT User_name, Pass, Role, Status, Dept, Email, Contact FROM Users WHERE User_name = ? AND Role = ? LIMIT 1');

if (!$stmt) {
    $conn->close();
    api_error('Could not prepare login query.', 500);
}

$stmt->bind_param('ss', $username, $role);
$stmt->execute();
$result = $stmt->get_result();
$user = $result ? $result->fetch_assoc() : null;
$stmt->close();
$conn->close();

if (!$user) {
    api_error('Invalid role, username, or password.', 401);
}

if (($user['Status'] ?? '') !== 'Active') {
    api_error('This account is inactive.', 403);
}

if (!verify_user_password($password, (string) ($user['Pass'] ?? ''))) {
    api_error('Invalid role, username, or password.', 401);
}

login_user($user);

api_response([
    'ok' => true,
    'message' => 'Login successful.',
    'user' => api_current_user_payload(),
]);
