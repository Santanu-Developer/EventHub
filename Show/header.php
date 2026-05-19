<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Event Management Dashboard</title>

    <!-- CSS Links -->
    <link href="css/styles.css?v=20260405b" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- FontAwesome Icons -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <style>
        .sb-sidenav-toggled #layoutSidenav #layoutSidenav_content:before { display: none !important; }
        .mobile-sidenav-overlay { position: fixed; inset: 56px 0 0 0; background: rgba(15, 23, 42, 0.46); backdrop-filter: blur(2px); opacity: 0; pointer-events: none; transition: opacity 0.2s ease-in-out; z-index: 1037; }
        body.mobile-nav-open { overflow: hidden; overscroll-behavior: contain; }
        body.mobile-nav-open .mobile-sidenav-overlay { opacity: 1; pointer-events: auto; }
        @media (max-width: 991.98px) {
            #sidebarToggle { min-width: 44px; min-height: 44px; display: inline-flex; align-items: center; justify-content: center; border-radius: 14px; margin-right: 0.75rem !important; }
            .sb-sidenav .sb-sidenav-menu .nav { gap: 0.18rem; padding: 0.55rem 0; }
            .sb-sidenav .sb-sidenav-menu .nav .nav-link { min-height: 48px; display: flex; align-items: center; border-radius: 14px; margin: 0 0.5rem; padding: 0.85rem 0.95rem; }
            .sb-sidenav .sb-sidenav-menu .nav .sb-sidenav-menu-heading { padding: 0.9rem 1rem 0.45rem; letter-spacing: 0.08em; }
        }
    </style>
</head>
<body class="sb-nav-fixed">

    <!-- Navbar Start -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="index.php">Event Proposal</a>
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
                    <li><a class="dropdown-item" href="login.html">Logout</a></li>
                </ul>
            </li>
        </ul>
    </nav>
    <div id="mobileSidenavOverlay" class="mobile-sidenav-overlay" hidden></div>
    <!-- Logout Button -->
    <!-- <div class="d-grid gap-2 d-md-block text-center mt-3">
        <button class="btn btn-outline-secondary" type="button">LOGOUT</button>
    </div> -->

    <!-- Navbar End -->
