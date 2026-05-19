<?php
require_once __DIR__ . '/common.php';

api_require_method('POST');

if (is_authenticated()) {
    logout_user();
}

api_response([
    'ok' => true,
    'message' => 'Logged out successfully.',
]);
