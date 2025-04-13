 <!-- Sidebar Start -->
 <div id="layoutSidenav">
        <div id="layoutSidenav_nav">
            <nav class="sb-sidenav accordion sb-sidenav-dark">
                <div class="sb-sidenav-menu">
                    <div class="nav">
                        <div class="sb-sidenav-menu-heading">Proposal</div>
                        <a class="nav-link" href="show_dashboard_details.php">
                            <div class="sb-nav-link-icon"><i class="fas fa-tachometer-alt"></i></div>
                            Dashboard
                        </a>
                        
                        <div class="sb-sidenav-menu-heading">Master</div>
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseEvent">
                            <div class="sb-nav-link-icon"><i class="fas fa-calendar-alt"></i></div>
                            Event
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseEvent">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="add_event.php">Event Types</a>
                                <a class="nav-link" href="#">Event Schedule</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseGuest">
                            <div class="sb-nav-link-icon"><i class="fas fa-user-tie"></i></div>
                            Guest
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseGuest">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="add_guest_details.php">Guest Details</a>
                                <a class="nav-link" href="add_guest_payment.php">Guest Payment</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSponsor">
                            <div class="sb-nav-link-icon"><i class="fas fa-handshake"></i></div>
                            Sponsor
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseSponsor">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="add_sponsor_details.php">Sponsor Details</a>
                                <a class="nav-link" href="add_sponsor_payment.php">Sponsor Payments</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLocation">
                            <div class="sb-nav-link-icon"><i class="fas fa-map-marker-alt"></i></div>
                            Location
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseLocation">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="add_room_details.php">InCampus</a>
                                <a class="nav-link" href="add_rented_place.php">OffCampus</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link" href="add_media_details.php"><i class="fas fa-cog"></i> Media</a>
                        <a class="nav-link" href="add_post_details.php"><i class="fas fa-cog"></i> Post</a>
                        <a class="nav-link" href="add_role_priviledge.php"><i class="fas fa-cog"></i> Role_Priviledge</a>
                        <a class="nav-link" href="add_role_details.php"><i class="fas fa-cog"></i> Role</a>
                        <a class="nav-link" href="add_department_details.php"><i class="fas fa-cog"></i> Department</a>
                        <a class="nav-link" href="add_room_type_details.php"><i class="fas fa-cog"></i> Room</a>



                        <div class="sb-sidenav-menu-heading">Settings</div>
                        <a class="nav-link" href="add_staff_details.php"><i class="fas fa-cog"></i> Staff</a>
                        <a class="nav-link" href="add_student_details.php"><i class="fas fa-users"></i> Students</a>
                        <a class="nav-link" href="add_user_details.php"><i class="fas fa-user-shield"></i> Users</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Sidebar End -->
