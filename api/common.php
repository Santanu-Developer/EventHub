<?php
require_once __DIR__ . '/../auth.php';
require_once __DIR__ . '/../helpers.php';

header('Content-Type: application/json; charset=utf-8');

function api_response(array $payload, int $status = 200): never
{
    http_response_code($status);
    echo json_encode($payload, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
    exit;
}

function api_error(string $message, int $status = 400, array $extra = []): never
{
    api_response(array_merge([
        'ok' => false,
        'message' => $message,
    ], $extra), $status);
}

function api_input(): array
{
    $raw = file_get_contents('php://input');
    if ($raw !== false && trim($raw) !== '') {
        $decoded = json_decode($raw, true);
        if (is_array($decoded)) {
            return $decoded;
        }
    }

    return $_POST;
}

function api_require_method(string $method): void
{
    $currentMethod = strtoupper((string) ($_SERVER['REQUEST_METHOD'] ?? 'GET'));
    if ($currentMethod !== strtoupper($method)) {
        api_error('Method not allowed.', 405, ['expected' => strtoupper($method)]);
    }
}

function api_base_url(): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $host = $_SERVER['HTTP_HOST'] ?? 'localhost';
    $scriptDir = str_replace('\\', '/', dirname((string) ($_SERVER['SCRIPT_NAME'] ?? '/Test_extracted/Test/api/common.php')));
    $scriptDir = preg_replace('#/api$#', '', rtrim($scriptDir, '/.'));

    return $scheme . '://' . $host . ($scriptDir !== '' ? $scriptDir : '/Test_extracted/Test');
}

function api_current_user_payload(): ?array
{
    $user = current_user();
    if (!$user) {
        return null;
    }

    return [
        'username' => (string) ($user['username'] ?? ''),
        'role' => (string) ($user['role'] ?? ''),
        'status' => (string) ($user['status'] ?? ''),
        'department' => (string) ($user['department'] ?? ''),
        'email' => (string) ($user['email'] ?? ''),
        'contact' => (string) ($user['contact'] ?? ''),
    ];
}

function api_open_db(): mysqli
{
    $servername = getenv('DB_HOST') ?: '127.0.0.1';
    $username = getenv('DB_USER') ?: 'root';
    $password = getenv('DB_PASS') ?: '';
    $dbname = getenv('DB_NAME') ?: 'event';

    $conn = @new mysqli($servername, $username, $password, $dbname);

    if ($conn->connect_error) {
        api_error('Database connection failed.', 500, ['details' => $conn->connect_error]);
    }

    $conn->set_charset('utf8mb4');
    return $conn;
}

function api_require_authenticated_session(): void
{
    if (!is_authenticated()) {
        api_error('Authentication required.', 401);
    }

    if (has_timed_out()) {
        logout_user();
        api_error('Session expired.', 401, ['timed_out' => true]);
    }

    touch_session_activity();
}
