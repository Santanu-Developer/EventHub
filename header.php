<?php require_once __DIR__ . '/workflow_helpers.php'; ?>
<?php
$currentUser = function_exists('current_user') ? current_user() : null;
$searchValue = htmlspecialchars((string) ($_GET['q'] ?? ''), ENT_QUOTES, 'UTF-8');
$roleText = role_label((string) ($currentUser['role'] ?? ''));
$departmentText = htmlspecialchars((string) ($currentUser['department'] ?? ''), ENT_QUOTES, 'UTF-8');
$emailText = htmlspecialchars((string) ($currentUser['email'] ?? ''), ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="en">
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>EVENT HUB</title>
    <meta name="idle-timeout" content="<?= IDLE_TIMEOUT_SECONDS ?>">
    <link href="css/styles.css?v=20260405b" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    <style>
        body {
            font-family: "Segoe UI", Tahoma, Geneva, Verdana, sans-serif;
            color: #243447;
        }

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
            border: 1px solid #ced4da;
            border-radius: 4px;
        }

        .sb-sidenav-menu-heading {
            font-size: 0.75rem;
            font-weight: 600;
            color: #adb5bd;
            text-transform: uppercase;
            padding: 0.5rem 1rem;
        }

        .sb-sidenav-toggled #layoutSidenav #layoutSidenav_content:before {
            display: none !important;
        }

        .navbar-brand {
            min-width: 0;
            display: flex;
            align-items: center;
            gap: 0.75rem;
        }

        .navbar-nav {
            flex-shrink: 0;
        }

        .brand-mark {
            height: 38px;
            width: auto;
            object-fit: contain;
            background: rgba(255, 255, 255, 0.96);
            border-radius: 12px;
            padding: 0.3rem 0.5rem;
            box-shadow: 0 12px 25px rgba(15, 23, 42, 0.18);
        }

        .brand-title-short {
            display: none;
        }

        .navbar-search-wrap {
            width: min(100%, 320px);
        }

        .navbar-search-input {
            min-height: 40px;
            border-radius: 999px 0 0 999px;
            border: 0;
        }

        .navbar-search-button {
            border-radius: 0 999px 999px 0;
        }

        .page-back-button {
            position: fixed;
            left: 16px;
            top: 78px;
            right: auto;
            bottom: auto;
            z-index: 1030;
            width: 44px;
            height: 44px;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            border-radius: 14px;
            box-shadow: 0 12px 30px rgba(15, 23, 42, 0.18);
            padding: 0;
        }

        .page-back-button .back-label {
            display: none;
        }

        .user-meta {
            font-size: 0.78rem;
            color: #6c757d;
        }

        .mobile-sidenav-overlay {
            position: fixed;
            inset: 56px 0 0 0;
            background: rgba(15, 23, 42, 0.46);
            backdrop-filter: blur(2px);
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease-in-out;
            z-index: 1037;
        }

        body.mobile-nav-open {
            overflow: hidden;
            overscroll-behavior: contain;
        }

        body.mobile-nav-open .mobile-sidenav-overlay {
            opacity: 1;
            pointer-events: auto;
        }

        body.mobile-nav-open #layoutSidenav #layoutSidenav_nav {
            box-shadow: 0 24px 56px rgba(15, 23, 42, 0.34);
        }

        @media (max-width: 991.98px) {
            .brand-title-full {
                display: none;
            }

            .brand-title-short {
                display: inline;
            }

            .navbar-search-wrap {
                width: min(42vw, 180px);
            }

            #sidebarToggle {
                min-width: 44px;
                min-height: 44px;
                display: inline-flex;
                align-items: center;
                justify-content: center;
                border-radius: 14px;
                margin-right: 0.75rem !important;
            }

            .sb-sidenav .sb-sidenav-menu {
                padding-bottom: max(1rem, env(safe-area-inset-bottom));
            }

            .sb-sidenav .sb-sidenav-menu .nav {
                gap: 0.18rem;
                padding: 0.55rem 0;
            }

            .sb-sidenav .sb-sidenav-menu .nav .nav-link {
                min-height: 48px;
                display: flex;
                align-items: center;
                border-radius: 14px;
                margin: 0 0.5rem;
                padding: 0.85rem 0.95rem;
            }

            .sb-sidenav .sb-sidenav-menu .nav .nav-link .sb-nav-link-icon {
                min-width: 1.35rem;
            }

            .sb-sidenav .sb-sidenav-menu .nav .sb-sidenav-menu-heading {
                padding: 0.9rem 1rem 0.45rem;
                letter-spacing: 0.08em;
            }
        }

        @media (max-width: 767.98px) {
            .brand-mark {
                height: 34px;
            }

            .navbar-search-wrap {
                width: 132px;
            }

            .navbar-search-input {
                font-size: 0.88rem;
                padding-left: 0.75rem;
                padding-right: 0.75rem;
            }

            .page-back-button {
                top: 74px;
                left: 12px;
            }

            .mobile-sidenav-overlay {
                inset: 56px 0 0 0;
            }
        }

        @media (max-width: 575.98px) {
            .navbar-brand {
                padding-left: 0.5rem !important;
                gap: 0.45rem;
            }

            .navbar-search-wrap {
                width: 108px;
            }

            .sb-sidenav .sb-sidenav-menu .nav .nav-link {
                min-height: 50px;
                padding-left: 1rem;
                padding-right: 1rem;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3 d-flex align-items-center" href="index.php">
            <img src="BrainwareLogo.png" alt="Brainware Logo" class="brand-mark">
            <span class="fw-bold text-white brand-title-full">EVENT HUB</span>
            <span class="fw-bold text-white brand-title-short">EVENT HUB</span>
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle"><i
                class="fas fa-bars"></i></button>
        <div class="ms-auto d-flex align-items-center gap-3">
            <div class="navbar-search-wrap">
                </form>
            </div>
            <ul class="navbar-nav">
                <li class="nav-item dropdown">
                    <a class="nav-link" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false"><i
                            class="fas fa-user-circle fa-2x text-white"></i></a>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm" style="min-width: 280px;">
                        <li class="px-3 py-2">
                            <div class="fw-semibold">
                                <?= htmlspecialchars((string) ($currentUser['username'] ?? 'User'), ENT_QUOTES, 'UTF-8') ?>
                            </div>
                            <div class="user-meta">
                                <?= htmlspecialchars($roleText, ENT_QUOTES, 'UTF-8') ?><?= $departmentText !== '' ? ' | ' . $departmentText : '' ?>
                            </div>
                            <?php if ($emailText !== ''): ?>
                                <div class="user-meta"><?= $emailText ?></div><?php endif; ?>
                        </li>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-id-badge me-2"></i>Profile</a>
                        </li>
                        <li><a class="dropdown-item" href="settings.php"><i
                                    class="fas fa-sliders-h me-2"></i>Settings</a></li>
                        <li><a class="dropdown-item" href="settings.php#security-settings"><i
                                    class="fas fa-key me-2"></i>Change Password</a></li>
                        <?php if (is_permission_role()): ?>
                            <li><a class="dropdown-item" href="permission.php"><i
                                        class="fas fa-user-check me-2"></i>Permission Queue</a></li><?php endif; ?>
                        <li>
                            <hr class="dropdown-divider" />
                        </li>
                        <li><a class="dropdown-item text-danger" href="logout.php"><i
                                    class="fas fa-sign-out-alt me-2"></i>Logout</a></li>
                    </ul>
                </li>
            </ul>
        </div>
    </nav>
    <div id="mobileSidenavOverlay" class="mobile-sidenav-overlay" hidden></div>
    <button type="button" class="btn btn-light page-back-button" id="pageBackButton"
        data-default-url="show_dashboard_details.php" aria-label="Go Back"><i class="fas fa-arrow-left"></i><span
            class="back-label">Back</span></button>