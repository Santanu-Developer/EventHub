<?php
$canManage = is_editor_role();
$canApprove = is_permission_role();
?>
<div id="layoutSidenav_nav">
    <nav class="sb-sidenav accordion sb-sidenav-dark">
        <div class="sb-sidenav-menu">
            <div class="nav">
                <div class="sb-sidenav-menu-heading">Overview</div>
                <a class="nav-link" href="show_dashboard_details.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>Dashboard
                </a>
                <a class="nav-link" href="show_proposal_form.php">
                    <div class="sb-nav-link-icon"><i class="fas fa-file-alt"></i></div>Proposal List
                </a>

                <?php if ($canApprove): ?>
                    <div class="sb-sidenav-menu-heading">Permission</div>
                    <a class="nav-link" href="permission.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-user-check"></i></div>Permission Queue
                    </a>
                <?php endif; ?>

                <?php if ($canManage): ?>
                    <div class="sb-sidenav-menu-heading">Proposal</div>
                    <a class="nav-link" href="proposal_form.php">
                        <div class="sb-nav-link-icon"><i class="fas fa-plus-circle"></i></div>Create Proposal
                    </a>

                    <div class="sb-sidenav-menu-heading">Master</div>
                    <a class="nav-link" href="add_event.php"><i class="fas fa-calendar-alt me-2"></i>Event Types</a>
                    <a class="nav-link" href="add_guest_details.php"><i class="fas fa-user-tie me-2"></i>Guests</a>
                    <a class="nav-link" href="add_guest_payment.php"><i class="fas fa-money-check-alt me-2"></i>Guest
                        Payment</a>
                    <a class="nav-link" href="add_sponsor_details.php"><i class="fas fa-handshake me-2"></i>Sponsors</a>
                    <a class="nav-link" href="add_sponsor_payment.php"><i class="fas fa-wallet me-2"></i>Sponsor Payment</a>
                    <a class="nav-link" href="add_department_details.php"><i
                            class="fas fa-building me-2"></i>Departments</a>
                    <a class="nav-link" href="add_course_details.php"><i class="fas fa-book me-2"></i>Courses</a>
                    <a class="nav-link" href="add_room_details.php"><i class="fas fa-door-open me-2"></i>Rooms</a>
                    <a class="nav-link" href="add_room_type_details.php"><i class="fas fa-th-large me-2"></i>Room Type</a>
                    <a class="nav-link" href="add_ground_details.php"><i class="fas fa-map me-2"></i>Ground</a>
                    <a class="nav-link" href="add_media_details.php"><i class="fas fa-photo-video me-2"></i>Media</a>
                    <a class="nav-link" href="add_post_details.php"><i class="fas fa-thumbtack me-2"></i>Post</a>

                    <div class="sb-sidenav-menu-heading">Management</div>
                    <a class="nav-link" href="add_staff_details.php"><i class="fas fa-user-cog me-2"></i>Staff</a>
                    <a class="nav-link" href="add_student_details.php"><i class="fas fa-users me-2"></i>Students</a>
                    <a class="nav-link" href="add_user_details.php"><i class="fas fa-user-shield me-2"></i>Users</a>
                <?php endif; ?>

                <div class="sb-sidenav-menu-heading">Account</div>
                <a class="nav-link" href="profile.php"><i class="fas fa-id-badge me-2"></i>Profile</a>
                <a class="nav-link" href="settings.php"><i class="fas fa-sliders-h me-2"></i>Settings</a>
            </div>
        </div>
    </nav>
</div>