<?php
require_once __DIR__ . '/helpers.php';

function master_crud_normalize(mixed $value): string
{
    return trim(html_entity_decode((string) ($value ?? ''), ENT_QUOTES | ENT_HTML5, 'UTF-8'));
}

function master_crud_fixed_options(array $values): array
{
    return array_map(
        static fn(string $value): array => ['value' => $value, 'label' => $value],
        $values
    );
}

function master_crud_query_options(mysqli $conn, string $query): array
{
    $result = $conn->query($query);
    if (!$result instanceof mysqli_result) {
        return [];
    }

    $options = [];
    while ($row = $result->fetch_assoc()) {
        $value = (string) ($row['value'] ?? '');
        $label = (string) ($row['label'] ?? $value);
        $options[] = ['value' => $value, 'label' => $label];
    }

    $result->close();
    return $options;
}

function master_crud_field_options(mysqli $conn, array $field): array
{
    if (isset($field['options']) && is_array($field['options'])) {
        return $field['options'];
    }

    if (!empty($field['options_query'])) {
        return master_crud_query_options($conn, (string) $field['options_query']);
    }

    return [];
}

function master_crud_config(string $entity): array
{
    $roles = master_crud_fixed_options(['Admin', 'Co-ordinator', 'Hod', 'Dean', 'Chairman']);
    $activeInactive = master_crud_fixed_options(['Active', 'Inactive']);
    $completeDue = master_crud_fixed_options(['Complete', 'Due']);
    $yesNo = master_crud_fixed_options(['Yes', 'No']);
    $courseStatus = master_crud_fixed_options(['ACTIVE', 'INACTIVE']);

    $configs = [
        'course_details' => [
            'label' => 'Course Details',
            'table' => 'Courses',
            'redirect' => 'add_course_details.php',
            'keys' => [
                ['param' => 'ID', 'column' => 'id'],
            ],
            'fields' => [
                ['column' => 'Course_Name', 'label' => 'Course Name', 'type' => 'text', 'required' => true],
                ['column' => 'Status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => $courseStatus],
            ],
        ],
        'ground_details' => [
            'label' => 'Ground Details',
            'table' => 'Ground',
            'redirect' => 'add_ground_details.php',
            'keys' => [
                ['param' => 'ID', 'column' => 'Id'],
            ],
            'fields' => [
                ['column' => 'Ground_Name', 'label' => 'Ground Name', 'type' => 'text', 'required' => true],
                ['column' => 'Status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => $activeInactive],
            ],
        ],
        'department_details' => [
            'label' => 'Department Details',
            'table' => 'Department',
            'redirect' => 'add_department_details.php',
            'keys' => [
                ['param' => 'Department', 'column' => 'Department'],
            ],
            'fields' => [
                ['column' => 'Department', 'label' => 'Department Name', 'type' => 'text', 'required' => true],
                ['column' => 'HOD', 'label' => 'HOD Name', 'type' => 'text', 'required' => true],
            ],
        ],
        'guest_details' => [
            'label' => 'Guest Details',
            'table' => 'Guest_Details',
            'redirect' => 'add_guest_details.php',
            'keys' => [
                ['param' => 'Contact', 'column' => 'Contact'],
            ],
            'fields' => [
                ['column' => 'Guest_Name', 'label' => 'Guest Name', 'type' => 'text', 'required' => true],
                ['column' => 'Designation', 'label' => 'Designation', 'type' => 'text', 'required' => true],
                ['column' => 'Organization', 'label' => 'Organization', 'type' => 'text', 'required' => true],
                ['column' => 'Dept', 'label' => 'Department', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Department AS value, Department AS label FROM Department ORDER BY Department'],
                ['column' => 'Qualification', 'label' => 'Qualification', 'type' => 'text', 'required' => true],
                ['column' => 'Contact', 'label' => 'Contact', 'type' => 'text', 'required' => true],
                ['column' => 'Email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ],
        ],
        'guest_payment' => [
            'label' => 'Guest Payment',
            'table' => 'Guest_Payment',
            'redirect' => 'add_guest_payment.php',
            'keys' => [
                ['param' => 'Guest_Name', 'column' => 'Guest_Name'],
                ['param' => 'Payment', 'column' => 'Payment'],
                ['param' => 'Status', 'column' => 'Status'],
            ],
            'fields' => [
                ['column' => 'Guest_Name', 'label' => 'Guest Name', 'type' => 'text', 'required' => true],
                ['column' => 'Payment', 'label' => 'Payment', 'type' => 'number', 'required' => true, 'step' => '0.01'],
                ['column' => 'Status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => $completeDue],
            ],
        ],
        'post_details' => [
            'label' => 'Post Details',
            'table' => 'Post',
            'redirect' => 'add_post_details.php',
            'keys' => [
                ['param' => 'Post_Name', 'column' => 'Post_Name'],
            ],
            'fields' => [
                ['column' => 'Post_Name', 'label' => 'Post Name', 'type' => 'text', 'required' => true],
                ['column' => 'Status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => $activeInactive],
            ],
        ],
        'rented_place' => [
            'label' => 'Rented Place Details',
            'table' => 'Rented_Place',
            'redirect' => 'add_rented_place.php',
            'keys' => [
                ['param' => 'Name', 'column' => 'Name'],
            ],
            'fields' => [
                ['column' => 'Name', 'label' => 'Place Name', 'type' => 'text', 'required' => true],
                ['column' => 'Address', 'label' => 'Address', 'type' => 'textarea', 'required' => true, 'wrapper_class' => 'col-12'],
                ['column' => 'Contact', 'label' => 'Contact', 'type' => 'text', 'required' => true],
                ['column' => 'Rent', 'label' => 'Rent', 'type' => 'number', 'required' => true, 'step' => '0.01'],
                ['column' => 'Capacity', 'label' => 'Capacity', 'type' => 'number', 'required' => true],
                ['column' => 'Booking_Date', 'label' => 'Booking Date', 'type' => 'date', 'required' => true],
                ['column' => 'Booked_By', 'label' => 'Booked By', 'type' => 'text', 'required' => true],
            ],
        ],
        'role_details' => [
            'label' => 'Role Details',
            'table' => 'Role',
            'redirect' => 'add_role_details.php',
            'keys' => [
                ['param' => 'Role_Name', 'column' => 'Role_Name'],
            ],
            'fields' => [
                ['column' => 'Role_Name', 'label' => 'Role Name', 'type' => 'text', 'required' => true],
                ['column' => 'Role_Status', 'label' => 'Role Status', 'type' => 'text', 'required' => false, 'blank_as_null' => true],
            ],
        ],
        'role_privilege' => [
            'label' => 'Role Privilege',
            'table' => 'RolePrivilege',
            'redirect' => 'add_role_priviledge.php',
            'keys' => [
                ['param' => 'Role_Name', 'column' => 'Role_Name'],
            ],
            'fields' => [
                ['column' => 'Role_Name', 'label' => 'Role Name', 'type' => 'select', 'required' => true, 'options' => $roles],
                ['column' => 'Privilege', 'label' => 'Privilege', 'type' => 'text', 'required' => true],
            ],
        ],
        'room_type_details' => [
            'label' => 'Room Type Details',
            'table' => 'Room_Type',
            'redirect' => 'add_room_type_details.php',
            'keys' => [
                ['param' => 'Room_Type', 'column' => 'Room_Type'],
            ],
            'fields' => [
                ['column' => 'Room_Type', 'label' => 'Room Type', 'type' => 'text', 'required' => true],
            ],
        ],
        'room_details' => [
            'label' => 'Room Details',
            'table' => 'Room',
            'redirect' => 'add_room_details.php',
            'keys' => [
                ['param' => 'Room_No', 'column' => 'Room_No'],
            ],
            'fields' => [
                ['column' => 'Building_No', 'label' => 'Building No', 'type' => 'number', 'required' => true],
                ['column' => 'Room_No', 'label' => 'Room No', 'type' => 'number', 'required' => true],
                ['column' => 'Building_Name', 'label' => 'Building Name', 'type' => 'text', 'required' => true],
                ['column' => 'Room_Type', 'label' => 'Room Type', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Room_Type AS value, Room_Type AS label FROM Room_Type ORDER BY Room_Type'],
                ['column' => 'Room_Capacity', 'label' => 'Room Capacity', 'type' => 'number', 'required' => true],
            ],
        ],
        'sponsor_details' => [
            'label' => 'Sponsor Details',
            'table' => 'Sponsor_Details',
            'redirect' => 'add_sponsor_details.php',
            'keys' => [
                ['param' => 'Id', 'column' => 'Id'],
            ],
            'fields' => [
                ['column' => 'Name', 'label' => 'Sponsor Name', 'type' => 'text', 'required' => true],
                ['column' => 'Organization', 'label' => 'Organization', 'type' => 'text', 'required' => true],
                ['column' => 'ALL_Status', 'label' => 'All Status', 'type' => 'select', 'required' => true, 'options' => $yesNo],
                ['column' => 'Contact1', 'label' => 'Contact 1', 'type' => 'text', 'required' => true],
                ['column' => 'Contact2', 'label' => 'Contact 2', 'type' => 'text', 'required' => false, 'blank_as_null' => true],
                ['column' => 'Email', 'label' => 'Email', 'type' => 'email', 'required' => true],
            ],
        ],
        'sponsor_payment' => [
            'label' => 'Sponsor Payment',
            'table' => 'Sponsor_Amount',
            'redirect' => 'add_sponsor_payment.php',
            'keys' => [
                ['param' => 'Sponsor_Name', 'column' => 'Sponsor_Name'],
                ['param' => 'Event_Name', 'column' => 'Event_Name'],
                ['param' => 'Date', 'column' => 'Date'],
            ],
            'fields' => [
                ['column' => 'Sponsor_Name', 'label' => 'Sponsor Name', 'type' => 'text', 'required' => true],
                ['column' => 'Event_Name', 'label' => 'Event Name', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Event_Type AS value, Event_Type AS label FROM Event_Type ORDER BY Event_Type'],
                ['column' => 'Sponsor_Amount', 'label' => 'Sponsor Amount', 'type' => 'number', 'required' => true, 'step' => '0.01'],
                ['column' => 'Date', 'label' => 'Payment Date', 'type' => 'date', 'required' => true],
            ],
        ],
        'staff_details' => [
            'label' => 'Staff Details',
            'table' => 'Staff',
            'redirect' => 'add_staff_details.php',
            'keys' => [
                ['param' => 'ID', 'column' => 'ID'],
            ],
            'fields' => [
                ['column' => 'Name', 'label' => 'Staff Name', 'type' => 'text', 'required' => true],
                ['column' => 'Dept_Name', 'label' => 'Department', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Department AS value, Department AS label FROM Department ORDER BY Department'],
                ['column' => 'Designation', 'label' => 'Designation', 'type' => 'text', 'required' => true],
                ['column' => 'Contact', 'label' => 'Contact', 'type' => 'text', 'required' => true],
                ['column' => 'Email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['column' => 'Post', 'label' => 'Post', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Post_Name AS value, Post_Name AS label FROM Post ORDER BY Post_Name'],
            ],
        ],
        'student_details' => [
            'label' => 'Student Details',
            'table' => 'Student',
            'redirect' => 'add_student_details.php',
            'keys' => [
                ['param' => 'Id', 'column' => 'Id'],
            ],
            'fields' => [
                ['column' => 'Name', 'label' => 'Student Name', 'type' => 'text', 'required' => true],
                ['column' => 'Dept_Name', 'label' => 'Department', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Department AS value, Department AS label FROM Department ORDER BY Department'],
                ['column' => 'Batch', 'label' => 'Batch', 'type' => 'number', 'required' => true],
                ['column' => 'Section', 'label' => 'Section', 'type' => 'text', 'required' => true],
                ['column' => 'Contact1', 'label' => 'Contact 1', 'type' => 'text', 'required' => true],
                ['column' => 'Contact2', 'label' => 'Contact 2', 'type' => 'text', 'required' => false, 'blank_as_null' => true],
                ['column' => 'Email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['column' => 'Post', 'label' => 'Post', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Post_Name AS value, Post_Name AS label FROM Post ORDER BY Post_Name'],
            ],
        ],
        'user_details' => [
            'label' => 'User Details',
            'table' => 'Users',
            'redirect' => 'add_user_details.php',
            'keys' => [
                ['param' => 'User_name', 'column' => 'User_name'],
            ],
            'fields' => [
                ['column' => 'User_name', 'label' => 'Username', 'type' => 'text', 'required' => true],
                ['column' => 'Pass', 'label' => 'New Password', 'type' => 'password', 'required' => false, 'keep_if_blank' => true, 'hash' => true, 'help' => 'Leave blank to keep the current password.'],
                ['column' => 'Role', 'label' => 'Role', 'type' => 'select', 'required' => true, 'options' => $roles],
                ['column' => 'Dept', 'label' => 'Department', 'type' => 'select', 'required' => true, 'options_query' => 'SELECT Department AS value, Department AS label FROM Department ORDER BY Department'],
                ['column' => 'Email', 'label' => 'Email', 'type' => 'email', 'required' => true],
                ['column' => 'Contact', 'label' => 'Contact', 'type' => 'text', 'required' => true],
                ['column' => 'Status', 'label' => 'Status', 'type' => 'select', 'required' => true, 'options' => $activeInactive],
            ],
        ],
    ];

    if (!isset($configs[$entity])) {
        throw new InvalidArgumentException('Unknown CRUD entity: ' . $entity);
    }

    return $configs[$entity];
}
