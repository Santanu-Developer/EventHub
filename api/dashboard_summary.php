<?php
require_once __DIR__ . '/common.php';

api_require_authenticated_session();

$conn = api_open_db();

$counts = [
    'event_proposals' => count_table_rows($conn, 'Event_Proposal'),
    'event_types' => count_table_rows($conn, 'Event_Type'),
    'guests' => count_table_rows($conn, 'Guest_Details'),
    'sponsors' => count_table_rows($conn, 'Sponsor_Details'),
    'rooms' => count_table_rows($conn, 'Room'),
    'users' => count_table_rows($conn, 'Users'),
    'staff' => count_table_rows($conn, 'Staff'),
    'students' => count_table_rows($conn, 'Student'),
    'departments' => count_table_rows($conn, 'Department'),
    'courses' => count_table_rows($conn, 'Courses'),
    'grounds' => count_table_rows($conn, 'Ground'),
];

$conn->close();

api_response([
    'ok' => true,
    'counts' => $counts,
    'user' => api_current_user_payload(),
]);
