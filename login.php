<?php
define('AUTH_BYPASS', true);
require_once 'auth.php';
require_once 'workflow_helpers.php';
require_guest();
$error = $_GET['error'] ?? '';
$redirect = $_GET['redirect'] ?? 'show_dashboard_details.php';
$selectedRole = trim((string) ($_GET['role'] ?? ''));
$timedOut = ($_GET['timeout'] ?? '') === '1';
$loggedOut = ($_GET['logged_out'] ?? '') === '1';
$roles = ['Admin', 'Co-ordinator', 'Hod', 'Dean', 'Chairman'];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>Login | PLAINIT</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        body {
            min-height: 100vh;
            background: radial-gradient(circle at top, #1f5f97, #0d1b2d 60%);
            color: #0f172a;
        }

        .login-card {
            border: 0;
            border-radius: 28px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.98);
        }

        .panel-note {
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            color: #1e3a8a;
        }

        .brand-side {
            position: relative;
            overflow: hidden;
            background: linear-gradient(160deg, #0f4c81, #12355b 60%, #08121f);
            color: #fff;
        }

        .brand-side::before,
        .brand-side::after {
            content: "";
            position: absolute;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.08);
        }

        .brand-side::before {
            width: 220px;
            height: 220px;
            top: -60px;
            right: -70px;
        }

        .brand-side::after {
            width: 160px;
            height: 160px;
            left: -45px;
            bottom: -35px;
        }

        .brand-content {
            position: relative;
            z-index: 1;
        }

        .logo-shell {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 118px;
            height: 118px;
            border-radius: 28px;
            background: rgba(255, 255, 255, 0.98);
            box-shadow: 0 24px 44px rgba(2, 6, 23, 0.28);
            padding: 1rem;
            margin-bottom: 1.5rem;
        }

        .logo-shell img {
            max-width: 100%;
            max-height: 100%;
            object-fit: contain;
            filter: drop-shadow(0 10px 18px rgba(15, 23, 42, 0.18));
        }

        .brand-chip {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 0.85rem;
            border-radius: 999px;
            background: rgba(255, 255, 255, 0.12);
            border: 1px solid rgba(255, 255, 255, 0.14);
            margin-bottom: 1rem;
            font-size: 0.82rem;
            letter-spacing: 0.12em;
            text-transform: uppercase;
        }

        .form-control,
        .form-select {
            min-height: 52px;
        }

        .page-back-button {
            position: fixed;
            left: 16px;
            top: 16px;
            z-index: 1090;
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
    </style>
</head>

<body class="d-flex align-items-center justify-content-center p-3">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-xl-10 col-lg-11">
                <div class="card login-card shadow-lg">
                    <div class="row g-0">
                        <div class="col-lg-5 brand-side p-5 d-flex flex-column justify-content-center">
                            <div class="brand-content">
                                <div class="brand-chip"><i class="fas fa-shield-check"></i> Secure Campus Workflow</div>
                                <div class="logo-shell"><img src="BrainwareLogo.png" alt="Brainware University Logo">
                                </div>
                                <h2 class="fw-bold mb-3">EVENT HUB</h2>
                                <p class="mb-4">Admin, Coordinator, HOD, Dean, and Chairman approvals Only.</p>
                                <div class="small opacity-75">Create proposals, forward approvals, review decisions,
                                    track status, and manage finalized event outputs from one portal.</div>
                            </div>
                        </div>
                        <div class="col-lg-7 p-4 p-lg-5">
                            <div class="mb-4">
                                <h3 class="mb-1">Sign In</h3>
                                <p class="text-muted mb-0">Select your role, then continue with your portal credentials.
                                </p>
                            </div>
                            <?php if ($timedOut): ?>
                                <div class="alert alert-warning">Your session expired after 3 minutes of inactivity. Please
                                    login again.</div><?php endif; ?>
                            <?php if ($loggedOut): ?>
                                <div class="alert alert-success">You have been logged out successfully.</div><?php endif; ?>
                            <?php if ($error === 'invalid'): ?>
                                <div class="alert alert-danger">Invalid role, username, or password.</div>
                            <?php elseif ($error === 'inactive'): ?>
                                <div class="alert alert-warning">This account is inactive. Contact the administrator.</div>
                            <?php endif; ?>
                            <div class="alert panel-note">Use your assigned institutional role account to access the
                                portal.</div>
                            <form action="login_process.php" method="POST">
                                <input type="hidden" name="redirect"
                                    value="<?= htmlspecialchars($redirect, ENT_QUOTES, 'UTF-8') ?>">
                                <div class="mb-3">
                                    <label for="role" class="form-label fw-semibold">Role</label>
                                    <select class="form-select" id="role" name="role" required>
                                        <option value="">Select Role</option>
                                        <?php foreach ($roles as $role): ?>
                                            <option value="<?= htmlspecialchars($role, ENT_QUOTES, 'UTF-8') ?>"
                                                <?= $selectedRole === $role ? 'selected' : '' ?>>
                                                <?= htmlspecialchars(role_label($role), ENT_QUOTES, 'UTF-8') ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                <div class="mb-3">
                                    <label for="username" class="form-label fw-semibold">Username</label>
                                    <input class="form-control" id="username" name="username" type="text"
                                        placeholder="Enter username" required />
                                </div>
                                <div class="mb-4">
                                    <label for="password" class="form-label fw-semibold">Password</label>
                                    <input class="form-control" id="password" name="password" type="password"
                                        placeholder="Enter password" required />
                                </div>
                                <button class="btn btn-primary w-100 py-3" type="submit">Login To Portal</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script>
        document.getElementById('pageBackButton').addEventListener('click', function () {
            if (window.history.length > 1 && document.referrer) { window.history.back(); return; }
            window.location.href = this.getAttribute('data-default-url') || 'index.php';
        });
    </script>
</body>

</html>