<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title><?= esc($pageTitle ?? 'Dashboard') ?> — FindIt Admin</title>

    <!-- Font Awesome -->
    <link rel="stylesheet"
        href="<?= base_url('assets/admin/vendor/fontawesome-free/css/all.min.css') ?>">

    <!-- SB Admin 2 -->
    <link rel="stylesheet"
        href="<?= base_url('assets/admin/css/sb-admin-2.min.css') ?>">

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    <style>
        :root {
            --royal: #112250;
            --sapphire: #3C507D;
            --gold: #E0C58F;
            --cream: #F5F0E9;
            --stone: #D9CBC2;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: var(--cream);
            color: var(--royal);
        }

        /* SIDEBAR */
        .sidebar {
            background: var(--royal) !important;
            background-image: none !important;
        }

        .sidebar .sidebar-brand {
            color: white;
            font-size: 22px;
            font-weight: 800;
            text-transform: none;
            letter-spacing: -1px;
        }

        .sidebar-brand-icon {
            color: var(--gold);
        }

        .sidebar .nav-item .nav-link {
            color: #CBD4EA;
            font-size: 12px;
            font-weight: 600;
        }

        .sidebar .nav-item .nav-link i {
            color: #A8B5D4;
        }

        .sidebar .nav-item.active .nav-link,
        .sidebar .nav-item.active .nav-link i {
            color: var(--gold);
        }

        .sidebar .sidebar-heading {
            color: #9FAECD;
            font-size: 10px;
        }

        .sidebar-divider {
            border-top: 1px solid rgba(255, 255, 255, .15);
        }

        /* CONTENT */
        #content-wrapper {
            background: var(--cream);
        }

        .topbar {
            background: white;
            border-bottom: 1px solid var(--stone);
        }

        .page-heading {
            font-size: 25px;
            font-weight: 800;
            color: var(--royal);
        }

        /* CARDS */
        .card {
            border: 1px solid #E8E1D8;
            border-radius: 13px;
            box-shadow: none;
        }

        .card-header {
            background: white;
            border-bottom: 1px solid #EEE8E0;
            font-weight: 700;
            color: var(--royal);
        }

        .stat-card {
            border-left: 4px solid var(--sapphire);
        }

        .stat-card.gold {
            border-left-color: var(--gold);
        }

        .stat-card.navy {
            border-left-color: var(--royal);
        }

        .stat-card.stone {
            border-left-color: var(--stone);
        }

        .stat-label {
            font-size: 11px;
            font-weight: 700;
            color: var(--sapphire);
            text-transform: uppercase;
        }

        .stat-value {
            font-size: 25px;
            font-weight: 800;
            color: var(--royal);
        }

        .btn-findit {
            background: var(--royal);
            color: white;
            border-radius: 8px;
            font-size: 12px;
            font-weight: 700;
        }

        .btn-findit:hover {
            background: var(--sapphire);
            color: white;
        }

        footer.sticky-footer {
            background: white;
        }

        footer.sticky-footer .copyright {
            color: var(--sapphire);
        }
    </style>

    <?= $this->renderSection('styles') ?>
</head>

<body id="page-top">

    <div id="wrapper">

        <!-- SIDEBAR -->
        <ul class="navbar-nav sidebar sidebar-dark accordion"
            id="accordionSidebar">

            <a class="sidebar-brand d-flex align-items-center justify-content-center"
                href="<?= site_url('/') ?>">

                <div class="sidebar-brand-icon">
                    <i class="fas fa-search-location"></i>
                </div>

                <div class="sidebar-brand-text mx-3">
                    findit.
                </div>
            </a>

            <hr class="sidebar-divider my-0">

            <li class="nav-item active">
                <a class="nav-link" href="<?= site_url('admin') ?>">
                    <i class="fas fa-fw fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                MANAGEMENT
            </div>


            <!-- MANAGE REPORTS -->
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/reports') ?>">
                    <i class="fas fa-fw fa-clipboard-list"></i>
                    <span>Manage Reports</span>
                </a>
            </li>

            <!-- CLAIMS -->
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/claims') ?>">
                    <i class="fas fa-fw fa-check-circle"></i>
                    <span>Claims</span>
                </a>
            </li>

            <!-- USERS -->
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('admin/users') ?>">
                    <i class="fas fa-fw fa-users"></i>
                    <span>Users</span>
                </a>
            </li>

            <hr class="sidebar-divider">

            <div class="sidebar-heading">
                WEBSITE
            </div>

            <!-- BACK TO WEBSITE -->
            <li class="nav-item">
                <a class="nav-link" href="<?= site_url('/') ?>">
                    <i class="fas fa-fw fa-home"></i>
                    <span>Back to Website</span>
                </a>
            </li>

            <hr class="sidebar-divider d-none d-md-block">

            <div class="text-center d-none d-md-inline">
                <button class="rounded-circle border-0"
                    id="sidebarToggle"></button>
            </div>

        </ul>

        <!-- CONTENT WRAPPER -->
        <div id="content-wrapper" class="d-flex flex-column">

            <div id="content">

                <!-- TOPBAR -->
                <nav class="navbar navbar-expand navbar-light topbar mb-4 static-top shadow-sm">

                    <button id="sidebarToggleTop"
                        class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    <span class="font-weight-bold"
                        style="color:var(--royal)">
                        FindIt Administration
                    </span>


                </nav>

                <!-- PAGE CONTENT -->
                <div class="container-fluid">

                    <?= $this->renderSection('content') ?>

                </div>

            </div>

            <!-- FOOTER -->
            <footer class="sticky-footer">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span>
                            FindIt • Campus Lost & Found
                        </span>
                    </div>
                </div>
            </footer>

        </div>

    </div>

    <!-- SCRIPTS -->
    <script src="<?= base_url('assets/admin/vendor/jquery/jquery.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/vendor/bootstrap/js/bootstrap.bundle.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/vendor/jquery-easing/jquery.easing.min.js') ?>"></script>
    <script src="<?= base_url('assets/admin/js/sb-admin-2.min.js') ?>"></script>

    <?= $this->renderSection('scripts') ?>

</body>

</html>