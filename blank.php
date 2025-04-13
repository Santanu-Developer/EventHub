<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Event Management Dashboard</title>

    <!-- CSS Links -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="css/styles.css" rel="stylesheet" />
    
    <!-- FontAwesome Icons -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
</head>

<body class="sb-nav-fixed">
    
    <!-- Navbar Start -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.html">Event Proposal</a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars"></i>
        </button>
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="Search..." />
                <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
            </div>
        </form>
        <ul class="navbar-nav ms-auto me-3">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" id="navbarDropdown" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user fa-fw"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li><a class="dropdown-item" href="#">Settings</a></li>
                    <li><a class="dropdown-item" href="#">Activity Log</a></li>
                    <li><hr class="dropdown-divider" /></li>
                    <li><a class="dropdown-item" href="#">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <!-- Navbar End -->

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
                                <a class="nav-link" href="./show_event.php">Event Details</a>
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
                                <a class="nav-link" href="./show_guest_details.php">Guest Details</a>
                                <a class="nav-link" href="#">Guest Payment</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseSponsor">
                            <div class="sb-nav-link-icon"><i class="fas fa-handshake"></i></div>
                            Sponsor
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseSponsor">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="#">Sponsor Details</a>
                                <a class="nav-link" href="#">Sponsor Payments</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link collapsed" href="#" data-bs-toggle="collapse" data-bs-target="#collapseLocation">
                            <div class="sb-nav-link-icon"><i class="fas fa-map-marker-alt"></i></div>
                            Location
                            <div class="sb-sidenav-collapse-arrow"><i class="fas fa-angle-down"></i></div>
                        </a>
                        <div class="collapse" id="collapseLocation">
                            <nav class="sb-sidenav-menu-nested nav">
                                <a class="nav-link" href="#">InCampus</a>
                                <a class="nav-link" href="#">OffCampus</a>
                            </nav>
                        </div>
                        
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Media</a>
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Post</a>
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Role_Priviledge</a>


                        <div class="sb-sidenav-menu-heading">Settings</div>
                        <a class="nav-link" href="#"><i class="fas fa-cog"></i> Stuff</a>
                        <a class="nav-link" href="#"><i class="fas fa-users"></i> Students</a>
                        <a class="nav-link" href="#"><i class="fas fa-user-shield"></i> Users</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Sidebar End -->

    <!-- Logout Button -->
    <div class="d-grid gap-2 d-md-block text-center mt-3">
        <button class="btn btn-outline-secondary" type="button">LOGOUT</button>
    </div>

    <!-- JavaScript Files -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="js/scripts.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Chart.js/2.8.0/Chart.min.js"></script>
    <script src="assets/demo/chart-area-demo.js"></script>
    <script src="assets/demo/chart-bar-demo.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js"></script>
    <script src="js/datatables-simple-demo.js"></script>
    
</body>
</html>
