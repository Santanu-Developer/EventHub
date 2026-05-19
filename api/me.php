<?php
require_once __DIR__ . '/common.php';

api_require_authenticated_session();

api_response([
    'ok' => true,
    'authenticated' => true,
    'user' => api_current_user_payload(),
]);
