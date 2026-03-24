<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Event Management Dashboard</title>

    <!-- Google Font -->
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">

    <!-- CSS Links -->
    <link href="css/styles.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />

    <!-- FontAwesome Icons -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>

    <style>
        .dataTable-dropdown {
            display: none !important;
        }

        .dataTable-top {
            display: flex;
            justify-content: flex-end;
            align-items: center;
            margin-bottom: 10px;
        }

        .dataTable-search input {
            padding: 6px 12px;
            font-size: 14px;
            border: 1px solid #ccc;
            border-radius: 4px;
        }

        /* Sidebar search result box */
        #sidebarSearchResults {
            position: absolute;
            z-index: 1050;
            background-color: white;
            box-shadow: 0 2px 6px rgba(0, 0, 0, 0.2);
            max-height: 300px;
            overflow-y: auto;
            width: 300px;
            margin-top: 5px;
            display: none;
        }

        #sidebarSearchResults a.nav-link {
            padding: 10px;
            display: block;
            color: #000;
            text-decoration: none;
        }

        #sidebarSearchResults a.nav-link:hover {
            background-color: #f1f1f1;
        }

        body {
            font-family: 'Roboto', sans-serif;
            font-size: 15px;
            color: #333;
            line-height: 1.6;
        }

        h1, h2, h3, h4, h5, h6 {
            font-weight: 500;
            color: #2c3e50;
        }

        table th {
            font-weight: 600;
            color: #1a1a1a;
        }
        .sb-sidenav-menu-heading {
    font-size: 0.75rem; /* ya 12px */
    font-weight: 500;
    color: #adb5bd;
    text-transform: uppercase;
    padding: 0.5rem 1rem;
}

    </style>
</head>
<body class="sb-nav-fixed">

<!-- Navbar Start -->
<nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
<a class="navbar-brand ps-3 d-flex align-items-center" href="index.php">
    <img src="BrainwareLogo.png" alt="Brainware Logo" height="40">
    &nbsp;
    <span class="me-2 fw-bold text-white">EVENT PROPOSAL</span>
</a>

    <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
        <i class="fas fa-bars"></i>
    </button>

    <!-- Search Bar -->
    <form class="d-none d-md-inline-block form-inline my-2 my-md-0" style="margin-left: 650px; margin-right: auto; position: relative;">
        <div class="input-group">
            <input class="form-control" type="text" placeholder="Search..." id="navbarSearchInput" />
            <button class="btn btn-primary" type="button"><i class="fas fa-search"></i></button>
        </div>
        <div id="sidebarSearchResults" class="dropdown-menu show"></div>
    </form>

    <!-- User Icon (Clickable Dropdown) -->
    <ul class="navbar-nav ms-auto me-3">
        <li class="nav-item dropdown">
            <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                <i class="fas fa-user-circle fa-2x text-white"></i>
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
<!-- Navbar End -->
