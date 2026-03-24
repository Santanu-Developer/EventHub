<?php
const IDLE_TIMEOUT_SECONDS = 180;

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

function is_authenticated(): bool
{
    return !empty($_SESSION['auth_user']);
}

function current_user(): ?array
{
    return $_SESSION['auth_user'] ?? null;
}

function current_role(): string
{
    return (string) (current_user()['role'] ?? '');
}

function role_equals(string $actual, string $expected): bool
{
    return strcasecmp(trim($actual), trim($expected)) === 0;
}

function has_any_role(array $roles): bool
{
    if (!is_authenticated()) {
        return false;
    }

    $actualRole = current_role();
    foreach ($roles as $role) {
        if (role_equals($actualRole, (string) $role)) {
            return true;
        }
    }

    return false;
}

function is_editor_role(): bool
{
    return has_any_role(['Admin', 'Co-ordinator']);
}

function is_permission_role(): bool
{
    return has_any_role(['Hod', 'Dean']);
}

function is_view_only_role(): bool
{
    return has_any_role(['Hod', 'Dean', 'Chairman']);
}

function touch_session_activity(): void
{
    $_SESSION['last_activity'] = time();
}

function has_timed_out(): bool
{
    if (!is_authenticated()) {
        return false;
    }

    $lastActivity = (int) ($_SESSION['last_activity'] ?? 0);
    return $lastActivity > 0 && (time() - $lastActivity) > IDLE_TIMEOUT_SECONDS;
}

function login_user(array $user): void
{
    session_regenerate_id(true);
    $_SESSION['auth_user'] = [
        'username' => $user['User_name'] ?? '',
        'role' => $user['Role'] ?? '',
        'status' => $user['Status'] ?? '',
        'department' => $user['Dept'] ?? '',
        'email' => $user['Email'] ?? '',
        'contact' => $user['Contact'] ?? '',
    ];
    touch_session_activity();
}

function logout_user(): void
{
    $_SESSION = [];

    if (ini_get('session.use_cookies')) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }

    session_destroy();
}

function redirect_to_login(?string $reason = null): void
{
    $requestedPath = $_SERVER['REQUEST_URI'] ?? 'index.php';
    $query = 'redirect=' . urlencode($requestedPath);

    if ($reason === 'timeout') {
        $query .= '&timeout=1';
    }

    header('Location: login.php?' . $query);
    exit;
}

function require_login(): void
{
    if (!is_authenticated()) {
        redirect_to_login();
    }

    if (has_timed_out()) {
        logout_user();
        redirect_to_login('timeout');
    }

    touch_session_activity();
}

function require_guest(): void
{
    if (is_authenticated() && !has_timed_out()) {
        header('Location: show_dashboard_details.php');
        exit;
    }
}

function require_roles(array $roles): void
{
    require_login();

    if (!has_any_role($roles)) {
        http_response_code(403);
        echo '<div style="padding:24px;font-family:Segoe UI,sans-serif;">Access denied for this role.</div>';
        exit;
    }
}
?>

